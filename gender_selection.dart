import 'package:flutter/material.dart';
import 'user_data.dart';
import 'height_selection.dart';

class GenderSelectionScreen extends StatefulWidget {
  const GenderSelectionScreen({super.key});

  @override
  State<GenderSelectionScreen> createState() => _GenderSelectionScreenState();
}

class _GenderSelectionScreenState extends State<GenderSelectionScreen> {
  String selectedGender = "";

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        title: const Text(
          "GOKU'S GYM",
          style: TextStyle(
            color: Colors.orange,
            fontWeight: FontWeight.bold,
            letterSpacing: 1.5,
          ),
        ),
        centerTitle: true,
      ),
      body: Column(
        children: [
          const LinearProgressIndicator(
            value: 0.2,
            backgroundColor: Color(0xFFF5F5F5),
            color: Colors.orange,
          ),
          const SizedBox(height: 50),
          const Text(
            "CHOOSE YOUR PATH",
            style: TextStyle(
              color: Colors.black87,
              fontSize: 24,
              fontWeight:
                  FontWeight.w900, // Fixed: Using w900 for aggressive style
            ),
          ),
          const SizedBox(height: 10),
          const Text(
            "Select your gender to begin training",
            style: TextStyle(color: Colors.grey),
          ),
          const SizedBox(height: 40),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceEvenly,
            children: [
              genderCard("Male", Icons.male),
              genderCard("Female", Icons.female),
            ],
          ),
          const Spacer(),

          // --- THE FUNCTIONAL CONTINUE BUTTON ---
          Padding(
            padding: const EdgeInsets.all(30.0),
            child: SizedBox(
              width: double.infinity,
              height: 60,
              child: ElevatedButton(
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.orange[800],
                  disabledBackgroundColor: Colors.grey[300],
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(15),
                  ),
                  elevation: 5,
                ),
                onPressed:
                    selectedGender.isEmpty
                        ? null
                        : () {
                          // 1. Save data to our global warrior class
                          UserWarriorData.gender = selectedGender;

                          // 2. MOVE TO NEXT SCREEN
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder:
                                  (context) => const HeightSelectionScreen(),
                            ),
                          );
                        },
                child: const Text(
                  "CONTINUE",
                  style: TextStyle(
                    fontSize: 18,
                    color: Colors.white,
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

  // Helper Widget for Selectable Cards
  Widget genderCard(String gender, IconData icon) {
    bool isSelected = selectedGender == gender;
    return GestureDetector(
      onTap: () => setState(() => selectedGender = gender),
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        width: 150,
        padding: const EdgeInsets.all(20),
        decoration: BoxDecoration(
          color: isSelected ? Colors.orange[50] : Colors.white,
          borderRadius: BorderRadius.circular(20),
          border: Border.all(
            color: isSelected ? Colors.orange : Colors.grey.withOpacity(0.2),
            width: 3,
          ),
          boxShadow: [
            if (isSelected)
              BoxShadow(
                color: Colors.orange.withOpacity(0.3),
                blurRadius: 10,
                offset: const Offset(0, 5),
              ),
          ],
        ),
        child: Column(
          children: [
            Icon(
              icon,
              size: 80,
              color: isSelected ? Colors.orange : Colors.grey,
            ),
            const SizedBox(height: 15),
            Text(
              gender.toUpperCase(),
              style: TextStyle(
                color: isSelected ? Colors.orange[900] : Colors.grey,
                fontWeight: FontWeight.bold,
                fontSize: 16,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
