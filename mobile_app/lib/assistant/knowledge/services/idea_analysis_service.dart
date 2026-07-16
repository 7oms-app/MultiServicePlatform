class IdeaAnalysisService {


  Map<String,dynamic> analyze(String idea){

    String category = "other";


    if(
      idea.contains("خدمة") ||
      idea.contains("اضافة")
    ){

      category = "service";

    }


    if(
      idea.contains("تطوير") ||
      idea.contains("تحسين")
    ){

      category = "development";

    }


    double score = calculateScore(idea);


    return {

      "category": category,

      "score": score,

      "summary":
      improveIdea(idea)

    };

  }



  double calculateScore(String idea){

    double score = 50;


    if(idea.length > 30){

      score += 20;

    }


    if(
      idea.contains("مستخدم") ||
      idea.contains("خدمة")
    ){

      score += 20;

    }


    if(score > 100){

      score = 100;

    }


    return score;

  }



  String improveIdea(String idea){

    return 
    "اقتراح محسّن: $idea مع إمكانية تطويره ليخدم مستخدمي المنصة.";

  }


}
