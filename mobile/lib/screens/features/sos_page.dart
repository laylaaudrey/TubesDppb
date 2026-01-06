import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'dart:async';
import '../../services/offline_service.dart';

class SosPage extends StatefulWidget {
  const SosPage({super.key});

  @override
  State<SosPage> createState() => _SosPageState();
}

class _SosPageState extends State<SosPage> {
  bool _isLoading = false;
  Position? _currentPosition;
  String? _currentAddress;
  bool _isGettingLocation = false;
  
  // Cooldown timer (60 detik)
  static const int _cooldownSeconds = 60;
  DateTime? _lastSosTime;
  int _remainingCooldown = 0;
  Timer? _cooldownTimer;

  @override
  void initState() {
    super.initState();
    _getCurrentLocation();
    _loadLastSosTime();
    _startCooldownTimer();
  }

  @override
  void dispose() {
    _cooldownTimer?.cancel();
    super.dispose();
  }

  // Load last SOS time from SharedPreferences
  Future<void> _loadLastSosTime() async {
    final prefs = await SharedPreferences.getInstance();
    final lastSosTimestamp = prefs.getInt('last_sos_timestamp');
    if (lastSosTimestamp != null) {
      setState(() {
        _lastSosTime = DateTime.fromMillisecondsSinceEpoch(lastSosTimestamp);
        _updateCooldown();
      });
    }
  }

