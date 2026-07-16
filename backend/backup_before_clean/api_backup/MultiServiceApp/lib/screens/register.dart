import '../services/api.dart';
import 'package:flutter/material.dart';


class Register extends StatefulWidget {


  @override
  State<Register> createState() => _RegisterState();


}



class _RegisterState extends State<Register> {


  final nameController = TextEditingController();

  final phoneController = TextEditingController();

  final passwordController = TextEditingController();

  final cityController = TextEditingController();


  String accountType = "user";



  @override
  Widget build(BuildContext context) {


    return Scaffold(


      appBar: AppBar(

        title: Text("إنشاء حساب"),

      ),



      body: Padding(

        padding: EdgeInsets.all(20),



        child: SingleChildScrollView(


          child: Column(


            children: [


              TextField(

                controller: nameController,

                decoration: InputDecoration(

                  labelText: "الاسم"

                ),

              ),



              TextField(

                controller: phoneController,

                keyboardType: TextInputType.phone,

                decoration: InputDecoration(

                  labelText: "رقم الهاتف"

                ),

              ),



              TextField(

                controller: passwordController,

                obscureText: true,

                decoration: InputDecoration(

                  labelText: "كلمة المرور"

                ),

              ),



              TextField(

                controller: cityController,

                decoration: InputDecoration(

                  labelText: "المدينة"

                ),

              ),



              SizedBox(height:20),



              DropdownButton<String>(


                value: accountType,


                items: [


                  DropdownMenuItem(

                    value:"user",

                    child:Text("مستخدم")

                  ),



                  DropdownMenuItem(

                    value:"provider",

                    child:Text("مقدم خدمة")

                  ),



                  DropdownMenuItem(

                    value:"store",

                    child:Text("متجر")

                  )


                ],



                onChanged:(value){


                  setState((){


                    accountType=value!;


                  });


                },

              ),



              SizedBox(height:20),

ElevatedButton(

onPressed:() async {


var result = await Api.register(

nameController.text,

phoneController.text,

passwordController.text,

cityController.text,

accountType

);



print(result);



},

child:Text("تسجيل")

)

            ],


          ),


        ),


      ),


    );


  }


}
