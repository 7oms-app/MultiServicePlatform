import '../models/idea_model.dart';


class IdeaShareService {


  bool canShare(IdeaModel idea){

    return idea.visibility == "public";

  }



  String createPublicMessage(IdeaModel idea){

    return """

اقتراح جديد من مجتمع التطبيق:

${idea.content}

التقييم:
${idea.score}%

""";

  }

}
