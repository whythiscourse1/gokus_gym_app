import 'package:flutter/material.dart';
import 'user_data.dart';
import 'goal_selection.dart';

class WeightSelectionScreen extends StatefulWidget {
  const WeightSelectionScreen({super.key});

  @override
  _WeightSelectionScreenState createState() => _WeightSelectionScreenState();
}

class _WeightSelectionScreenState extends State<WeightSelectionScreen> {
  int selectedWeight = 60; // Default in kg

  double calculateBMI() {
    // Safety check for height to avoid division by zero
    double heightInMeters =
        (UserWarriorData.height > 0 ? UserWarriorData.height : 170) / 100;
    return selectedWeight / (heightInMeters * heightInMeters);
  }

  @override
  Widget build(BuildContext context) {
    double bmi = calculateBMI();

    return Scaffold(
      backgroundColor: Colors.white, // White background for the system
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
            value: 0.6, // Moving closer to the goal!
            backgroundColor: Color(0xFFF5F5F5),
            color: Colors.orange,
          ),
          const SizedBox(height: 50),
          const Text(
            "WHAT IS YOUR WEIGHT?",
            style: TextStyle(
              color: Colors.black87,
              fontSize: 24,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 10),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
            decoration: BoxDecoration(
              color: Colors.orange[50],
              borderRadius: BorderRadius.circular(20),
            ),
            child: Text(
              "BMI: ${bmi.toStringAsFixed(1)}",
              style: const TextStyle(
                color: Colors.orange,
                fontSize: 20,
                fontWeight: FontWeight.bold,
              ),
            ),
          ),
          const SizedBox(height: 50),

          // --- THE WEIGHT WHEEL ---
          Expanded(
            child: Stack(
              alignment: Alignment.center,
              children: [
                ListWheelScrollView.useDelegate(
                  itemExtent: 80,
                  physics: const FixedExtentScrollPhysics(),
                  onSelectedItemChanged: (index) {
                    setState(() {
                      selectedWeight = 40 + index;
                    });
                  },
                  childDelegate: ListWheelChildBuilderDelegate(
                    builder: (context, index) {
                      int val = 40 + index;
                      bool isSelected = val == selectedWeight;
                      return Center(
                        child: Text(
                          "$val kg",
                          style: TextStyle(
                            fontSize: isSelected ? 50 : 30,
                            color:
                                isSelected ? Colors.orange : Colors.grey[400],
                            fontWeight:
                                isSelected
                                    ? FontWeight.w900
                                    : FontWeight.normal,
                          ),
                        ),
                      );
                    },
                    childCount: 111, // 40kg to 150kg
                  ),
                ),

                // Orange Selection Indicator
                Container(
                  height: 85,
                  width: 180,
                  decoration: BoxDecoration(
                    border: Border.symmetric(
                      horizontal: BorderSide(
                        color: Colors.orange.withOpacity(0.5),
                        width: 3,
                      ),
                    ),
                  ),
                ),
              ],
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
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(15),
                  ),
                  elevation: 5,
                ),
                onPressed: () {
                  UserWarriorData.weight = selectedWeight;
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => const GoalSelectionScreen(),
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
}
