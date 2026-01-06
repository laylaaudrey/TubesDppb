import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {

  static const String baseUrl = 'http://192.168.1.7:8000'; // COBA IP INI (untuk hotspot)
  
  static String? _token;
  
  // Initialize token from SharedPreferences
  static Future<void> init() async {
    final prefs = await SharedPreferences.getInstance();
    _token = prefs.getString('auth_token');
  }
  
  // Set token and save to SharedPreferences
  static Future<void> setToken(String? token) async {
    _token = token;
    final prefs = await SharedPreferences.getInstance();
    if (token != null) {
      await prefs.setString('auth_token', token);
    } else {
      await prefs.remove('auth_token');
    }
  }
  
  // Get current token
  static String? getToken() => _token;
  
  // Clear token (logout)
  static Future<void> clearToken() async {
    _token = null;
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
  }
  
  // Build headers with authorization
  static Map<String, String> _buildHeaders({bool includeAuth = true}) {
    final headers = <String, String>{
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    
    if (includeAuth && _token != null) {
      headers['Authorization'] = 'Bearer $_token';
    }
    
    return headers;
  }
  
  // Handle API response
  static dynamic _handleResponse(http.Response response) {
    final statusCode = response.statusCode;
    final body = response.body;
    
    try {
      final jsonData = jsonDecode(body);
      
      if (statusCode >= 200 && statusCode < 300) {
        return jsonData;
      } else {
        // Handle error response - check for validation errors
        String errorMessage = 'Terjadi kesalahan pada server';
        
        if (jsonData['message'] != null) {
          errorMessage = jsonData['message'].toString();
        } else if (jsonData['error'] != null) {
          errorMessage = jsonData['error'].toString();
        } else if (jsonData['errors'] != null) {
          // Laravel validation errors format
          final errors = jsonData['errors'] as Map<String, dynamic>;
          final firstError = errors.values.first;
          if (firstError is List && firstError.isNotEmpty) {
            errorMessage = firstError.first.toString();
          } else {
            errorMessage = firstError.toString();
          }
        }
        
        throw ApiException(errorMessage, statusCode);
      }
    } catch (e) {
      if (e is ApiException) {
        rethrow;
      }
      // If response body is not JSON, return raw body or status message
      if (body.isNotEmpty) {
        throw ApiException('Server error: $body', statusCode);
      }
      throw ApiException('Gagal memproses respons server (Status: $statusCode)', statusCode);
    }
  }
  
  // POST request
  static Future<dynamic> post(
    String endpoint,
    Map<String, dynamic> data, {
    bool includeAuth = true,
  }) async {
    // Auto-add /api prefix if not already present
    final apiEndpoint = endpoint.startsWith('/api/') ? endpoint : '/api$endpoint';
    final url = Uri.parse('$baseUrl$apiEndpoint');
    
    try {
      final response = await http.post(
        url,
        headers: _buildHeaders(includeAuth: includeAuth),
        body: jsonEncode(data),
      ).timeout(
        const Duration(seconds: 10),
        onTimeout: () {
          throw ApiException('Request timeout. Periksa koneksi internet Anda dan pastikan server berjalan di $baseUrl', 0);
        },
      );
      
      return _handleResponse(response);
    } on ApiException {
      rethrow;
    } on http.ClientException catch (e) {
      throw ApiException('Gagal terhubung ke server: ${e.message}. Pastikan server berjalan di $baseUrl dan HP terhubung ke WiFi yang sama.', 0);
    } on SocketException {
      throw ApiException('Tidak dapat terhubung ke server. Periksa:\n1. Server berjalan di $baseUrl\n2. HP dan komputer di WiFi yang sama\n3. Firewall tidak memblokir port 8000', 0);
    } catch (e) {
      throw ApiException('Gagal terhubung ke server: ${e.toString()}', 0);
    }
  }
  
  // GET request
  static Future<dynamic> get(
    String endpoint, {
    bool includeAuth = true,
  }) async {
    try {
      // Ensure token is loaded if auth is required
      if (includeAuth) {
        if (_token == null) {
          await init();
        }
        // Double check after init
        if (_token == null || _token!.isEmpty) {
          throw ApiException('Unauthenticated. Silakan login kembali.', 401);
        }
      }
      
      // Auto-add /api prefix if not already present
      final apiEndpoint = endpoint.startsWith('/api/') ? endpoint : '/api$endpoint';
      final url = Uri.parse('$baseUrl$apiEndpoint');
      
      final response = await http.get(
        url,
        headers: _buildHeaders(includeAuth: includeAuth),
      );
      
      return _handleResponse(response);
    } catch (e) {
      if (e is ApiException) {
        rethrow;
      }
      throw ApiException('Gagal terhubung ke server: ${e.toString()}', 0);
    }
  }
  
  // POST multipart/form-data (untuk upload file)
  static Future<dynamic> postMultipart(
    String endpoint,
    Map<String, dynamic> data,
    String fileField,
    List<int> fileBytes,
    String fileName, {
    bool includeAuth = true,
  }) async {
    try {
      // Auto-add /api prefix if not already present
      final apiEndpoint = endpoint.startsWith('/api/') ? endpoint : '/api$endpoint';
      final url = Uri.parse('$baseUrl$apiEndpoint');
      final request = http.MultipartRequest('POST', url);
      
      // Add headers
      final headers = _buildHeaders(includeAuth: includeAuth);
      headers.remove('Content-Type'); // Remove untuk multipart
      request.headers.addAll(headers);
      
      // Add fields
      data.forEach((key, value) {
        if (value != null) {
          request.fields[key] = value.toString();
        }
      });
      
      // Add file
      request.files.add(
        http.MultipartFile.fromBytes(
          fileField,
          fileBytes,
          filename: fileName,
        ),
      );
      
      final streamedResponse = await request.send();
      final response = await http.Response.fromStream(streamedResponse);
      
      return _handleResponse(response);
    } catch (e) {
      if (e is ApiException) {
        rethrow;
      }
      throw ApiException('Gagal terhubung ke server: ${e.toString()}', 0);
    }
  }
}

// Custom Exception untuk API errors
class ApiException implements Exception {
  final String message;
  final int statusCode;
  
  ApiException(this.message, this.statusCode);
  
  @override
  String toString() => message;
}

