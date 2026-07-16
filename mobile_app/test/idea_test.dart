import 'package:flutter_test/flutter_test.dart';

import '../lib/assistant/knowledge/controllers/idea_controller.dart';


void main(){

  test(
    "Idea system test",
    (){

      final controller =
      IdeaController();


      controller.addIdea(
        "إضافة خدمة تنظيف المنازل للمستخدمين",
        1
      );


      final ideas =
      controller.getIdeas();


      expect(
        ideas.length,
        1
      );


      print(
        "الفكرة: ${ideas[0].content}"
      );


      print(
        "التصنيف: ${ideas[0].category}"
      );


      print(
        "التقييم: ${ideas[0].score}"
      );


    }
  );

}
