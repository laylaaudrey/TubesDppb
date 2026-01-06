class NewsModel {
  final int id;
  final String title;
  final String content;
  final String location;
  final String? photoPath;
  final NewsAuthor author;
  final DateTime createdAt;

  NewsModel({
    required this.id,
    required this.title,
    required this.content,
    required this.location,
    this.photoPath,
    required this.author,
    required this.createdAt,
  });

  factory NewsModel.fromJson(Map<String, dynamic> json) {
    return NewsModel(
      id: json['id'] as int,
      title: json['title'] as String,
      content: json['content'] as String,
      location: json['location'] as String,
      photoPath: json['photo_path'] as String?,
      author: NewsAuthor.fromJson(json['author'] as Map<String, dynamic>),
      createdAt: DateTime.parse(json['created_at'] as String),
    );
  }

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

class NewsAuthor {
  final int id;
  final String name;

  NewsAuthor({
    required this.id,
    required this.name,
  });

  factory NewsAuthor.fromJson(Map<String, dynamic> json) {
    return NewsAuthor(
      id: json['id'] as int,
      name: json['name'] as String,
    );
  }
}

