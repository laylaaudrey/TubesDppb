import 'package:flutter/material.dart';
import '../../services/api_service.dart';
import '../../services/favorite_service.dart';
import '../../models/mitigation_model.dart';
import 'mitigation_detail_page.dart';

class MitigationPage extends StatefulWidget {
  const MitigationPage({super.key});

  @override
  State<MitigationPage> createState() => _MitigationPageState();
}

class _MitigationPageState extends State<MitigationPage> with SingleTickerProviderStateMixin {
  List<MitigationModel> _allArticles = [];
  List<MitigationModel> _allVideos = [];
  List<MitigationModel> _filteredArticles = [];
  List<MitigationModel> _filteredVideos = [];
  List<MitigationModel> _favorites = [];
  
  bool _isLoading = true;
  String? _errorMessage;
  late TabController _tabController;
  
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  String? _selectedCategory;
  Set<int> _favoriteIds = {};

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 3, vsync: this);
    _tabController.addListener(_onTabChanged);
    _loadMitigation();
    _loadFavorites();
  }

  @override
  void dispose() {
    _tabController.dispose();
    _searchController.dispose();
    super.dispose();
  }

  void _onTabChanged() {
    if (_tabController.index == 2) {
      _loadFavorites();
    }
  }

  Future<void> _loadFavorites() async {
    final favoriteIds = await FavoriteService.getFavorites();
    setState(() {
      _favoriteIds = favoriteIds.toSet();
    });
    _updateFavoritesList();
  }

  void _updateFavoritesList() {
    final allItems = [..._allArticles, ..._allVideos];
    _favorites = allItems.where((item) => _favoriteIds.contains(item.id)).toList();
    _applyFilters();
  }

  Future<void> _loadMitigation() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final response = await ApiService.get('/mitigasi');
      
      if (response['success'] == true) {
        setState(() {
          _allArticles = (response['articles'] as List<dynamic>?)
                  ?.map((json) => MitigationModel.fromJson(json as Map<String, dynamic>))
                  .toList() ?? [];
          _allVideos = (response['videos'] as List<dynamic>?)
                  ?.map((json) => MitigationModel.fromJson(json as Map<String, dynamic>))
                  .toList() ?? [];
          _isLoading = false;
        });
        _applyFilters();
        _loadFavorites();
      } else {
        setState(() {
          _errorMessage = 'Gagal memuat data mitigasi';
          _isLoading = false;
        });
      }
    } catch (e) {
      setState(() {
        _errorMessage = 'Gagal memuat data mitigasi: ${e.toString().replaceAll('ApiException: ', '')}';
        _isLoading = false;
      });
    }
  }

  void _applyFilters() {
    setState(() {
      // Filter articles
      _filteredArticles = _allArticles.where((article) {
        final matchesSearch = _searchQuery.isEmpty ||
            article.title.toLowerCase().contains(_searchQuery.toLowerCase()) ||
            (article.content?.toLowerCase().contains(_searchQuery.toLowerCase()) ?? false);
        final matchesCategory = _selectedCategory == null || article.category == _selectedCategory;
        return matchesSearch && matchesCategory;
      }).toList();

      // Filter videos
      _filteredVideos = _allVideos.where((video) {
        final matchesSearch = _searchQuery.isEmpty ||
            video.title.toLowerCase().contains(_searchQuery.toLowerCase()) ||
            (video.description?.toLowerCase().contains(_searchQuery.toLowerCase()) ?? false);
        final matchesCategory = _selectedCategory == null || video.category == _selectedCategory;
        return matchesSearch && matchesCategory;
      }).toList();

      // Update favorites list
      final allItems = [..._allArticles, ..._allVideos];
      _favorites = allItems
          .where((item) => _favoriteIds.contains(item.id))
          .where((item) {
            final matchesSearch = _searchQuery.isEmpty ||
                item.title.toLowerCase().contains(_searchQuery.toLowerCase());
            final matchesCategory = _selectedCategory == null || item.category == _selectedCategory;
            return matchesSearch && matchesCategory;
          })
          .toList();
    });
  }

  List<String> get _availableCategories {
    final categories = <String>{};
    for (var item in [..._allArticles, ..._allVideos]) {
      if (item.category != null && item.category!.isNotEmpty) {
        categories.add(item.category!);
      }
    }
    return categories.toList()..sort();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: const Text('Mitigasi Bencana'),
        backgroundColor: Colors.blue.shade700,
        foregroundColor: Colors.white,
        bottom: TabBar(
          controller: _tabController,
          labelColor: Colors.white,
          unselectedLabelColor: Colors.white70,
          indicatorColor: Colors.white,
          tabs: const [
            Tab(icon: Icon(Icons.article), text: 'Artikel'),
            Tab(icon: Icon(Icons.video_library), text: 'Video'),
            Tab(icon: Icon(Icons.favorite), text: 'Favorit'),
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
                    hintText: 'Cari artikel atau video...',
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
                // Category Filter
                if (_availableCategories.isNotEmpty)
                  SingleChildScrollView(
                    scrollDirection: Axis.horizontal,
                    child: Row(
                      children: [
                        FilterChip(
                          label: const Text('Semua'),
                          selected: _selectedCategory == null,
                          onSelected: (selected) {
                            if (selected) {
                              setState(() {
                                _selectedCategory = null;
                              });
                              _applyFilters();
                            }
                          },
                        ),
                        const SizedBox(width: 8),
                        ..._availableCategories.map((category) {
                          return Padding(
                            padding: const EdgeInsets.only(right: 8),
                            child: FilterChip(
                              label: Text(category),
                              selected: _selectedCategory == category,
                              onSelected: (selected) {
                                setState(() {
                                  _selectedCategory = selected ? category : null;
                                });
                                _applyFilters();
                              },
                            ),
                          );
                        }),
                      ],
                    ),
                  ),
              ],
            ),
          ),
          // Content
          Expanded(
            child: RefreshIndicator(
              onRefresh: _loadMitigation,
              child: _isLoading
                  ? const Center(child: CircularProgressIndicator())
                  : _errorMessage != null
                      ? _buildErrorState()
                      : TabBarView(
                          controller: _tabController,
                          children: [
                            _buildArticlesList(),
                            _buildVideosList(),
                            _buildFavoritesList(),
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
              onPressed: _loadMitigation,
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

  Widget _buildArticlesList() {
    if (_filteredArticles.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(Icons.article_outlined, size: 64, color: Colors.grey.shade400),
              const SizedBox(height: 16),
              Text(
                _searchQuery.isNotEmpty || _selectedCategory != null
                    ? 'Tidak ada artikel yang sesuai'
                    : 'Belum ada artikel',
                style: TextStyle(color: Colors.grey.shade600),
              ),
            ],
          ),
        ),
      );
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _filteredArticles.length,
      itemBuilder: (context, index) {
        final article = _filteredArticles[index];
        return _buildMitigationCard(article);
      },
    );
  }

  Widget _buildVideosList() {
    if (_filteredVideos.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(Icons.video_library_outlined, size: 64, color: Colors.grey.shade400),
              const SizedBox(height: 16),
              Text(
                _searchQuery.isNotEmpty || _selectedCategory != null
                    ? 'Tidak ada video yang sesuai'
                    : 'Belum ada video',
                style: TextStyle(color: Colors.grey.shade600),
              ),
            ],
          ),
        ),
      );
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _filteredVideos.length,
      itemBuilder: (context, index) {
        final video = _filteredVideos[index];
        return _buildMitigationCard(video);
      },
    );
  }

  Widget _buildFavoritesList() {
    if (_favorites.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(Icons.favorite_border, size: 64, color: Colors.grey.shade400),
              const SizedBox(height: 16),
              Text(
                'Belum ada favorit',
                style: TextStyle(
                  fontSize: 18,
                  fontWeight: FontWeight.w500,
                  color: Colors.grey.shade600,
                ),
              ),
              const SizedBox(height: 8),
              Text(
                'Tap ikon hati untuk menambahkan ke favorit',
                style: TextStyle(color: Colors.grey.shade500),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      );
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: _favorites.length,
      itemBuilder: (context, index) {
        final item = _favorites[index];
        return _buildMitigationCard(item);
      },
    );
  }

  Widget _buildMitigationCard(MitigationModel item) {
    final isFavorite = _favoriteIds.contains(item.id);
    
    return Card(
      margin: const EdgeInsets.only(bottom: 16),
      elevation: 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
      ),
      child: InkWell(
        onTap: () async {
          await Navigator.push(
            context,
            MaterialPageRoute(
              builder: (context) => MitigationDetailPage(mitigation: item),
            ),
          );
          // Reload favorites when returning from detail page
          _loadFavorites();
        },
        borderRadius: BorderRadius.circular(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            SizedBox(
              width: double.infinity,
              child: Stack(
                fit: StackFit.passthrough,
                children: [
                // Thumbnail/Placeholder - Full width
                ClipRRect(
                  borderRadius: const BorderRadius.vertical(top: Radius.circular(12)),
                  child: item.thumbnailUrl != null
                      ? Image.network(
                          item.thumbnailUrl!,
                          height: 200,
                          width: double.infinity,
                          fit: BoxFit.cover,
                          errorBuilder: (context, error, stackTrace) => Container(
                            height: 200,
                            width: double.infinity,
                            color: Colors.grey.shade200,
                            child: Icon(
                              item.isArticle ? Icons.article : Icons.video_library,
                              color: Colors.grey.shade400,
                              size: 48,
                            ),
                          ),
                        )
                      : Container(
                          height: 200,
                          width: double.infinity,
                          color: Colors.grey.shade200,
                          child: Icon(
                            item.isArticle ? Icons.article : Icons.video_library,
                            color: Colors.grey.shade400,
                            size: 48,
                          ),
                        ),
                ),
                // Favorite button overlay - positioned at top right
                Positioned(
                  top: 8,
                  right: 8,
                  child: Material(
                    color: Colors.transparent,
                    child: InkWell(
                      onTap: () async {
                        final success = await FavoriteService.toggleFavorite(item.id);
                        if (success) {
                          await _loadFavorites();
                          if (mounted) {
                            ScaffoldMessenger.of(context).showSnackBar(
                              SnackBar(
                                content: Text(
                                  _favoriteIds.contains(item.id)
                                      ? 'Ditambahkan ke favorit'
                                      : 'Dihapus dari favorit',
                                ),
                                duration: const Duration(seconds: 1),
                              ),
                            );
                          }
                        }
                      },
                      borderRadius: BorderRadius.circular(20),
                      child: Container(
                        padding: const EdgeInsets.all(8),
                        decoration: BoxDecoration(
                          color: Colors.black.withValues(alpha: 0.5),
                          shape: BoxShape.circle,
                        ),
                        child: Icon(
                          isFavorite ? Icons.favorite : Icons.favorite_border,
                          color: isFavorite ? Colors.red : Colors.white,
                          size: 24,
                        ),
                      ),
                    ),
                  ),
                ),
                ],
              ),
            ),
            Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: item.isArticle ? Colors.blue.shade100 : Colors.red.shade100,
                          borderRadius: BorderRadius.circular(4),
                        ),
                        child: Text(
                          item.isArticle ? 'Artikel' : 'Video',
                          style: TextStyle(
                            fontSize: 12,
                            fontWeight: FontWeight.w600,
                            color: item.isArticle ? Colors.blue.shade700 : Colors.red.shade700,
                          ),
                        ),
                      ),
                      if (item.category != null) ...[
                        const SizedBox(width: 8),
                        Text(
                          item.category!,
                          style: TextStyle(
                            fontSize: 12,
                            color: Colors.grey.shade600,
                          ),
                        ),
                      ],
                    ],
                  ),
                  const SizedBox(height: 12),
                  Text(
                    item.title,
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: Colors.black87,
                    ),
                  ),
                  if (item.isVideo && item.description != null) ...[
                    const SizedBox(height: 8),
                    Text(
                      item.description!,
                      style: TextStyle(
                        fontSize: 14,
                        color: Colors.grey.shade600,
                      ),
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                  ],
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Icon(
                        item.isArticle ? Icons.article : Icons.play_circle_outline,
                        size: 16,
                        color: Colors.grey.shade500,
                      ),
                      const SizedBox(width: 4),
                      Text(
                        item.formattedDate,
                        style: TextStyle(
                          fontSize: 12,
                          color: Colors.grey.shade500,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
