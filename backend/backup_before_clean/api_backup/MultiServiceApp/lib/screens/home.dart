import 'package:flutter/material.dart';


class Home extends StatelessWidget {


  @override
  Widget build(BuildContext context) {


    return Scaffold(


      appBar: AppBar(

        title: Text("منصة الخدمات"),

      ),



      body: SingleChildScrollView(


        child: Column(


          children: [


            Padding(

              padding: EdgeInsets.all(15),

              child: TextField(

                decoration: InputDecoration(

                  hintText: "ابحث عن خدمة أو مهنة",

                  prefixIcon: Icon(Icons.search),

                  border: OutlineInputBorder(),

                ),

              ),

            ),



            ListTile(

              title: Text("أقسام الخدمات"),

            ),



            Container(

              height: 100,

              child: ListView(

                scrollDirection: Axis.horizontal,

                children: [


                  category("سباكة"),

                  category("كهرباء"),

                  category("برمجة"),

                  category("تصميم"),

                  category("تنظيف"),


                ],

              ),

            ),



            ListTile(

              title: Text("مقدمو الخدمة المميزون 💎"),

            ),



            providerCard(

              "محمد - سباك",

              "⭐⭐⭐⭐⭐"

            ),



            providerCard(

              "أحمد - مبرمج",

              "⭐⭐⭐⭐"

            ),



          ],

        ),

      ),


    );


  }



  Widget category(String name){


    return Card(

      child: Container(

        width: 100,

        alignment: Alignment.center,

        child: Text(name),

      ),

    );


  }



  Widget providerCard(String name, String rating){


    return Card(

      child: ListTile(

        leading: Icon(Icons.person),

        title: Text(name),

        subtitle: Text(rating),

        trailing: Icon(Icons.arrow_forward),

      ),

    );


  }



}
