import 'package:flutter/material.dart';

// --- DATA MODELS ---
class Exercise {
  final String name;
  final String muscle;
  final String form;
  final String description;
  final String? gifPath;

  Exercise({
    required this.name,
    required this.muscle,
    required this.form,
    required this.description,
    this.gifPath,
  });
}

class Routine {
  final String title;
  final List<String> muscles;
  final List<Exercise> exercises;

  Routine({
    required this.title,
    required this.muscles,
    this.exercises = const [],
  });
}

// --- GLOBAL DATA ---
ValueNotifier<List<Routine>> userRoutines = ValueNotifier([
  Routine(
    title: "Shoulders and Abs Strength",
    muscles: ["Abs", "Shoulder", "Triceps", "Biceps"],
  ),
  Routine(
    title: "Legs and Glutes Power",
    muscles: ["Quads", "Glutes", "Hamstring", "Calves"],
  ),
]);

ValueNotifier<String> trainingLevel = ValueNotifier<String>("Beginner");

ValueNotifier<Map<String, String>> warriorProfile = ValueNotifier({
  'username': 'Goku',
  'gender': 'Male',
  'objective': 'Build Muscle',
});

List<Exercise> exerciseLibrary = [
  Exercise(
    name: "Barbell Bench Press",
    muscle: "Chest",
    form: "Lie flat on a bench. Grip the bar slightly wider than shoulder-width. Lower the bar to mid-chest, then press up until arms are extended.",
    description: "The classic compound movement for building overall chest mass and upper body strength.",
    gifPath: "assets/Barbell-Bench-Press.gif",
  ),
  Exercise(
    name: "Floor Press",
    muscle: "Chest",
    form: "Lie on the floor with knees bent. Lower the weight until your triceps touch the ground lightly, then press back up.",
    description: "Great for building lockout strength and saving your shoulders from over-extension.",
  ),
  Exercise(
    name: "Incline Dumbbell Press",
    muscle: "Chest",
    form: "Set bench to 30-45 degrees. Press dumbbells upward from chest height, keeping elbows at a 45-degree angle to your body.",
    description: "Focuses on the upper pectoral fibers for a full, thick chest appearance.",
  ),
  Exercise(
    name: "T-Bar Row",
    muscle: "Back",
    form: "Hinge at the hips with a flat back. Pull the handle toward your abdomen, squeezing your shoulder blades together.",
    description: "Excellent for building back thickness and mid-back detail.",
  ),
  Exercise(
    name: "Arnold Press",
    muscle: "Shoulder",
    form: "Start with dumbbells in front of shoulders, palms facing you. Rotate palms outward as you press up.",
    description: "Targets all three heads of the deltoids for complete shoulder development.",
  ),
  Exercise(
    name: "Hammer Curls",
    muscle: "Bicep",
    form: "Hold dumbbells with a neutral (thumbs up) grip. Curl the weight while keeping your palms facing each other.",
    description: "Targets the brachialis and brachioradialis for thicker-looking arms.",
  ),
  Exercise(
    name: "Ab Wheel Rollout",
    muscle: "Abs",
    form: "Kneel on the floor. Roll the wheel forward while keeping your core tight and back flat, then pull back.",
    description: "A high-intensity core exercise that builds extreme stability.",
  ),
];

void main() => runApp(const GokusGymApp());

class GokusGymApp extends StatelessWidget {
  const GokusGymApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        brightness: Brightness.light,
        scaffoldBackgroundColor: Colors.white,
        primaryColor: Colors.orange,
        useMaterial3: true,
        textTheme: const TextTheme(
          bodyLarge: TextStyle(color: Colors.black),
          bodyMedium: TextStyle(color: Colors.black),
          titleLarge: TextStyle(
            color: Colors.black,
            fontWeight: FontWeight.bold,
          ),
        ),
        appBarTheme: const AppBarTheme(
          backgroundColor: Colors.orange,
          foregroundColor: Colors.black,
          elevation: 0,
          titleTextStyle: TextStyle(
            color: Colors.black,
            fontSize: 20,
            fontWeight: FontWeight.bold,
          ),
        ),
      ),
      home: const MainNavigation(),
    );
  }
}