  // Save last SOS time to SharedPreferences
  Future<void> _saveLastSosTime() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setInt('last_sos_timestamp', DateTime.now().millisecondsSinceEpoch);
    setState(() {
      _lastSosTime = DateTime.now();
      _updateCooldown();
    });
  }

  // Update cooldown remaining time
  void _updateCooldown() {
    if (_lastSosTime == null) {
      _remainingCooldown = 0;
      return;
    }
    
    final now = DateTime.now();
    final difference = now.difference(_lastSosTime!);
    final remaining = _cooldownSeconds - difference.inSeconds;
    
    setState(() {
      _remainingCooldown = remaining > 0 ? remaining : 0;
    });
  }

  // Start cooldown timer
  void _startCooldownTimer() {
    _cooldownTimer?.cancel();
    _cooldownTimer = Timer.periodic(const Duration(seconds: 1), (timer) {
      if (mounted) {
        _updateCooldown();
        if (_remainingCooldown <= 0) {
          timer.cancel();
        }
      }
    });
  }

  // Check if SOS can be sent (not in cooldown)
  bool get _canSendSos {
    return _remainingCooldown <= 0;
  }


  // Check location service enabled
  Future<bool> _isLocationServiceEnabled() async {
    return await Geolocator.isLocationServiceEnabled();
  }

  // Get current location
  Future<void> _getCurrentLocation() async {
    setState(() {
      _isGettingLocation = true;
    });

    try {
      // Check if location service is enabled
      final serviceEnabled = await _isLocationServiceEnabled();
      if (!serviceEnabled) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Layanan lokasi tidak aktif. Silakan aktifkan GPS.'),
              backgroundColor: Colors.orange,
            ),
          );
        }
        setState(() {
          _isGettingLocation = false;
        });
        return;
      }

      // Check permission
      LocationPermission permission = await Geolocator.checkPermission();
      
      if (permission == LocationPermission.denied) {
        // Request permission
        permission = await Geolocator.requestPermission();
        if (permission == LocationPermission.denied) {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(
                content: Text('Izin lokasi diperlukan untuk mengirim SOS.'),
                backgroundColor: Colors.red,
                duration: Duration(seconds: 3),
              ),
            );
          }
          setState(() {
            _isGettingLocation = false;
          });
          return;
        }
      }

      if (permission == LocationPermission.deniedForever) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: const Text('Izin lokasi ditolak permanen. Buka pengaturan untuk mengaktifkan.'),
              backgroundColor: Colors.red,
              duration: const Duration(seconds: 5),
              action: SnackBarAction(
                label: 'Buka Pengaturan',
                textColor: Colors.white,
                onPressed: () async {
                  await openAppSettings();
                },
              ),
            ),
          );
        }
        setState(() {
          _isGettingLocation = false;
        });
        return;
      }

      // Get position
      final position = await Geolocator.getCurrentPosition(
        desiredAccuracy: LocationAccuracy.high,
      );

      setState(() {
        _currentPosition = position;
        _currentAddress = '${position.latitude.toStringAsFixed(6)}, ${position.longitude.toStringAsFixed(6)}';
        _isGettingLocation = false;
      });
    } catch (e) {
      setState(() {
        _isGettingLocation = false;
      });
      if (mounted) {
        String errorMessage = 'Gagal mendapatkan lokasi';
        String errorDetail = e.toString();
        
        // Handle specific error messages
        if (errorDetail.contains('No location permissions are defined in the manifest')) {
          errorMessage = 'Permission lokasi belum dikonfigurasi. Silakan rebuild aplikasi.';
        } else if (errorDetail.contains('PERMISSION_DENIED')) {
          errorMessage = 'Izin lokasi ditolak. Silakan aktifkan di pengaturan.';
        } else if (errorDetail.contains('LOCATION_SERVICES_DISABLED')) {
          errorMessage = 'Layanan lokasi tidak aktif. Silakan aktifkan GPS.';
        } else {
          errorMessage = 'Gagal mendapatkan lokasi: ${errorDetail.replaceAll('Exception: ', '').replaceAll('PlatformException: ', '')}';
        }
        
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(errorMessage),
            backgroundColor: Colors.red,
            duration: const Duration(seconds: 5),
            action: errorDetail.contains('PERMISSION_DENIED') || errorDetail.contains('denied')
                ? SnackBarAction(
                    label: 'Buka Pengaturan',
                    textColor: Colors.white,
                    onPressed: () async {
                      await openAppSettings();
                    },
                  )
                : null,
          ),
        );
      }
    }
  }

  // Send SOS
  Future<void> _sendSos() async {
    // Check cooldown
    if (!_canSendSos) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Tunggu $_remainingCooldown detik sebelum mengirim SOS lagi.'),
          backgroundColor: Colors.orange,
          duration: const Duration(seconds: 2),
        ),
      );
      return;
    }

    if (_currentPosition == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Lokasi belum didapatkan. Silakan tunggu sebentar.'),
          backgroundColor: Colors.orange,
        ),
      );
      return;
    }

    setState(() {
      _isLoading = true;
    });

    try {
      final result = await OfflineService.sendSos(
        lat: _currentPosition!.latitude,
        lng: _currentPosition!.longitude,
        address: _currentAddress,
      );

      if (!mounted) return;

      setState(() {
        _isLoading = false;
      });

      if (result['success'] == true) {
        // Save last SOS time and start cooldown
        await _saveLastSosTime();
        _startCooldownTimer();
        
        // Show success dialog
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (context) => AlertDialog(
            title: Row(
              children: [
                Icon(Icons.check_circle, color: Colors.green.shade700, size: 28),
                const SizedBox(width: 12),
                const Text('SOS Terkirim'),
              ],
            ),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(result['message']),
                if (result['offline'] == true) ...[
                  const SizedBox(height: 12),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: Colors.orange.shade50,
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: Colors.orange.shade200),
                    ),
                    child: Row(
                      children: [
                        Icon(Icons.info_outline, color: Colors.orange.shade700, size: 20),
                        const SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            'Data akan dikirim otomatis saat koneksi tersedia.',
                            style: TextStyle(
                              fontSize: 12,
                              color: Colors.orange.shade900,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
                const SizedBox(height: 16),
                Text(
                  'Koordinat:',
                  style: TextStyle(fontWeight: FontWeight.bold, fontSize: 12),
                ),
                Text('Lat: ${_currentPosition!.latitude.toStringAsFixed(6)}'),
                Text('Lng: ${_currentPosition!.longitude.toStringAsFixed(6)}'),
              ],
            ),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.pop(context);
                  // Refresh location
                  _getCurrentLocation();
                },
                child: const Text('OK'),
              ),
            ],
          ),
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(result['message'] ?? 'Gagal mengirim SOS'),
            backgroundColor: Colors.red,
          ),
        );
      }
    } catch (e) {
      setState(() {
        _isLoading = false;
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Terjadi kesalahan: ${e.toString()}'),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.red.shade50,
      appBar: AppBar(
        title: const Text('Emergency SOS'),
        backgroundColor: Colors.red.shade700,
        foregroundColor: Colors.white,
        elevation: 0,
      ),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const SizedBox(height: 20),
              
              // Warning Box
              Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.red.shade100,
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: Colors.red.shade300),
                ),
                child: Row(
                  children: [
                    Icon(Icons.warning_amber_rounded, color: Colors.red.shade700, size: 28),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Text(
                        'Gunakan fitur ini hanya dalam keadaan darurat!',
                        style: TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.bold,
                          color: Colors.red.shade900,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 32),

              // Location Info Card
              Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(16),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withValues(alpha: 0.1),
                      blurRadius: 10,
                      offset: const Offset(0, 4),
                    ),
                  ],
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Icon(Icons.location_on, color: Colors.red.shade700, size: 24),
                        const SizedBox(width: 8),
                        const Text(
                          'Lokasi Anda',
                          style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    if (_isGettingLocation) ...[
                      const Center(
                        child: CircularProgressIndicator(),
                      ),
                      const SizedBox(height: 16),
                      const Text(
                        'Mendapatkan lokasi...',
                        textAlign: TextAlign.center,
                        style: TextStyle(color: Colors.grey),
                      ),
                    ] else if (_currentPosition != null) ...[
                      _buildInfoRow('Latitude', _currentPosition!.latitude.toStringAsFixed(6)),
                      const SizedBox(height: 8),
                      _buildInfoRow('Longitude', _currentPosition!.longitude.toStringAsFixed(6)),
                      if (_currentAddress != null) ...[
                        const SizedBox(height: 8),
                        _buildInfoRow('Alamat', _currentAddress!),
                      ],
                      const SizedBox(height: 16),
                      TextButton.icon(
                        onPressed: _getCurrentLocation,
                        icon: const Icon(Icons.refresh),
                        label: const Text('Perbarui Lokasi'),
                      ),
                    ] else ...[
                      const Text(
                        'Lokasi belum didapatkan',
                        style: TextStyle(color: Colors.grey),
                      ),
                      const SizedBox(height: 16),
                      ElevatedButton.icon(
                        onPressed: _getCurrentLocation,
                        icon: const Icon(Icons.location_searching),
                        label: const Text('Dapatkan Lokasi'),
                      ),
                    ],
                  ],
                ),
              ),
              const SizedBox(height: 32),

              // SOS Button
              SizedBox(
                height: 200,
                child: ElevatedButton(
                  onPressed: (_isLoading || _isGettingLocation || _currentPosition == null || !_canSendSos)
                      ? null
                      : _sendSos,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _canSendSos ? Colors.red.shade700 : Colors.grey.shade600,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(20),
                    ),
                    elevation: 8,
                  ),
                  child: _isLoading
                      ? const CircularProgressIndicator(
                          valueColor: AlwaysStoppedAnimation<Color>(Colors.white),
                        )
                      : Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Icon(
                              _canSendSos ? Icons.emergency : Icons.timer_outlined,
                              size: 64,
                              color: Colors.white,
                            ),
                            const SizedBox(height: 16),
                            Text(
                              _canSendSos ? 'KIRIM SOS' : 'COOLDOWN',
                              style: const TextStyle(
                                fontSize: 24,
                                fontWeight: FontWeight.bold,
                                letterSpacing: 2,
                              ),
                            ),
                            const SizedBox(height: 8),
                            Text(
                              _canSendSos 
                                  ? 'Minta Bantuan Darurat'
                                  : 'Tunggu $_remainingCooldown detik',
                              style: TextStyle(
                                fontSize: 14,
                                color: Colors.white.withValues(alpha: 0.9),
                              ),
                            ),
                          ],
                        ),
                ),
              ),
              // Cooldown Info
              if (!_canSendSos && _remainingCooldown > 0) ...[
                const SizedBox(height: 16),
                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.orange.shade50,
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: Colors.orange.shade200),
                  ),
                  child: Row(
                    children: [
                      Icon(Icons.timer_outlined, color: Colors.orange.shade700, size: 24),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              'Cooldown Aktif',
                              style: TextStyle(
                                fontSize: 14,
                                fontWeight: FontWeight.bold,
                                color: Colors.orange.shade900,
                              ),
                            ),
                            const SizedBox(height: 4),
                            Text(
                              'Tunggu $_remainingCooldown detik sebelum dapat mengirim SOS lagi',
                              style: TextStyle(
                                fontSize: 12,
                                color: Colors.orange.shade800,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ],
              const SizedBox(height: 24),

              // Info
              Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.blue.shade50,
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: Colors.blue.shade200),
                ),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Icon(Icons.info_outline, color: Colors.blue.shade700, size: 20),
                        const SizedBox(width: 8),
                        Text(
                          'Informasi',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            color: Colors.blue.shade900,
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      '• SOS akan dikirim ke admin untuk diproses\n'
                      '• Lokasi Anda akan terkirim secara otomatis\n'
                      '• Jika tidak ada koneksi, data akan disimpan dan dikirim saat online',
                      style: TextStyle(
                        fontSize: 12,
                        color: Colors.blue.shade900,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildInfoRow(String label, String value) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SizedBox(
          width: 80,
          child: Text(
            '$label:',
            style: TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w500,
              color: Colors.grey.shade700,
            ),
          ),
        ),
        Expanded(
          child: Text(
            value,
            style: const TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.bold,
            ),
          ),
        ),
      ],
    );
  }
}

