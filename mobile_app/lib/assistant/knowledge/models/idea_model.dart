class IdeaModel {
  final int? id;
  final String content;
  final int userId;
  final String category;
  final String visibility;
  final double score;
  final String status;
  final DateTime createdAt;

  IdeaModel({
    this.id,
    required this.content,
    required this.userId,
    required this.category,
    required this.visibility,
    required this.score,
    required this.status,
    required this.createdAt,
  });


  Map<String, dynamic> toMap() {
    return {
      "id": id,
      "content": content,
      "user_id": userId,
      "category": category,
      "visibility": visibility,
      "score": score,
      "status": status,
      "created_at": createdAt.toIso8601String(),
    };
  }


  factory IdeaModel.fromMap(Map<String,dynamic> map){

    return IdeaModel(
      id: map["id"],
      content: map["content"],
      userId: map["user_id"],
      category: map["category"],
      visibility: map["visibility"],
      score: map["score"],
      status: map["status"],
      createdAt: DateTime.parse(
        map["created_at"]
      ),
    );

  }
}
