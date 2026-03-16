import 'package:flutter/material.dart';
import 'user_data.dart';
import 'package:http/http.dart' as http;
import 'main.dart';

class WarriorNamingScreen extends StatefulWidget {
  final List<String> selectedAreas; // Passed from the previous screen

  const WarriorNamingScreen({super.key, required this.selectedAreas});

  @override
  State<WarriorNamingScreen> createState() => _WarriorNamingScreenState();
}

class _WarriorNamingScreenState extends State<WarriorNamingScreen> {
  final TextEditingController _nameController = TextEditingController();
  bool isLoading = false;

  Future<void> finalizeAndSave() async {
    if (_nameController.text.trim().isEmpty) return;

    setState(() => isLoading = true);
    UserWarriorData.name = _nameController.text.trim();

    // The special Emulator IP we discussed
    var url = Uri.parse('http://10.0.2.2/gokus_gym/api/save_onboarding.php');

    try {
      var response = await http
          .post(
            url,
            body: {
              'user_id': '1',
              'name': UserWarriorData.name, // NEW: Sending the name to DB
              'gender': UserWarriorData.gender,
              'height': UserWarriorData.height.toString(),
              'weight': UserWarriorData.weight.toString(),
              'goal': UserWarriorData.goal,
              'focus_areas': widget.selectedAreas.join(", "),
            },
          )
          .timeout(const Duration(seconds: 10));

      if (response.statusCode == 200 && mounted) {
        Navigator.pushAndRemoveUntil(
          context,
          MaterialPageRoute(builder: (context) => const MainNavigation()),
          (route) => false,
        );
      }
    } catch (e) {
      if (mounted) {
        setState(() => isLoading = false);
        ScaffoldMessenger.of(
          context,
        ).showSnackBar(SnackBar(content: Text("Error: $e")));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white, // Keeping your white theme
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.orange),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: Column(
        children: [
          // Theme-accurate Progress Bar
          const LinearProgressIndicator(
            value: 0.9, // Almost finished
            backgroundColor: Color(0xFFF5F5F5),
            color: Colors.orange,
          ),
          const SizedBox(height: 50),
          // Warrior Graphic (Placeholder for the muscle man)
          const Icon(Icons.person_pin, size: 100, color: Colors.orange),
          const SizedBox(height: 30),
          const Text(
            "WHAT IS YOUR NAME?",
            style: TextStyle(
              fontSize: 22,
              fontWeight: FontWeight.w900,
              color: Colors.black87,
            ),
          ),
          const SizedBox(height: 40),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 40),
            child: TextField(
              controller: _nameController,
              textAlign: TextAlign.center,
              style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              decoration: const InputDecoration(
                hintText: "Enter Name",
                enabledBorder: UnderlineInputBorder(
                  borderSide: BorderSide(color: Colors.orange, width: 2),
                ),
                focusedBorder: UnderlineInputBorder(
                  borderSide: BorderSide(color: Colors.orange, width: 4),
                ),
              ),
            ),
          ),
          const Spacer(),
          Padding(
            padding: const EdgeInsets.all(30.0),
            child: SizedBox(
              width: double.infinity,
              height: 60,
              child: ElevatedButton(
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.orange[800],
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(15),
                  ),
                ),
                onPressed: isLoading ? null : finalizeAndSave,
                child:
                    isLoading
                        ? const CircularProgressIndicator(color: Colors.white)
                        : const Text(
                          "FINISH",
                          style: TextStyle(
                            color: Colors.white,
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
