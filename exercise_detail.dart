import 'package:flutter/material.dart';
import 'package:http/http.dart' as http; // New import for the API call

class ExerciseDetailScreen extends StatelessWidget {
  final Map<String, dynamic> workoutData;

  const ExerciseDetailScreen({super.key, required this.workoutData});

  @override
  Widget build(BuildContext context) {
    String imageName = workoutData['exercise_image'] ?? 'default.png';
    final imageUrl = 'http://10.0.2.2/gokus_gym/images/$imageName';

    return Scaffold(
      backgroundColor: Colors.black,
      appBar: AppBar(
        title: Text(
          "FORM CHECK: ${workoutData['exercise_name']?.toUpperCase()}",
        ),
        backgroundColor: Colors.orange[900],
        centerTitle: true,
      ),
      body: Column(
        children: [
          // 1. Exercise Visual Panel (White Card)
          Card(
            color: Colors.white,
            margin: const EdgeInsets.all(15),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(15),
            ),
            child: Container(
              height: 220,
              width: double.infinity,
              padding: const EdgeInsets.all(10),
              child: Image.network(
                imageUrl,
                fit: BoxFit.contain,
                errorBuilder:
                    (context, error, stackTrace) => const Icon(
                      Icons.fitness_center,
                      size: 100,
                      color: Colors.orange,
                    ),
              ),
            ),
          ),

          // 2. Warrior Form Tips & Info (White Panel)
          Expanded(
            child: Container(
              margin: const EdgeInsets.symmetric(horizontal: 15),
              decoration: const BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.only(
                  topLeft: Radius.circular(20),
                  topRight: Radius.circular(20),
                ),
              ),
              padding: const EdgeInsets.all(25),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    "WARRIOR FORM ANALYSIS",
                    style: TextStyle(
                      color: Colors.orange,
                      fontWeight: FontWeight.bold,
                      letterSpacing: 1.2,
                    ),
                  ),
                  const Divider(color: Colors.grey),
                  const SizedBox(height: 10),

                  _buildTipItem("Maintain a steady breath throughout the set."),
                  _buildTipItem(
                    "Focus on the squeeze in your ${workoutData['category']}.",
                  ),
                  _buildTipItem("Keep your core tight and back straight."),

                  const Spacer(),

                  // Stats row
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceAround,
                    children: [
                      _buildStatBox("SETS", "${workoutData['sets']}"),
                      _buildStatBox("REPS", "${workoutData['reps']}"),
                      _buildStatBox("TARGET", "${workoutData['category']}"),
                    ],
                  ),
                  const SizedBox(height: 20),
                ],
              ),
            ),
          ),

          // 3. UPDATED: Completion Action (Orange Button)
          Container(
            color: Colors.white,
            padding: const EdgeInsets.fromLTRB(15, 0, 15, 20),
            width: double.infinity,
            child: ElevatedButton(
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.orange[800],
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(vertical: 18),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                ),
                elevation: 5,
              ),
              onPressed: () async {
                // --- NEW LOGIC START ---
                final url = Uri.parse(
                  'http://10.0.2.2/gokus_gym/update_status.php',
                );

                try {
                  final response = await http.post(
                    url,
                    body: {
                      "id": workoutData['id'].toString(), // Sends database ID
                      "status": "completed", // Marks it done
                    },
                  );

                  if (response.statusCode == 200) {
                    Navigator.pop(context); // Go back to the list

                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        backgroundColor: Colors.orange[900],
                        content: Text(
                          "${workoutData['exercise_name']} SAVED TO MISSION CONTROL!",
                          style: const TextStyle(fontWeight: FontWeight.bold),
                        ),
                      ),
                    );
                  }
                } catch (e) {
                  debugPrint("Error updating status: $e");
                }
                // --- NEW LOGIC END ---
              },
              child: const Text(
                "COMPLETE THIS TRAINING",
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildTipItem(String tip) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        children: [
          const Icon(Icons.check_circle, color: Colors.orange, size: 20),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              tip,
              style: const TextStyle(
                color: Colors.black,
                fontSize: 15,
                fontWeight: FontWeight.w500,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatBox(String label, String value) {
    return Column(
      children: [
        Text(label, style: const TextStyle(color: Colors.grey, fontSize: 11)),
        const SizedBox(height: 4),
        Text(
          value.toUpperCase(),
          style: const TextStyle(
            color: Colors.black,
            fontSize: 18,
            fontWeight: FontWeight.bold,
          ),
        ),
      ],
    );
  }
}
