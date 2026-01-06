import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:connectivity_plus/connectivity_plus.dart';
import 'api_service.dart';

class OfflineService {
  static const String _sosQueueKey = 'sos_queue';
  
  // Check internet connection
  static Future<bool> hasInternetConnection() async {
    final connectivityResult = await Connectivity().checkConnectivity();
    return !connectivityResult.contains(ConnectivityResult.none);
  }
  
  // Save SOS to local queue
  static Future<void> saveSosToQueue({
    required double lat,
    required double lng,
    String? address,
  }) async {
    final prefs = await SharedPreferences.getInstance();
    final queueJson = prefs.getString(_sosQueueKey);
    
    List<Map<String, dynamic>> queue = [];
    if (queueJson != null) {
      queue = List<Map<String, dynamic>>.from(
        jsonDecode(queueJson) as List,
      );
    }
    
    final sosData = {
      'lat': lat,
      'lng': lng,
      'address': address,
      'timestamp': DateTime.now().toIso8601String(),
      'synced': false,
    };
    
    queue.add(sosData);
    await prefs.setString(_sosQueueKey, jsonEncode(queue));
  }
  
  // Get all pending SOS from queue
  static Future<List<Map<String, dynamic>>> getSosQueue() async {
    final prefs = await SharedPreferences.getInstance();
    final queueJson = prefs.getString(_sosQueueKey);
    
    if (queueJson == null) {
      return [];
    }
    
    return List<Map<String, dynamic>>.from(
      jsonDecode(queueJson) as List,
    );
  }
  
  // Mark SOS as synced
  static Future<void> markSosAsSynced(int index) async {
    final prefs = await SharedPreferences.getInstance();
    final queueJson = prefs.getString(_sosQueueKey);
    
    if (queueJson == null) return;
    
    List<Map<String, dynamic>> queue = List<Map<String, dynamic>>.from(
      jsonDecode(queueJson) as List,
    );
    
    if (index >= 0 && index < queue.length) {
      queue[index]['synced'] = true;
      await prefs.setString(_sosQueueKey, jsonEncode(queue));
    }
  }
  
  // Remove synced items from queue
  static Future<void> removeSyncedItems() async {
    final prefs = await SharedPreferences.getInstance();
    final queueJson = prefs.getString(_sosQueueKey);
    
    if (queueJson == null) return;
    
    List<Map<String, dynamic>> queue = List<Map<String, dynamic>>.from(
      jsonDecode(queueJson) as List,
    );
    
    queue.removeWhere((item) => item['synced'] == true);
    await prefs.setString(_sosQueueKey, jsonEncode(queue));
  }
  
  // Sync SOS queue to server
  static Future<void> syncSosQueue() async {
    final hasConnection = await hasInternetConnection();
    if (!hasConnection) {
      return; // No internet, skip sync
    }
    
    final queue = await getSosQueue();
    final unsyncedQueue = queue.where((item) => item['synced'] == false).toList();
    
    if (unsyncedQueue.isEmpty) {
      return; // No pending items
    }
    
    // Try to sync each item
    for (int i = 0; i < unsyncedQueue.length; i++) {
      final item = unsyncedQueue[i];
      final originalIndex = queue.indexOf(item);
      
      try {
        await ApiService.post(
          '/sos',
          {
            'lat': item['lat'],
            'lng': item['lng'],
            'address': item['address'],
          },
        );
        
        // Mark as synced
        await markSosAsSynced(originalIndex);
      } catch (e) {
        // Failed to sync, keep in queue for next attempt
        // Silently fail, will retry on next sync
      }
    }
    
    // Clean up synced items
    await removeSyncedItems();
  }
  
  // Send SOS (with offline handling)
  static Future<Map<String, dynamic>> sendSos({
    required double lat,
    required double lng,
    String? address,
  }) async {
    final hasConnection = await hasInternetConnection();
    
    if (hasConnection) {
      // Try to send directly
      try {
        await ApiService.post(
          '/sos',
          {
            'lat': lat,
            'lng': lng,
            'address': address,
          },
        );
        
        return {
          'success': true,
          'message': 'SOS berhasil dikirim',
          'offline': false,
        };
      } catch (e) {
        // If API fails, save to queue
        await saveSosToQueue(lat: lat, lng: lng, address: address);
        return {
          'success': false,
          'message': 'Gagal mengirim SOS. Data disimpan untuk dikirim nanti.',
          'offline': false,
        };
      }
    } else {
      // No internet, save to queue
      await saveSosToQueue(lat: lat, lng: lng, address: address);
      return {
        'success': true,
        'message': 'SOS disimpan. Akan dikirim saat koneksi tersedia.',
        'offline': true,
      };
    }
  }
}

