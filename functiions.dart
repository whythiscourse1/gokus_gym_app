import 'package:flutter/material.dart';

class Routine {
  String title;
  List<String> muscles;
  List<String> exercises;

  Routine({
    required this.title,
    required this.muscles,
    this.exercises = const [],
  });
}

List<Routine> userRoutines = [
  Routine(
    title: "Shoulders and Abs Strength",
    muscles: ["Abs", "Shoulder", "Triceps"],
  ),
];
