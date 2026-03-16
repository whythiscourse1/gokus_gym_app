import 'package:flutter/material.dart';
import 'user_data.dart';
import 'focus_area_selection.dart';

class GoalSelectionScreen extends StatefulWidget {
  const GoalSelectionScreen({super.key});

  @override
  _GoalSelectionScreenState createState() => _GoalSelectionScreenState();
}

class _GoalSelectionScreenState extends State<GoalSelectionScreen> {
  String selectedGoal = "";

  final List<String> goals = [
    "Keep Fit",
    "Muscle Gain",
    "Weight Loss",
    "Strength Training",
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white, // White theme
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Colors.orange),
          onPressed: () => Navigator.pop(context),
        ),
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
            value: 0.8, // Almost there!
            backgroundColor: Color(0xFFF5F5F5),
            color: Colors.orange,
          ),
          const SizedBox(height: 50),
          const Text(
            "WHAT IS YOUR GOAL?",
            style: TextStyle(
              color: Colors.black87,
              fontSize: 24,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 10),
          const Text(
            "Choose the path of your training",
            style: TextStyle(color: Colors.grey),
          ),
          const SizedBox(height: 30),

          Expanded(
            child: ListView.builder(
              itemCount: goals.length,
              itemBuilder: (context, index) {
                bool isSelected = selectedGoal == goals[index];
                return Padding(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 25,
                    vertical: 10,
                  ),
                  child: GestureDetector(
                    onTap: () => setState(() => selectedGoal = goals[index]),
                    child: AnimatedContainer(
                      duration: const Duration(milliseconds: 200),
                      padding: const EdgeInsets.all(22),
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
                        boxShadow: [
                          if (isSelected)
                            BoxShadow(
                              color: Colors.orange.withOpacity(0.1),
                              blurRadius: 10,
                              offset: const Offset(0, 4),
                            ),
                        ],
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            goals[index].toUpperCase(),
                            style: TextStyle(
                              color:
                                  isSelected
                                      ? Colors.orange[900]
                                      : Colors.black54,
                              fontSize: 16,
                              fontWeight:
                                  isSelected
                                      ? FontWeight.w900
                                      : FontWeight.bold,
                            ),
                          ),
                          Icon(
                            isSelected
                                ? Icons.check_circle
                                : Icons.circle_outlined,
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

          // --- CONTINUE BUTTON ---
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
                    selectedGoal.isEmpty
                        ? null
                        : () {
                          UserWarriorData.goal = selectedGoal;
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder:
                                  (context) => const FocusAreaSelectionScreen(),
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
