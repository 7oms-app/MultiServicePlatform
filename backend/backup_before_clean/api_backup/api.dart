        Uri.parse("$baseUrl/login.php"),

        body: {"phone": phone, "password": password},
      );

      return jsonDecode(response.body);
    } catch (e) {
      return {"success": false, "message": "Connection error: $e"};
    }
  }

  static Future<Map<String, dynamic>> register(
    String name,
    String phone,
    String password,
  ) async {
    try {
      final response = await http.post(
        Uri.parse("$baseUrl/register.php"),

        body: {"name": name, "phone": phone, "password": password},
      );

      return jsonDecode(response.body);
    } catch (e) {
      return {"success": false, "message": "Connection error: $e"};
    }
  }
}
