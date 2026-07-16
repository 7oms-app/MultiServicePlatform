import 'package:flutter/material.dart';

class Login extends StatefulWidget {

  @override
  State<Login> createState() => _LoginState();

}


class _LoginState extends State<Login> {


  final phoneController = TextEditingController();

  final passwordController = TextEditingController();



  @override
  Widget build(BuildContext context) {

    return Scaffold(

      appBar: AppBar(

        title: Text("تسجيل الدخول"),

      ),


      body: Padding(

        padding: EdgeInsets.all(20),


        child: Column(

          mainAxisAlignment: MainAxisAlignment.center,


          children: [


            TextField(

              controller: phoneController,

              keyboardType: TextInputType.phone,

              decoration: InputDecoration(

                labelText: "رقم الهاتف",

                border: OutlineInputBorder(),

              ),

            ),


            SizedBox(height: 15),



            TextField(

              controller: passwordController,

              obscureText: true,

              decoration: InputDecoration(

                labelText: "كلمة المرور",

                border: OutlineInputBorder(),

              ),

            ),


            SizedBox(height: 25),



            SizedBox(

              width: double.infinity,


              child: ElevatedButton(

                onPressed: () {


                  print(

                  "Phone: ${phoneController.text}"

                  );


                  print(

                  "Password: ${passwordController.text}"

                  );


                },


                child: Text(

                  "دخول"

                ),

              ),

            ),



            TextButton(

              onPressed: () {


                // لاحقًا نفتح صفحة إنشاء الحساب


              },


              child: Text(

                "إنشاء حساب جديد"

              ),

            )

          ],

        ),

      ),

    );

  }

}
