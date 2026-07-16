
	mport 'dart:convert';
import 'package:http/http.dart' as http;


class Api {


  static String url =
      "http://127.0.0.1/register.php";



  static Future<Map<String, dynamic>> register(

      String name,
      String phone,
      String password,
      String city,
      String accountType

  ) async {


    var response = await http.post(

      Uri.parse(url),

      body: {


        "name": name,

        "phone": phone,

        "password": password,

        "city": city,

        "account_type": accountType


      },

    );


    return jsonDecode(response.body);


  }


}