// --- NAVIGATION ---
class MainNavigation extends StatefulWidget {
  const MainNavigation({super.key});

  @override
  State<MainNavigation> createState() => _MainNavigationState();
}

class _MainNavigationState extends State<MainNavigation> {
  int _currentIndex = 1;

  final List<Widget> _pages = [
    const RoutinesPage(),
    const ExercisesPage(),
    const WorkoutPage(),
    const WarriorAccountPanel(),
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _pages[_currentIndex],
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _currentIndex,
        selectedItemColor: Colors.orange.shade900,
        unselectedItemColor: Colors.grey,
        backgroundColor: Colors.white,
        type: BottomNavigationBarType.fixed,
        onTap: (index) => setState(() => _currentIndex = index),
        items: const [
          BottomNavigationBarItem(icon: Icon(Icons.list_alt), label: "Routines"),
          BottomNavigationBarItem(icon: Icon(Icons.fitness_center), label: "Exercises"),
          BottomNavigationBarItem(icon: Icon(Icons.flash_on), label: "Workout"),
          BottomNavigationBarItem(icon: Icon(Icons.person), label: "Warrior"),
        ],
      ),
    );
  }
}

// --- CREATE ROUTINE PAGE ---
class CreateRoutinePage extends StatefulWidget {
  const CreateRoutinePage({super.key});

  @override
  State<CreateRoutinePage> createState() => _CreateRoutinePageState();
}

class _CreateRoutinePageState extends State<CreateRoutinePage> {
  final TextEditingController _titleController = TextEditingController();
  final List<Exercise> _selectedExercises = [];
  String _searchQuery = "";

