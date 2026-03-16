import 'package:flutter/material.dart';
import 'user_data.dart';
import 'weight_selection.dart';

class HeightSelectionScreen extends StatefulWidget {
  const HeightSelectionScreen({super.key});

  @override
  _HeightSelectionScreenState createState() => _HeightSelectionScreenState();
}

class _HeightSelectionScreenState extends State<HeightSelectionScreen> {
  int selectedHeight = 170; // Default height

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor:
          Colors.white, // White background to match your web system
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
          // Progress bar updated to Orange
          const LinearProgressIndicator(
            value: 0.4, // Progressing further!
            backgroundColor: Color(0xFFF5F5F5),
            color: Colors.orange,
          ),
          const SizedBox(height: 50),
          const Text(
            "HOW TALL ARE YOU?",
            style: TextStyle(
              color: Colors.black87,
              fontSize: 24,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 10),
          const Text(
            "Height in cm. Standard for power level calculation.",
            style: TextStyle(color: Colors.grey),
          ),

          // --- THE RULER SECTION ---
          Expanded(
            child: Stack(
              alignment: Alignment.center,
              children: [
                // Visual Ruler lines on the side (Optional aesthetic)
                Positioned(
                  left: 40,
                  top: 0,
                  bottom: 0,
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                    children: List.generate(
                      15,
                      (index) => Container(
                        width: 20,
                        height: 2,
                        color: Colors.orange.withOpacity(0.2),
                      ),
                    ),
                  ),
                ),

                ListWheelScrollView.useDelegate(
                  itemExtent: 80,
                  physics: const FixedExtentScrollPhysics(),
                  onSelectedItemChanged: (index) {
                    setState(() {
                      selectedHeight = 140 + index;
                    });
                  },
                  childDelegate: ListWheelChildBuilderDelegate(
                    builder: (context, index) {
                      int val = 140 + index;
                      bool isSelected = val == selectedHeight;
                      return Center(
                        child: Text(
                          "$val",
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
                    childCount: 81, // 140cm to 220cm
                  ),
                ),

                // Orange Selection Indicator Lines
                Container(
                  height: 85,
                  width: 150,
                  decoration: BoxDecoration(
                    border: Border.symmetric(
                      horizontal: BorderSide(
                        color: Colors.orange.withOpacity(0.5),
                        width: 3,
                      ),
                    ),
                  ),
                ),

                // "cm" label
                const Positioned(
                  right: 80,
                  child: Text(
                    "cm",
                    style: TextStyle(
                      color: Colors.orange,
                      fontWeight: FontWeight.bold,
                      fontSize: 20,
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
                  UserWarriorData.height = selectedHeight;
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => const WeightSelectionScreen(),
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
