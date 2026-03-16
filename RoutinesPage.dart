import 'package:flutter/material.dart';
import 'functiions.dart'; // Import your functions file

class CreateRoutinePage extends StatefulWidget {
  const CreateRoutinePage({super.key});

  @override
  State<CreateRoutinePage> createState() => _CreateRoutinePageState();
}

class _CreateRoutinePageState extends State<CreateRoutinePage> {
  final TextEditingController _titleController = TextEditingController();

  void _saveRoutine() {
    if (_titleController.text.isNotEmpty) {
      setState(() {
        // Add the new routine to our global list
        userRoutines.add(
          Routine(
            title: _titleController.text,
            muscles: ["Custom"], // You can expand this later
          ),
        );
      });
      Navigator.pop(context); // Go back to the previous screen
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text("Create Routine")),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            TextField(
              controller: _titleController,
              decoration: const InputDecoration(
                labelText: "Routine Title",
                hintText: "e.g. Morning Push",
                filled: true,
                fillColor: Color(0xFF1A1A2E),
              ),
            ),
            const SizedBox(height: 20),
            ElevatedButton(
              onPressed: _saveRoutine,
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.blueAccent,
              ),
              child: const Text("Save Routine"),
            ),
          ],
        ),
      ),
    );
  }
}
