class MitigationModel {
  final int id;
  final String type; // 'article' or 'video'
  final String title;
  final String? category;
  final String? thumbnailUrl;
  final DateTime createdAt;
  
  // For article
  final String? content;
  
  // For video
  final String? videoUrl;
  final String? description;

  MitigationModel({
    required this.id,
    required this.type,
    required this.title,
    this.category,
    this.thumbnailUrl,
    required this.createdAt,
    this.content,
    this.videoUrl,
    this.description,
  });

  factory MitigationModel.fromJson(Map<String, dynamic> json) {
    return MitigationModel(
      id: json['id'] as int,
      type: json['type'] as String,
      title: json['title'] as String,
      category: json['category'] as String?,
      thumbnailUrl: json['thumbnail_url'] as String?,
      createdAt: DateTime.parse(json['created_at'] as String),
      content: json['content'] as String?,
      videoUrl: json['video_url'] as String?,
      description: json['description'] as String?,
    );
  }

  bool get isArticle => type == 'article';
  bool get isVideo => type == 'video';

  String get formattedDate {
    final months = [
      'Jan',
      'Feb',
      'Mar',
      'Apr',
      'Mei',
      'Jun',
      'Jul',
      'Agu',
      'Sep',
      'Okt',
      'Nov',
      'Des'
    ];
    return '${createdAt.day.toString().padLeft(2, '0')} ${months[createdAt.month - 1]} ${createdAt.year}';
  }
}

