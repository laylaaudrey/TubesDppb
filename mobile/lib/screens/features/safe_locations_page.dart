import 'package:flutter/material.dart';
import 'package:flutter_map/flutter_map.dart';
import 'package:latlong2/latlong.dart';
import 'package:geolocator/geolocator.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../services/api_service.dart';
import '../../models/safe_location_model.dart';
import '../../utils/distance_helper.dart';

class SafeLocationsPage extends StatefulWidget {
  const SafeLocationsPage({super.key});

  @override
  State<SafeLocationsPage> createState() => _SafeLocationsPageState();
}

class _SafeLocationsPageState extends State<SafeLocationsPage> with SingleTickerProviderStateMixin {
  List<SafeLocationModel> _allLocations = [];
  List<SafeLocationModel> _filteredLocations = [];
  bool _isLoading = true;
  String? _errorMessage;
  late TabController _tabController;
  Position? _currentPosition;
  final MapController _mapController = MapController();
  
  // Search and Filter
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  String? _selectedType; // 'indoor', 'outdoor', or null for all
  bool _sortByDistance = true;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _initializePage();
  }

  Future<void> _initializePage() async {
    // Ensure token is loaded first
    await ApiService.init();
    // Load locations first (sequential, not parallel to avoid race condition)
    await _loadLocations();
    // Then get current location (can run in background)
    _getCurrentLocation();
  }

  @override
  void dispose() {
    _tabController.dispose();
    _mapController.dispose();
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _getCurrentLocation() async {
    try {
      // Check permission
      LocationPermission permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
        if (permission == LocationPermission.denied) {
          return;
        }
      }

      if (permission == LocationPermission.deniedForever) {
        return;
      }

      // Get current position
      final position = await Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high,
      );

      setState(() {
        _currentPosition = position;
      });

      // Calculate distances and sort
      _calculateDistances();
      _applyFilters();

      // Center map on user location if map is shown
      if (_tabController.index == 1) {
        _mapController.move(
          LatLng(position.latitude, position.longitude),
          13.0,
        );
      }
    } catch (e) {
      // Silently fail - location is optional
    }
  }

  void _calculateDistances() {
    if (_currentPosition == null) return;

    setState(() {
      _allLocations = _allLocations.map((location) {
        final distance = DistanceHelper.calculateDistance(
          _currentPosition!.latitude,
          _currentPosition!.longitude,
          location.lat,
          location.lng,
        );
        return SafeLocationModel(
          id: location.id,
          name: location.name,
          address: location.address,
          type: location.type,
          lat: location.lat,
          lng: location.lng,
          note: location.note,
          distance: distance,
        );
      }).toList();
    });
  }

  void _applyFilters() {
    setState(() {
      _filteredLocations = _allLocations.where((location) {
        // Search filter
        final matchesSearch = _searchQuery.isEmpty ||
            location.name.toLowerCase().contains(_searchQuery.toLowerCase()) ||
            (location.address?.toLowerCase().contains(_searchQuery.toLowerCase()) ?? false);
        
        // Type filter
        final matchesType = _selectedType == null || location.type == _selectedType;
        
        return matchesSearch && matchesType;
      }).toList();

      // Sort by distance if enabled and user location is available
      if (_sortByDistance && _currentPosition != null) {
        _filteredLocations.sort((a, b) {
          final distA = a.distance ?? double.infinity;
          final distB = b.distance ?? double.infinity;
          return distA.compareTo(distB);
        });
      } else {
        // Sort by name
        _filteredLocations.sort((a, b) => a.name.compareTo(b.name));
      }
    });
  }

  Future<void> _loadLocations() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      // Token sudah di-load di _initializePage, langsung panggil API
      // ApiService.get() akan handle token check secara internal
      final response = await ApiService.get('/safe-locations');
      
      if (response['success'] == true && response['data'] != null) {
        final List<dynamic> locationsData = response['data'] as List<dynamic>;
        setState(() {
          _allLocations = locationsData
              .map((json) => SafeLocationModel.fromJson(json as Map<String, dynamic>))
              .toList();
          _isLoading = false;
        });

        // Calculate distances if user location is available
        if (_currentPosition != null) {
          _calculateDistances();
        }
        
        _applyFilters();

        // Center map on first location or user location if available
        if (_filteredLocations.isNotEmpty && _tabController.index == 1) {
          if (_currentPosition != null) {
            _mapController.move(
              LatLng(_currentPosition!.latitude, _currentPosition!.longitude),
              13.0,
            );
          } else {
            final firstLocation = _filteredLocations.first;
            _mapController.move(
              LatLng(firstLocation.lat, firstLocation.lng),
              13.0,
            );
          }
        }
      } else {
        setState(() {
          _errorMessage = 'Gagal memuat lokasi aman';
          _isLoading = false;
        });
      }
    } catch (e) {
      setState(() {
        _errorMessage = 'Gagal memuat lokasi aman: ${e.toString().replaceAll('ApiException: ', '')}';
        _isLoading = false;
      });
    }
  }

  Future<void> _openInMaps(SafeLocationModel location, {bool navigate = false}) async {
    final String url;
    if (navigate && _currentPosition != null) {
      // Navigate from current location to destination
      url = 'https://www.google.com/maps/dir/?api=1&origin=${_currentPosition!.latitude},${_currentPosition!.longitude}&destination=${location.lat},${location.lng}';
    } else {
      // Just show location
      url = 'https://www.google.com/maps/search/?api=1&query=${location.lat},${location.lng}';
    }
    
    final uri = Uri.parse(url);
    
    try {
      if (await canLaunchUrl(uri)) {
        await launchUrl(uri, mode: LaunchMode.externalApplication);
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Tidak dapat membuka aplikasi Maps'),
            ),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Gagal membuka Maps: ${e.toString()}'),
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: const Text('Lokasi Aman'),
        backgroundColor: Colors.blue.shade700,
        foregroundColor: Colors.white,
        bottom: TabBar(
          controller: _tabController,
          indicatorColor: Colors.white,
          labelColor: Colors.white,
          unselectedLabelColor: Colors.white70,
          tabs: const [
            Tab(icon: Icon(Icons.list), text: 'Daftar'),
            Tab(icon: Icon(Icons.map), text: 'Peta'),
          ],
        ),
      ),
      body: Column(
        children: [
          // Search and Filter Bar
          Container(
            padding: const EdgeInsets.all(12),
            color: Colors.white,
            child: Column(
              children: [
                // Search Bar
                TextField(
                  controller: _searchController,
                  decoration: InputDecoration(
                    hintText: 'Cari lokasi...',
                    prefixIcon: const Icon(Icons.search),
                    suffixIcon: _searchQuery.isNotEmpty
                        ? IconButton(
                            icon: const Icon(Icons.clear),
                            onPressed: () {
                              _searchController.clear();
                              setState(() {
                                _searchQuery = '';
                              });
                              _applyFilters();
                            },
                          )
                        : null,
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                    filled: true,
                    fillColor: Colors.grey.shade100,
                  ),
                  onChanged: (value) {
                    setState(() {
                      _searchQuery = value;
                    });
                    _applyFilters();
                  },
                ),
                const SizedBox(height: 8),
                // Filter Row
                Row(
                  children: [
                    // Type Filter
                    Expanded(
                      child: SingleChildScrollView(
                        scrollDirection: Axis.horizontal,
                        child: Row(
                          children: [
                            FilterChip(
                              label: const Text('Semua'),
                              selected: _selectedType == null,
                              onSelected: (selected) {
                                if (selected) {
                                  setState(() {
                                    _selectedType = null;
                                  });
                                  _applyFilters();
                                }
                              },
                            ),
                            const SizedBox(width: 8),
                            FilterChip(
                              label: const Text('Dalam Ruangan'),
                              selected: _selectedType == 'indoor',
                              onSelected: (selected) {
                                setState(() {
                                  _selectedType = selected ? 'indoor' : null;
                                });
                                _applyFilters();
                              },
                            ),
                            const SizedBox(width: 8),
                            FilterChip(
                              label: const Text('Luar Ruangan'),
                              selected: _selectedType == 'outdoor',
                              onSelected: (selected) {
                                setState(() {
                                  _selectedType = selected ? 'outdoor' : null;
                                });
                                _applyFilters();
                              },
                            ),
                          ],
                        ),
                      ),
                    ),
                    // Sort Toggle
                    if (_currentPosition != null)
                      IconButton(
                        icon: Icon(
                          _sortByDistance ? Icons.sort_by_alpha : Icons.near_me,
                          color: _sortByDistance ? Colors.blue.shade700 : Colors.grey,
                        ),
                        onPressed: () {
                          setState(() {
                            _sortByDistance = !_sortByDistance;
                          });
                          _applyFilters();
                        },
                        tooltip: _sortByDistance ? 'Urutkan berdasarkan nama' : 'Urutkan berdasarkan jarak',
                      ),
                  ],
                ),
              ],
            ),
          ),
          // Content
          Expanded(
            child: RefreshIndicator(
              onRefresh: () async {
                await _loadLocations();
                await _getCurrentLocation();
              },
              child: _isLoading
                  ? const Center(child: CircularProgressIndicator())
                  : _errorMessage != null
                      ? _buildErrorState()
                      : _filteredLocations.isEmpty
                          ? _buildEmptyState()
                          : TabBarView(
                              controller: _tabController,
                              children: [
                                _buildLocationsList(),
                                _buildMapView(),
                              ],
                            ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildErrorState() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.error_outline, size: 64, color: Colors.red.shade300),
            const SizedBox(height: 16),
            Text(
              _errorMessage!,
              style: TextStyle(color: Colors.grey.shade600),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: 24),
            ElevatedButton.icon(
              onPressed: () {
                _loadLocations();
                _getCurrentLocation();
              },
              icon: const Icon(Icons.refresh),
              label: const Text('Coba Lagi'),
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.blue.shade700,
                foregroundColor: Colors.white,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.location_off, size: 64, color: Colors.grey.shade400),
            const SizedBox(height: 16),
            Text(
              _searchQuery.isNotEmpty || _selectedType != null
                  ? 'Tidak ada lokasi yang sesuai'
                  : 'Belum ada lokasi aman',
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.w500,
                color: Colors.grey.shade600,
              ),
            ),
            const SizedBox(height: 8),
            if (_searchQuery.isEmpty && _selectedType == null)
              Text(
                'Lokasi evakuasi dan titik kumpul akan muncul di sini',
                style: TextStyle(
                  color: Colors.grey.shade500,
                ),
                textAlign: TextAlign.center,
              ),
          ],
        ),
      ),
    );
  }

  Widget _buildLocationsList() {
    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _filteredLocations.length,
      itemBuilder: (context, index) {
        final location = _filteredLocations[index];
        return _buildLocationCard(location);
      },
    );
  }

  Widget _buildLocationCard(SafeLocationModel location) {
    final locationIndex = _filteredLocations.indexOf(location);
    final isNearest = _currentPosition != null && 
                      _sortByDistance && 
                      location.distance != null && 
                      locationIndex == 0;

    return Card(
      margin: const EdgeInsets.only(bottom: 16),
      elevation: isNearest ? 4 : 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: isNearest 
            ? BorderSide(color: Colors.green.shade400, width: 2)
            : BorderSide.none,
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(8),
                  decoration: BoxDecoration(
                    color: location.type == 'indoor' 
                        ? Colors.blue.shade100 
                        : Colors.green.shade100,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Icon(
                    location.type == 'indoor' 
                        ? Icons.home 
                        : Icons.park,
                    color: location.type == 'indoor' 
                        ? Colors.blue.shade700 
                        : Colors.green.shade700,
                    size: 24,
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: Text(
                              location.name,
                              style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.bold,
                                color: Colors.black87,
                              ),
                            ),
                          ),
                          if (isNearest)
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                              decoration: BoxDecoration(
                                color: Colors.green.shade100,
                                borderRadius: BorderRadius.circular(12),
                              ),
                              child: Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(Icons.near_me, size: 14, color: Colors.green.shade700),
                                  const SizedBox(width: 4),
                                  Text(
                                    'Terdekat',
                                    style: TextStyle(
                                      fontSize: 11,
                                      fontWeight: FontWeight.w600,
                                      color: Colors.green.shade700,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                        ],
                      ),
                      const SizedBox(height: 4),
                      Row(
                        children: [
                          Text(
                            location.typeLabel,
                            style: TextStyle(
                              fontSize: 14,
                              color: Colors.grey.shade600,
                            ),
                          ),
                          if (location.distance != null) ...[
                            const SizedBox(width: 8),
                            Icon(Icons.straighten, size: 14, color: Colors.grey.shade600),
                            const SizedBox(width: 4),
                            Text(
                              location.formattedDistance,
                              style: TextStyle(
                                fontSize: 14,
                                fontWeight: FontWeight.w600,
                                color: Colors.blue.shade700,
                              ),
                            ),
                          ],
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
            if (location.address != null) ...[
              const SizedBox(height: 12),
              Row(
                children: [
                  Icon(Icons.location_on, size: 16, color: Colors.grey.shade600),
                  const SizedBox(width: 4),
                  Expanded(
                    child: Text(
                      location.address!,
                      style: TextStyle(
                        fontSize: 14,
                        color: Colors.grey.shade700,
                      ),
                    ),
                  ),
                ],
              ),
            ],
            const SizedBox(height: 12),
            // Coordinates row
            Row(
              children: [
                Icon(Icons.map, size: 16, color: Colors.grey.shade600),
                const SizedBox(width: 4),
                Expanded(
                  child: Text(
                    '${location.lat.toStringAsFixed(6)}, ${location.lng.toStringAsFixed(6)}',
                    style: TextStyle(
                      fontSize: 12,
                      color: Colors.grey.shade600,
                    ),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 8),
            // Action buttons row
            Row(
              children: [
                if (_currentPosition != null)
                  Expanded(
                    child: TextButton.icon(
                      onPressed: () => _openInMaps(location, navigate: true),
                      icon: const Icon(Icons.directions, size: 18),
                      label: const Text('Navigasi'),
                      style: TextButton.styleFrom(
                        foregroundColor: Colors.green.shade700,
                      ),
                    ),
                  ),
                if (_currentPosition != null) const SizedBox(width: 8),
                Expanded(
                  child: TextButton.icon(
                    onPressed: () => _openInMaps(location),
                    icon: const Icon(Icons.map, size: 18),
                    label: const Text('Lihat Maps'),
                    style: TextButton.styleFrom(
                      foregroundColor: Colors.blue.shade700,
                    ),
                  ),
                ),
              ],
            ),
            if (location.note != null) ...[
              const SizedBox(height: 12),
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: Colors.blue.shade50,
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Icon(Icons.info_outline, size: 16, color: Colors.blue.shade700),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        location.note!,
                        style: TextStyle(
                          fontSize: 14,
                          color: Colors.blue.shade900,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildMapView() {
    if (_filteredLocations.isEmpty) {
      return const Center(
        child: Text('Tidak ada lokasi untuk ditampilkan'),
      );
    }

    // Calculate center point
    LatLng center;
    if (_currentPosition != null) {
      center = LatLng(_currentPosition!.latitude, _currentPosition!.longitude);
    } else if (_filteredLocations.isNotEmpty) {
      final firstLocation = _filteredLocations.first;
      center = LatLng(firstLocation.lat, firstLocation.lng);
    } else {
      // Default to Palu city center
      center = const LatLng(-0.8947, 119.8597);
    }

    return FlutterMap(
      mapController: _mapController,
      options: MapOptions(
        initialCenter: center,
        initialZoom: 13.0,
        minZoom: 10.0,
        maxZoom: 18.0,
      ),
      children: [
        TileLayer(
          urlTemplate: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
          userAgentPackageName: 'com.mitigasiplus.app',
        ),
        MarkerLayer(
          markers: [
            // User location marker
            if (_currentPosition != null)
              Marker(
                point: LatLng(_currentPosition!.latitude, _currentPosition!.longitude),
                width: 40,
                height: 40,
                child: Container(
                  decoration: BoxDecoration(
                    color: Colors.blue,
                    shape: BoxShape.circle,
                    border: Border.all(color: Colors.white, width: 3),
                  ),
                  child: const Icon(
                    Icons.person,
                    color: Colors.white,
                    size: 20,
                  ),
                ),
              ),
            // Safe location markers
            ..._filteredLocations.asMap().entries.map((entry) {
              final index = entry.key;
              final location = entry.value;
              final isNearest = _currentPosition != null && 
                               _sortByDistance && 
                               location.distance != null && 
                               index == 0;
              
              return Marker(
                point: LatLng(location.lat, location.lng),
                width: isNearest ? 60 : 50,
                height: isNearest ? 60 : 50,
                child: GestureDetector(
                  onTap: () {
                    showDialog(
                      context: context,
                      builder: (context) => AlertDialog(
                        title: Row(
                          children: [
                            Expanded(child: Text(location.name)),
                            if (isNearest)
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                decoration: BoxDecoration(
                                  color: Colors.green.shade100,
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: Text(
                                  'Terdekat',
                                  style: TextStyle(
                                    fontSize: 10,
                                    color: Colors.green.shade700,
                                  ),
                                ),
                              ),
                          ],
                        ),
                        content: Column(
                          mainAxisSize: MainAxisSize.min,
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text('Tipe: ${location.typeLabel}'),
                            if (location.address != null)
                              Text('Alamat: ${location.address}'),
                            if (location.distance != null)
                              Text('Jarak: ${location.formattedDistance}'),
                            const SizedBox(height: 12),
                            if (_currentPosition != null)
                              ElevatedButton.icon(
                                onPressed: () {
                                  Navigator.pop(context);
                                  _openInMaps(location, navigate: true);
                                },
                                icon: const Icon(Icons.directions),
                                label: const Text('Navigasi ke Lokasi'),
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: Colors.green.shade700,
                                  foregroundColor: Colors.white,
                                ),
                              ),
                            const SizedBox(height: 8),
                            ElevatedButton.icon(
                              onPressed: () {
                                Navigator.pop(context);
                                _openInMaps(location);
                              },
                              icon: const Icon(Icons.map),
                              label: const Text('Lihat di Maps'),
                              style: ElevatedButton.styleFrom(
                                backgroundColor: Colors.blue.shade700,
                                foregroundColor: Colors.white,
                              ),
                            ),
                          ],
                        ),
                        actions: [
                          TextButton(
                            onPressed: () => Navigator.pop(context),
                            child: const Text('Tutup'),
                          ),
                        ],
                      ),
                    );
                  },
                  child: Container(
                    decoration: BoxDecoration(
                      color: isNearest 
                          ? Colors.green.shade700 
                          : (location.type == 'indoor' 
                              ? Colors.blue.shade700 
                              : Colors.green.shade700),
                      shape: BoxShape.circle,
                      border: Border.all(
                        color: isNearest ? Colors.yellow : Colors.white, 
                        width: isNearest ? 4 : 3,
                      ),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withValues(alpha: 0.3),
                          blurRadius: 4,
                          offset: const Offset(0, 2),
                        ),
                      ],
                    ),
                    child: Icon(
                      location.type == 'indoor' ? Icons.home : Icons.park,
                      color: Colors.white,
                      size: isNearest ? 28 : 24,
                    ),
                  ),
                ),
              );
            }),
          ],
        ),
      ],
    );
  }
}
