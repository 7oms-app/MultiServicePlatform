import '../models/idea_model.dart';
import '../services/idea_storage_service.dart';
import '../services/idea_analysis_service.dart';


class IdeaController {


final IdeaStorageService storage =
IdeaStorageService();


final IdeaAnalysisService analyzer =
IdeaAnalysisService();



void addIdea(
String text,
int userId
){

final result =
analyzer.analyze(text);



final idea = IdeaModel(

content: text,

userId: userId,

category: result["category"],

visibility: "private",

score: result["score"],

status: "new",

createdAt: DateTime.now(),

);



storage.saveIdea(idea);


}



List<IdeaModel> getIdeas(){

return storage.getIdeas();

}


}
