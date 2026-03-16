import 'package:shared_preferences/shared_preferences.dart';

class UserWarriorData {
  static String name = "";
  static String gender = "";
  static int height = 170;
  static int weight = 70;
  static String goal = "";
  static List<String> focusAreas = [];

  // NEW: Save data locally
  static Future<void> saveToLocal() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setBool('isLoggedIn', true);
    await prefs.setString('name', name);
    await prefs.setString('goal', goal);
    await prefs.setInt('weight', weight);
    // Add others as needed
  }
}
