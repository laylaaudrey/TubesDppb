import 'package:flutter/material.dart';
import 'package:youtube_player_flutter/youtube_player_flutter.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../models/mitigation_model.dart';
import '../../services/favorite_service.dart';
import '../../utils/youtube_helper.dart';

class MitigationDetailPage extends StatefulWidget {
  final MitigationModel mitigation;

  const MitigationDetailPage({super.key, required this.mitigation});

  @override
  State<MitigationDetailPage> createState() => _MitigationDetailPageState();
}

class _MitigationDetailPageState extends State<MitigationDetailPage> {
  YoutubePlayerController? _youtubeController;
  bool _isFavorite = false;
  bool _isLoadingFavorite = true;

  @override
  void initState() {
    super.initState();
    _loadFavoriteStatus();
    _initializeVideoPlayer();
  }

  @override
  void dispose() {
    _youtubeController?.dispose();
    super.dispose();
  }

  Future<void> _loadFavoriteStatus() async {
    final isFav = await FavoriteService.isFavorite(widget.mitigation.id);
    setState(() {
      _isFavorite = isFav;
      _isLoadingFavorite = false;
    });
  }

  Future<void> _toggleFavorite() async {
    final success = await FavoriteService.toggleFavorite(widget.mitigation.id);
    if (success) {
      setState(() {
        _isFavorite = !_isFavorite;
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(_isFavorite ? 'Ditambahkan ke favorit' : 'Dihapus dari favorit'),
            duration: const Duration(seconds: 1),
          ),
        );
      }
    }
  }

  void _initializeVideoPlayer() {
    if (widget.mitigation.isVideo && widget.mitigation.videoUrl != null) {
      final videoId = YoutubeHelper.extractVideoId(widget.mitigation.videoUrl!);
      if (videoId != null) {
        _youtubeController = YoutubePlayerController(
          initialVideoId: videoId,
          flags: const YoutubePlayerFlags(
            autoPlay: false,
            mute: false,
            enableCaption: true,
          ),
        );
      }
    }
  }

  Future<void> _openVideoInBrowser() async {
    if (widget.mitigation.videoUrl == null) return;
    
    final url = Uri.parse(widget.mitigation.videoUrl!);
    try {
      if (await canLaunchUrl(url)) {
        await launchUrl(url, mode: LaunchMode.externalApplication);
      } else {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Tidak dapat membuka video')),
          );
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: ${e.toString()}')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: Text(widget.mitigation.isArticle ? 'Detail Artikel' : 'Detail Video'),
        backgroundColor: Colors.blue.shade700,
        foregroundColor: Colors.white,
        actions: [
          IconButton(
            icon: _isLoadingFavorite
                ? const SizedBox(
                    width: 20,
                    height: 20,
                    child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                  )
                : Icon(
                    _isFavorite ? Icons.favorite : Icons.favorite_border,
                    color: _isFavorite ? Colors.red : Colors.white,
                  ),
            onPressed: _toggleFavorite,
          ),
        ],
      ),
      body: SingleChildScrollView(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Video Player (for YouTube videos)
            if (widget.mitigation.isVideo && _youtubeController != null) ...[
              Container(
                height: 250,
                color: Colors.black,
                child: YoutubePlayer(
                  controller: _youtubeController!,
                  showVideoProgressIndicator: true,
                  progressIndicatorColor: Colors.blue.shade700,
                  onReady: () {
                    setState(() {});
                  },
                ),
              ),
            ] else if (widget.mitigation.thumbnailUrl != null) ...[
              // Thumbnail for articles or non-YouTube videos
              Image.network(
                widget.mitigation.thumbnailUrl!,
                width: double.infinity,
                height: 250,
                fit: BoxFit.cover,
                errorBuilder: (context, error, stackTrace) => Container(
                  height: 250,
                  color: Colors.grey.shade200,
                  child: Center(
                    child: Icon(
                      widget.mitigation.isArticle ? Icons.article : Icons.video_library,
                      color: Colors.grey.shade400,
                      size: 64,
                    ),
                  ),
                ),
              ),
            ],

            // Content
            Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Badge
                  Row(
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                        decoration: BoxDecoration(
                          color: widget.mitigation.isArticle ? Colors.blue.shade100 : Colors.red.shade100,
                          borderRadius: BorderRadius.circular(20),
                        ),
                        child: Text(
                          widget.mitigation.isArticle ? 'Artikel' : 'Video',
                          style: TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.w600,
                            color: widget.mitigation.isArticle ? Colors.blue.shade700 : Colors.red.shade700,
                          ),
                        ),
                      ),
                      if (widget.mitigation.category != null) ...[
                        const SizedBox(width: 8),
                        Text(
                          widget.mitigation.category!,
                          style: TextStyle(
                            fontSize: 14,
                            color: Colors.grey.shade600,
                          ),
                        ),
                      ],
                    ],
                  ),
                  const SizedBox(height: 16),

                  // Title
                  Text(
                    widget.mitigation.title,
                    style: const TextStyle(
                      fontSize: 24,
                      fontWeight: FontWeight.bold,
                      color: Colors.black87,
                    ),
                  ),
                  const SizedBox(height: 16),

                  // Date
                  Row(
                    children: [
                      Icon(Icons.calendar_today, size: 16, color: Colors.grey.shade600),
                      const SizedBox(width: 8),
                      Text(
                        widget.mitigation.formattedDate,
                        style: TextStyle(
                          fontSize: 14,
                          color: Colors.grey.shade600,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 24),

                  // Content
                  if (widget.mitigation.isArticle && widget.mitigation.content != null) ...[
                    const Text(
                      'Konten',
                      style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                        color: Colors.black87,
                      ),
                    ),
                    const SizedBox(height: 12),
                    Text(
                      widget.mitigation.content!,
                      style: TextStyle(
                        fontSize: 16,
                        color: Colors.grey.shade700,
                        height: 1.6,
                      ),
                    ),
                  ] else if (widget.mitigation.isVideo) ...[
                    if (widget.mitigation.description != null) ...[
                      const Text(
                        'Deskripsi',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: Colors.black87,
                        ),
                      ),
                      const SizedBox(height: 12),
                      Text(
                        widget.mitigation.description!,
                        style: TextStyle(
                          fontSize: 16,
                          color: Colors.grey.shade700,
                          height: 1.6,
                        ),
                      ),
                      const SizedBox(height: 24),
                    ],
                    // Video URL button (if not YouTube or player failed)
                    if (widget.mitigation.videoUrl != null && _youtubeController == null) ...[
                      ElevatedButton.icon(
                        onPressed: _openVideoInBrowser,
                        icon: const Icon(Icons.play_circle_filled),
                        label: const Text('Buka Video di Browser'),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Colors.blue.shade700,
                          foregroundColor: Colors.white,
                          padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 12),
                        ),
                      ),
                    ],
                  ],
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
