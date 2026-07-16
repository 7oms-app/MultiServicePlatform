import 'package:flutter/material.dart';
import 'screens/home.dart';
import 'screens/login.dart';

void main() {
  runApp(MultiServiceApp());
}

class MultiServiceApp extends StatelessWidget {

  @override
  Widget build(BuildContext context) {

    return MaterialApp(

      debugShowCheckedModeBanner: false,

      title: "Multi Service",

      theme: ThemeData(

        primarySwatch: Colors.blue,

      ),

      home: Login(),

    );

  }

}
