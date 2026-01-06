import 'package:flutter/foundation.dart';
import '../models/user_model.dart';
import '../services/api_service.dart';

// Import ApiException
import '../services/api_service.dart' show ApiException;

class AuthProvider with ChangeNotifier {
  UserModel? _user;
  bool _isLoading = false;
  String? _errorMessage;
  
  UserModel? get user => _user;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  bool get isAuthenticated => _user != null;
  bool get isProfileCompleted => _user?.profileCompleted ?? false;
  
  // Initialize: Load token and user data
  Future<void> initialize() async {
    await ApiService.init();
    final token = ApiService.getToken();
    if (token != null) {
      // Try to get user profile
      try {
        await getProfile();
      } catch (e) {
        // Token invalid, clear it
        await logout();
      }
    }
  }
  
  // Register
  Future<bool> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
    String? phone,
    required String address,
  }) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    
    try {
      final response = await ApiService.post(
        '/register',
        {
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
          if (phone != null && phone.isNotEmpty) 'phone': phone,
          'address': address,
        },
        includeAuth: false,
      );
      
      // Backend API return format: {success: true, token: "...", user: {...}}
      if (response['success'] == true && response['token'] != null) {
        await ApiService.setToken(response['token']);
      }
      
      // Set user data
      if (response['user'] != null) {
        _user = UserModel.fromJson(response['user']);
      }
      
      _isLoading = false;
      notifyListeners();
      return response['success'] == true;
    } catch (e) {
      _isLoading = false;
      if (e is ApiException) {
        _errorMessage = e.message;
      } else {
        _errorMessage = e.toString().replaceAll('ApiException: ', '');
      }
      notifyListeners();
      return false;
    }
  }
  
  // Login
  Future<bool> login({
    required String email,
    required String password,
  }) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    
    try {
      final response = await ApiService.post(
        '/login',
        {
          'email': email,
          'password': password,
        },
        includeAuth: false,
      );
      
      // Backend API return format: {success: true, token: "...", user: {...}}
      if (response['success'] == true && response['token'] != null) {
        await ApiService.setToken(response['token']);
      }
      
      // Set user data
      if (response['user'] != null) {
        _user = UserModel.fromJson(response['user']);
      }
      
      _isLoading = false;
      notifyListeners();
      return response['success'] == true;
    } catch (e) {
      _isLoading = false;
      if (e is ApiException) {
        _errorMessage = e.message;
      } else {
        _errorMessage = e.toString().replaceAll('ApiException: ', '');
      }
      notifyListeners();
      return false;
    }
  }
  
  // Profile Setup
  Future<bool> setupProfile({
    required String fullName,
    required String phone,
    required String address,
    required String location,
  }) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    
    try {
      final response = await ApiService.post(
        '/profile/setup',
        {
          'full_name': fullName,
          'phone': phone,
          'address': address,
          'location': location,
        },
      );
      
      // Refresh user data
      await getProfile();
      
      _isLoading = false;
      notifyListeners();
      return response['success'] == true;
    } catch (e) {
      _isLoading = false;
      _errorMessage = e.toString().replaceAll('ApiException: ', '');
      notifyListeners();
      return false;
    }
  }
  
  // Get Profile
  Future<void> getProfile() async {
    try {
      final response = await ApiService.get('/profile');
      if (response['success'] == true && response['user'] != null) {
        _user = UserModel.fromJson(response['user']);
      }
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString().replaceAll('ApiException: ', '');
      notifyListeners();
      // Don't rethrow, just set error message
    }
  }
  
  // Logout
  Future<void> logout() async {
    _user = null;
    _errorMessage = null;
    await ApiService.clearToken();
    notifyListeners();
  }
  
  // Update Password
  Future<bool> updatePassword({
    required String currentPassword,
    required String newPassword,
    required String newPasswordConfirmation,
  }) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    
    try {
      final response = await ApiService.post(
        '/profile/password',
        {
          'current_password': currentPassword,
          'password': newPassword,
          'password_confirmation': newPasswordConfirmation,
        },
      );
      
      _isLoading = false;
      notifyListeners();
      return response['success'] == true;
    } catch (e) {
      _isLoading = false;
      if (e is ApiException) {
        _errorMessage = e.message;
      } else {
        _errorMessage = e.toString().replaceAll('ApiException: ', '');
      }
      notifyListeners();
      return false;
    }
  }
  
  // Clear error
  void clearError() {
    _errorMessage = null;
    notifyListeners();
  }
}

