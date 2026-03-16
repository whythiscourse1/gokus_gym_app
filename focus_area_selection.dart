import 'package:flutter/material.dart';
import 'warrior_naming_screen.dart'; // We will create this next

class FocusAreaSelectionScreen extends StatefulWidget {
  const FocusAreaSelectionScreen({super.key});

  @override
  State<FocusAreaSelectionScreen> createState() =>
      _FocusAreaSelectionScreenState();
}

class _FocusAreaSelectionScreenState extends State<FocusAreaSelectionScreen> {
  final List<String> areas = [
    "Chest",
    "Back",
    "Arms",
    "Abdominals",
    "Legs",
    "Shoulders",
  ];

  List<String> selectedAreas = [];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.orange),
          onPressed: () => Navigator.pop(context),
        ),
        title: const Text(
          "GOKU'S GYM",
          style: TextStyle(color: Colors.orange, fontWeight: FontWeight.bold),
        ),
        centerTitle: true,
      ),
      body: Column(
        children: [
          const LinearProgressIndicator(
            value: 0.8, // Progressing towards the end
            backgroundColor: Color(0xFFF5F5F5),
            color: Colors.orange,
          ),
          const SizedBox(height: 40),
          const Text(
            "WHAT IS YOUR FOCUS?",
            style: TextStyle(
              color: Colors.black87,
              fontSize: 24,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 10),
          const Text(
            "Select one or more body parts to train",
            style: TextStyle(color: Colors.grey),
          ),
          const SizedBox(height: 20),
          Expanded(
            child: ListView.builder(
              itemCount: areas.length,
              itemBuilder: (context, index) {
                bool isSelected = selectedAreas.contains(areas[index]);
                return Padding(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 25,
                    vertical: 8,
                  ),
                  child: GestureDetector(
                    onTap: () {
                      setState(() {
                        isSelected
                            ? selectedAreas.remove(areas[index])
                            : selectedAreas.add(areas[index]);
                      });
                    },
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 200),
                      padding: const EdgeInsets.all(20),
                      decoration: BoxDecoration(
                        color: isSelected ? Colors.orange[50] : Colors.white,
                        borderRadius: BorderRadius.circular(15),
                        border: Border.all(
                          color:
                              isSelected
                                  ? Colors.orange
                                  : Colors.grey.withOpacity(0.2),
                          width: 2,
                        ),
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            areas[index].toUpperCase(),
                            style: TextStyle(
                              color:
                                  isSelected
                                      ? Colors.orange[900]
                                      : Colors.black54,
                              fontSize: 16,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                          Icon(
                            isSelected
                                ? Icons.check_box
                                : Icons.check_box_outline_blank,
                            color:
                                isSelected ? Colors.orange : Colors.grey[300],
                          ),
                        ],
                      ),
                    ),
                  ),
                );
              },
            ),
          ),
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
                ),
                // CHANGED: Instead of saving to DB, go to Naming Screen
                onPressed:
                    selectedAreas.isEmpty
                        ? null
                        : () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder:
                                  (context) => WarriorNamingScreen(
                                    selectedAreas: selectedAreas,
                                  ),
                            ),
                          );
                        },
                child: const Text(
                  "NEXT STEP",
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
}
