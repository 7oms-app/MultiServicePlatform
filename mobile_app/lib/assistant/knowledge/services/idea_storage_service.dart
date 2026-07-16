import '../models/idea_model.dart';


class IdeaStorageService {

  final List<IdeaModel> _ideas = [];


  // حفظ فكرة
  void saveIdea(IdeaModel idea){

    _ideas.add(idea);

  }


  // جلب كل الأفكار
  List<IdeaModel> getIdeas(){

    return _ideas;

  }


  // جلب الأفكار العامة فقط
  List<IdeaModel> getPublicIdeas(){

    return _ideas
        .where((idea)=> idea.visibility == "public")
        .toList();

  }


  // حذف فكرة
  void deleteIdea(int id){

    _ideas.removeWhere(
      (idea)=> idea.id == id
    );

  }

}
