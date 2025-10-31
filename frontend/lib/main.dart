import 'package:flutter/material.dart';
import 'app/app.dart';
import 'app/di/injector.dart';
import 'package:flutter_dotenv/flutter_dotenv.dart';

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  final envName = const String.fromEnvironment('ENV', defaultValue: 'dev');
  final file = envName.isEmpty ? '.env' : '.env.$envName';
  try {
    await dotenv.load(fileName: file);
  } catch (_) {
    // Fallback: try base .env silently; it's okay if missing
    try { await dotenv.load(fileName: '.env'); } catch (_) {}
  }
  await setupDI();
  runApp(const StocklyApp());
}
