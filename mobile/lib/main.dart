import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'providers/auth_provider.dart';
import 'services/api_service.dart';
import 'screens/auth/login_page.dart';
import 'screens/main_navigation.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  
  // Initialize API Service (load token from SharedPreferences)
  await ApiService.init();
  
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return ChangeNotifierProvider(
      create: (context) {
        final authProvider = AuthProvider();
        // Initialize auth provider (check token and load user)
        authProvider.initialize();
        return authProvider;
      },
      child: Consumer<AuthProvider>(
        builder: (context, authProvider, _) {
          // Determine initial route based on auth status
          Widget initialRoute;
          
          if (authProvider.isAuthenticated) {
            // User is logged in - go to Main Navigation (with bottom nav)
            initialRoute = const MainNavigation();
          } else {
            // User is not logged in
            initialRoute = const LoginPage();
          }
          
    return MaterialApp(
            title: 'MitigasiPlus',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(
          seedColor: Colors.blue,
          brightness: Brightness.light,
        ),
        useMaterial3: true,
      ),
            home: initialRoute,
          );
        },
      ),
    );
  }
}