  void _saveRoutine() {
    if (_titleController.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text("Please enter a routine name")),
      );
      return;
    }
    if (_selectedExercises.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text("Select at least one exercise")),
      );
      return;
    }

    final newRoutine = Routine(
      title: _titleController.text.trim(),
      muscles: _selectedExercises.map((e) => e.muscle).toSet().toList(),
      exercises: List.from(_selectedExercises),
    );

    userRoutines.value = [...userRoutines.value, newRoutine];
    Navigator.pop(context);
  }

  @override
  Widget build(BuildContext context) {
    final filtered = exerciseLibrary
        .where((ex) => ex.name.toLowerCase().contains(_searchQuery.toLowerCase()))
        .toList();

    return Scaffold(
      appBar: AppBar(
        title: const Text("Create Routine"),
        actions: [
          IconButton(
            onPressed: _saveRoutine,
            icon: const Icon(Icons.check, size: 28),
          ),
        ],
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16.0),
            child: TextField(
              controller: _titleController,
              decoration: const InputDecoration(
                hintText: "Routine Name (e.g. Chest Blast)",
                border: OutlineInputBorder(),
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: TextField(
              onChanged: (v) => setState(() => _searchQuery = v),
              decoration: const InputDecoration(
                hintText: "Search exercises...",
                prefixIcon: Icon(Icons.search),
              ),
            ),
          ),
          const Divider(),
          Expanded(
            child: ListView.builder(
              itemCount: filtered.length,
              itemBuilder: (context, i) {
                final ex = filtered[i];
                final isSelected = _selectedExercises.contains(ex);
                return CheckboxListTile(
                  title: Text(ex.name, style: const TextStyle(fontWeight: FontWeight.bold)),
                  subtitle: Text(ex.muscle),
                  value: isSelected,
                  activeColor: Colors.orange,
                  onChanged: (bool? value) {
                    setState(() {
                      if (value == true) {
                        _selectedExercises.add(ex);
                      } else {
                        _selectedExercises.remove(ex);
                      }
                    });
                  },
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}

// --- EXERCISES PAGE ---
class ExercisesPage extends StatefulWidget {
  const ExercisesPage({super.key});

  @override
  State<ExercisesPage> createState() => _ExercisesPageState();
}

class _ExercisesPageState extends State<ExercisesPage> {
  String selectedCategory = "All";
  String searchQuery = "";
  String? expandedExerciseName;

  @override
  Widget build(BuildContext context) {
    List<Exercise> filteredExercises = exerciseLibrary.where((ex) {
      final matchesCategory = selectedCategory == "All" || ex.muscle == selectedCategory;
      final matchesSearch = ex.name.toLowerCase().contains(searchQuery.toLowerCase());
      return matchesCategory && matchesSearch;
    }).toList();

    return Scaffold(
      appBar: AppBar(title: const Text("Exercises")),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16.0),
            child: TextField(
              onChanged: (value) => setState(() => searchQuery = value),
              style: const TextStyle(color: Colors.black),
              decoration: InputDecoration(
                hintText: "Search exercises...",
                prefixIcon: const Icon(Icons.search, color: Colors.orange),
                filled: true,
                fillColor: Colors.orange.shade50,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                  borderSide: BorderSide.none,
                ),
              ),
            ),
          ),
          _buildCategoryTabs(),
          const SizedBox(height: 16),
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.symmetric(horizontal: 16),
              itemCount: filteredExercises.length,
              itemBuilder: (context, index) {
                final ex = filteredExercises[index];
                final isExpanded = expandedExerciseName == ex.name;
                return Column(
                  children: [
                    _exerciseTile(ex, isExpanded),
                    if (isExpanded) _buildDescriptionBox(ex),
                    const SizedBox(height: 12),
                  ],
                );
              },
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCategoryTabs() {
    List<String> categories = ["All", "Chest", "Back", "Shoulder", "Bicep", "Abs"];
    return SizedBox(
      height: 40,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 16),
        itemCount: categories.length,
        itemBuilder: (context, index) {
          bool isSelected = selectedCategory == categories[index];
          return GestureDetector(
            onTap: () => setState(() => selectedCategory = categories[index]),
            child: Container(
              margin: const EdgeInsets.only(right: 8),
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
              decoration: BoxDecoration(
                color: isSelected ? Colors.orange : Colors.orange.shade50,
                borderRadius: BorderRadius.circular(20),
              ),
              child: Text(
                categories[index],
                style: TextStyle(
                  color: isSelected ? Colors.white : Colors.black,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _exerciseTile(Exercise ex, bool isExpanded) {
    return GestureDetector(
      onTap: () => setState(() => expandedExerciseName = isExpanded ? null : ex.name),
      child: Container(
        decoration: BoxDecoration(
          color: Colors.white,
          border: Border.all(color: Colors.orange.shade200),
          borderRadius: isExpanded ? const BorderRadius.vertical(top: Radius.circular(12)) : BorderRadius.circular(12),
        ),
        child: ListTile(
          leading: const Icon(Icons.fitness_center, color: Colors.orange),
          title: Text(ex.name, style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.black)),
          subtitle: Text(ex.muscle, style: TextStyle(color: Colors.orange.shade800, fontSize: 12)),
          trailing: Icon(isExpanded ? Icons.remove_circle_outline : Icons.add_circle_outline, color: Colors.orange),
        ),
      ),
    );
  }

  Widget _buildDescriptionBox(Exercise ex) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.orange.shade50,
        borderRadius: const BorderRadius.vertical(bottom: Radius.circular(12)),
        border: Border.all(color: Colors.orange.shade200),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text("PROPER FORM", style: TextStyle(color: Colors.orange, fontSize: 10, fontWeight: FontWeight.bold)),
                const SizedBox(height: 6),
                Text(ex.form, style: const TextStyle(fontSize: 14, color: Colors.black)),
                const SizedBox(height: 16),
                const Text("DESCRIPTION", style: TextStyle(color: Colors.orange, fontSize: 10, fontWeight: FontWeight.bold)),
                const SizedBox(height: 6),
                Text(ex.description, style: const TextStyle(fontSize: 14, color: Colors.black87)),
              ],
            ),
          ),
          if (ex.gifPath != null) ...[
            const SizedBox(width: 12),
            ClipRRect(
              borderRadius: BorderRadius.circular(8),
              child: Image.asset(
                ex.gifPath!,
                width: 100,
                height: 100,
                fit: BoxFit.cover,
                errorBuilder: (context, error, stackTrace) => Container(
                  width: 100,
                  height: 100,
                  color: Colors.orange.shade100,
                  child: const Icon(Icons.videocam_off, color: Colors.orange),
                ),
              ),
            ),
          ],
        ],
      ),
    );
  }
}

// --- ACTIVE WORKOUT TRACKER ---
class ActiveWorkoutPage extends StatefulWidget {
  final String routineTitle;
  const ActiveWorkoutPage({super.key, required this.routineTitle});

  @override
  State<ActiveWorkoutPage> createState() => _ActiveWorkoutPageState();
}

class _ActiveWorkoutPageState extends State<ActiveWorkoutPage> {
  List<Map<String, TextEditingController>> setControllers = [];
  final TextEditingController _focusController = TextEditingController(text: "Routine Exercise");

  String mainImagePath = "assets/exercises/main_position.jpg";
  final List<String> alternateImages = [
    "assets/exercises/variation_1.jpg",
    "assets/exercises/variation_2.jpg",
    "assets/exercises/variation_3.jpg",
    "assets/exercises/variation_4.jpg",
  ];

  @override
  void initState() {
    super.initState();
    _addSet();
  }

  void _addSet() {
    setState(() {
      setControllers.add({
        "reps": TextEditingController(text: ""),
        "kg": TextEditingController(text: ""),
      });
    });
  }

  @override
  void dispose() {
    for (var controllerMap in setControllers) {
      controllerMap["reps"]?.dispose();
      controllerMap["kg"]?.dispose();
    }
    _focusController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(widget.routineTitle),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text("FINISH", style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold)),
          ),
        ],
      ),
      body: Column(
        children: [
          Expanded(
            child: ListView(
              padding: const EdgeInsets.all(16),
              children: [
                TextField(
                  controller: _focusController,
                  style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: Colors.orange),
                  decoration: const InputDecoration(
                    border: InputBorder.none,
                    hintText: "Focus Exercise Name",
                  ),
                ),
                const Text("⏱ 60 rest", style: TextStyle(color: Colors.grey)),
                const SizedBox(height: 16),
                ClipRRect(
                  borderRadius: BorderRadius.circular(16),
                  child: Image.asset(
                    mainImagePath,
                    height: 280,
                    width: double.infinity,
                    fit: BoxFit.cover,
                    errorBuilder: (context, error, stackTrace) => Container(
                      height: 280,
                      color: Colors.orange.shade100,
                      child: const Center(
                        child: Icon(Icons.fitness_center, size: 80, color: Colors.orange),
                      ),
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  "${_focusController.text} - Primary Position",
                  style: const TextStyle(
                    fontSize: 15,
                    fontWeight: FontWeight.w600,
                    color: Colors.black87,
                  ),
                ),
                const SizedBox(height: 24),
                const Text(
                  "Alternate Positions / Variations",
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 12),
                SizedBox(
                  height: 140,
                  child: ListView.builder(
                    scrollDirection: Axis.horizontal,
                    physics: const BouncingScrollPhysics(),
                    itemCount: alternateImages.length,
                    itemBuilder: (context, index) {
                      final isSelected = mainImagePath == alternateImages[index];
                      return Padding(
                        padding: const EdgeInsets.only(right: 12),
                        child: GestureDetector(
                          onTap: () {
                            setState(() {
                              mainImagePath = alternateImages[index];
                            });
                          },
                          child: Column(
                            children: [
                              Container(
                                decoration: BoxDecoration(
                                  border: Border.all(
                                    color: isSelected ? Colors.orange : Colors.transparent,
                                    width: 3,
                                  ),
                                  borderRadius: BorderRadius.circular(12),
                                ),
                                child: ClipRRect(
                                  borderRadius: BorderRadius.circular(9),
                                  child: Image.asset(
                                    alternateImages[index],
                                    width: 110,
                                    height: 110,
                                    fit: BoxFit.cover,
                                  ),
                                ),
                              ),
                              const SizedBox(height: 6),
                              Text(
                                "Pos ${index + 1}",
                                style: TextStyle(
                                  fontSize: 12,
                                  color: isSelected ? Colors.orange : Colors.black54,
                                ),
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
                ),
                const SizedBox(height: 32),
                const Divider(),
                ...setControllers.asMap().entries.map((entry) {
                  return _buildSetRow(entry.key + 1, entry.value);
                }),
              ],
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(16.0),
            child: ElevatedButton(
              onPressed: _addSet,
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.orange,
                minimumSize: const Size(double.infinity, 50),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(25)),
              ),
              child: const Text("Add Set", style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSetRow(int num, Map<String, TextEditingController> controllers) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        children: [
          Text("Set $num", style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.black)),
          const Spacer(),
          SizedBox(
            width: 80,
            child: TextField(
              controller: controllers["reps"],
              keyboardType: TextInputType.number,
              textAlign: TextAlign.center,
              decoration: const InputDecoration(
                hintText: "0",
                suffixText: " Reps",
                isDense: true,
              ),
            ),
          ),
          const SizedBox(width: 20),
          SizedBox(
            width: 80,
            child: TextField(
              controller: controllers["kg"],
              keyboardType: TextInputType.number,
              textAlign: TextAlign.center,
              decoration: const InputDecoration(
                hintText: "0",
                suffixText: " Kg",
                isDense: true,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

// --- WORKOUT PAGE ---
class WorkoutPage extends StatelessWidget {
  const WorkoutPage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text("Workout")),
      body: ValueListenableBuilder<String>(
        valueListenable: trainingLevel,
        builder: (context, level, child) {
          return ListView(
            padding: const EdgeInsets.all(16),
            children: [
              Text(
                "$level Workouts",
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.black),
              ),
              const SizedBox(height: 16),

              ..._getWorkoutsForLevel(level).map(
                (workout) => Padding(
                  padding: const EdgeInsets.only(bottom: 16),
                  child: _buildWorkoutCard(
                    context: context,
                    title: workout["title"]!,
                    description: workout["description"]!,
                    imagePath: workout["imagePath"]!,
                    onTap: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (context) => ActiveWorkoutPage(routineTitle: workout["title"]!),
                        ),
                      );
                    },
                  ),
                ),
              ),
            ],
          );
        },
      ),
    );
  }

  List<Map<String, String>> _getWorkoutsForLevel(String level) {
    switch (level) {
      case "Beginner":
        return [
          {
            "title": "Beginner Full-Body Workout",
            "description": "Perfect for starters • 3× per week • Focus on form & strength",
            "imagePath": "assets/workouts/fullbody_beginner.jpg",
          },
          {
            "title": "Beginner Push-Pull Basics",
            "description": "Simple split • 4× per week • Learn the big movements",
            "imagePath": "assets/workouts/pushpull_beginner.jpg",
          },
          {
            "title": "Bodyweight Starter",
            "description": "No equipment needed • Build foundation • 3–4× per week",
            "imagePath": "assets/workouts/bodyweight_beginner.jpg",
          },
        ];
      case "Intermediate":
        return [
          {
            "title": "Push-Pull-Legs Intermediate",
            "description": "Classic split • 5–6 days/week • Progressive overload focus",
            "imagePath": "assets/workouts/ppl_intermediate.jpg",
          },
          {
            "title": "Upper / Lower Split",
            "description": "Balanced volume • Great for hypertrophy • 4× per week",
            "imagePath": "assets/workouts/upper_lower.jpg",
          },
          {
            "title": "5/3/1 Beginner-Intermediate",
            "description": "Strength focused • Slow but steady progress",
            "imagePath": "assets/workouts/531.jpg",
          },
        ];
      case "Expert":
        return [
          {
            "title": "Advanced PPL + Accessories",
            "description": "High volume • 6 days/week • Specialization blocks",
            "imagePath": "assets/workouts/advanced_ppl.jpg",
          },
          {
            "title": "PHUL (Power + Hypertrophy)",
            "description": "Power days + hypertrophy days • Advanced lifters",
            "imagePath": "assets/workouts/phul.jpg",
          },
          {
            "title": "Bro Split – Extreme Edition",
            "description": "Body-part specialization • High intensity techniques",
            "imagePath": "assets/workouts/bro_split.jpg",
          },
        ];
      default:
        return [];
    }
  }

  Widget _buildWorkoutCard({
    required BuildContext context,
    required String title,
    required String description,
    required String imagePath,
    required VoidCallback onTap,
  }) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(16),
      child: Container(
        decoration: BoxDecoration(
          color: Colors.orange.shade50,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: Colors.orange.shade300),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            ClipRRect(
              borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
              child: Image.asset(
                imagePath,
                height: 160,
                width: double.infinity,
                fit: BoxFit.cover,
                errorBuilder: (context, error, stackTrace) => Container(
                  height: 160,
                  color: Colors.orange.shade100,
                  child: const Center(
                    child: Icon(Icons.fitness_center, size: 60, color: Colors.orange),
                  ),
                ),
              ),
            ),
            Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    title,
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: Colors.orange,
                    ),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    description,
                    style: const TextStyle(color: Colors.black87),
                  ),
                  const SizedBox(height: 12),
                  const Align(
                    alignment: Alignment.centerRight,
                    child: Text(
                      "Start →",
                      style: TextStyle(color: Colors.orange, fontWeight: FontWeight.bold),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// --- ROUTINES PAGE ---
class RoutinesPage extends StatelessWidget {
  const RoutinesPage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text("Goku's Gym")),
      body: ValueListenableBuilder<List<Routine>>(
        valueListenable: userRoutines,
        builder: (context, routines, child) {
          return ListView(
            padding: const EdgeInsets.all(16),
            children: [
              GestureDetector(
                onTap: () {
                  Navigator.push(context, MaterialPageRoute(builder: (context) => const CreateRoutinePage()));
                },
                child: Container(
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  margin: const EdgeInsets.only(bottom: 20),
                  decoration: BoxDecoration(
                    color: Colors.orange.shade100,
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: Colors.orange, width: 2),
                  ),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: const [
                      Icon(Icons.add_circle, color: Colors.orange),
                      SizedBox(width: 8),
                      Text(
                        "Add New Routine",
                        style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold, fontSize: 16),
                      ),
                    ],
                  ),
                ),
              ),
              ...routines.map((r) => RoutineCard(title: r.title, muscles: r.muscles)),
            ],
          );
        },
      ),
    );
  }
}

// --- WARRIOR ACCOUNT PANEL ---
class WarriorAccountPanel extends StatefulWidget {
  const WarriorAccountPanel({super.key});

  @override
  State<WarriorAccountPanel> createState() => _WarriorAccountPanelState();
}

class _WarriorAccountPanelState extends State<WarriorAccountPanel> {
  late TextEditingController _usernameController;

  @override
  void initState() {
    super.initState();
    _usernameController = TextEditingController(text: warriorProfile.value['username']);
  }

  @override
  void dispose() {
    _usernameController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text("Warrior")),
      body: ValueListenableBuilder<Map<String, String>>(
        valueListenable: warriorProfile,
        builder: (context, profile, _) {
          final currentUsername = profile['username']?.trim().isNotEmpty == true
              ? profile['username']!
              : 'Goku';

          return SingleChildScrollView(
            padding: const EdgeInsets.all(16),
            child: Column(
              children: [
                const SizedBox(height: 32),

                // Large top icon + big username
                Column(
                  children: [
                    const Icon(
                      Icons.person_rounded,
                      size: 100,
                      color: Colors.orange,
                    ),
                    const SizedBox(height: 12),
                    Text(
                      currentUsername,
                      style: const TextStyle(
                        fontSize: 32,
                        fontWeight: FontWeight.bold,
                        color: Colors.black87,
                      ),
                    ),
                  ],
                ),

                const SizedBox(height: 40),

                // Horizontal-style compact cards in 2×2 grid
                GridView.count(
                  crossAxisCount: 2,
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  mainAxisSpacing: 16,
                  crossAxisSpacing: 16,
                  childAspectRatio: 1.8, // wider cards for horizontal feel
                  children: [
                    // Username (horizontal layout)
                    _buildHorizontalCard(
                      icon: Icons.person_outline,
                      label: "Username",
                      child: TextField(
                        controller: _usernameController,
                        textAlign: TextAlign.left,
                        style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                        decoration: const InputDecoration(
                          border: InputBorder.none,
                          contentPadding: EdgeInsets.zero,
                          isDense: true,
                        ),
                        onChanged: (value) {
                          final trimmed = value.trim();
                          warriorProfile.value = {
                            ...profile,
                            'username': trimmed.isEmpty ? 'Goku' : trimmed,
                          };
                        },
                      ),
                    ),

                    // Gender
                    _buildHorizontalCard(
                      icon: Icons.wc,
                      label: "Gender",
                      child: DropdownButton<String>(
                        value: profile['gender'] ?? 'Male',
                        isExpanded: true,
                        isDense: true,
                        underline: const SizedBox(),
                        iconSize: 20,
                        alignment: Alignment.centerLeft,
                        items: const [
                          DropdownMenuItem(value: 'Male', child: Text('Male')),
                          DropdownMenuItem(value: 'Female', child: Text('Female')),
                          DropdownMenuItem(value: 'Other', child: Text('Other')),
                        ],
                        onChanged: (val) {
                          if (val != null) {
                            warriorProfile.value = {...profile, 'gender': val};
                          }
                        },
                      ),
                    ),

                    // Training Objective
                    _buildHorizontalCard(
                      icon: Icons.fitness_center,
                      label: "Training Objective",
                      child: DropdownButton<String>(
                        value: profile['objective'] ?? 'Build Muscle',
                        isExpanded: true,
                        isDense: true,
                        underline: const SizedBox(),
                        iconSize: 20,
                        alignment: Alignment.centerLeft,
                        items: const [
                          DropdownMenuItem(value: 'Build Muscle', child: Text('Build Muscle')),
                          DropdownMenuItem(value: 'Lose Fat', child: Text('Lose Fat')),
                          DropdownMenuItem(value: 'Strength', child: Text('Strength')),
                          DropdownMenuItem(value: 'Endurance', child: Text('Endurance')),
                        ],
                        onChanged: (val) {
                          if (val != null) {
                            warriorProfile.value = {...profile, 'objective': val};
                          }
                        },
                      ),
                    ),

                    // Intensity Level
                    _buildHorizontalCard(
                      icon: Icons.whatshot,
                      label: "Intensity Level",
                      child: DropdownButton<String>(
                        value: trainingLevel.value,
                        isExpanded: true,
                        isDense: true,
                        underline: const SizedBox(),
                        iconSize: 20,
                        alignment: Alignment.centerLeft,
                        items: const [
                          DropdownMenuItem(value: 'Beginner', child: Text('Beginner')),
                          DropdownMenuItem(value: 'Intermediate', child: Text('Intermediate')),
                          DropdownMenuItem(value: 'Expert', child: Text('Expert')),
                        ],
                        onChanged: (val) {
                          if (val != null) {
                            trainingLevel.value = val;
                          }
                        },
                      ),
                    ),
                  ],
                ),

                const SizedBox(height: 40),
              ],
            ),
          );
        },
      ),
    );
  }

  Widget _buildHorizontalCard({
    required IconData icon,
    required String label,
    required Widget child,
  }) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      decoration: BoxDecoration(
        color: Colors.orange.shade50,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: Colors.orange.shade200, width: 1),
      ),
      child: Row(
        children: [
          Icon(
            icon,
            size: 32,
            color: Colors.orange,
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  label,
                  style: TextStyle(
                    fontSize: 13,
                    color: Colors.grey.shade700,
                  ),
                ),
                const SizedBox(height: 4),
                SizedBox(
                  height: 32,
                  child: child,
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

// --- SHARED COMPONENTS ---
class RoutineCard extends StatelessWidget {
  final String title;
  final List<String> muscles;
  const RoutineCard({super.key, required this.title, required this.muscles});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: Colors.grey.shade300),
      ),
      child: Row( 
        children: [
          const Icon(Icons.play_circle_fill, color: Colors.orange, size: 30),
          const SizedBox(width: 12),
          Expanded(child: Text(title, style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.black))),
          TextButton(
            onPressed: () => Navigator.push(
              context,
              MaterialPageRoute(builder: (context) => ActiveWorkoutPage(routineTitle: title)),
            ),
            child: const Text("Start", style: TextStyle(color: Colors.orange, fontWeight: FontWeight.bold)),
          ),
        ],
      ),
    );
  }
}