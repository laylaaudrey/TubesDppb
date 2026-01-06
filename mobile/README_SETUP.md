# MitigasiPlus - Flutter Mobile App

## Instruksi Setup

### 1. Install Dependencies

Jalankan perintah berikut di terminal:

```bash
cd mobile
flutter pub get
```

### 2. Konfigurasi Base URL API

Edit file `lib/services/api_service.dart` dan ubah `baseUrl` sesuai dengan URL backend Laravel Anda:

```dart
static const String baseUrl = 'http://localhost:8000'; // GANTI dengan URL backend Anda
// Contoh untuk emulator Android: 'http://10.0.2.2:8000'
// Contoh untuk device fisik: 'http://192.168.1.100:8000'
```

**PENTING:** 
- Untuk Android Emulator, gunakan `http://10.0.2.2:8000` (localhost mapping)
- Untuk iOS Simulator, gunakan `http://localhost:8000`
- Untuk device fisik, gunakan IP address komputer Anda (misal: `http://192.168.1.100:8000`)

### 3. Konfigurasi Permissions

#### Android (`android/app/src/main/AndroidManifest.xml`)

Tambahkan permissions berikut:

```xml
<uses-permission android:name="android.permission.INTERNET"/>
<uses-permission android:name="android.permission.ACCESS_FINE_LOCATION"/>
<uses-permission android:name="android.permission.ACCESS_COARSE_LOCATION"/>
```

Tambahkan juga di dalam `<application>` tag untuk HTTP cleartext (jika backend tidak menggunakan HTTPS):

```xml
<application
    ...
    android:usesCleartextTraffic="true">
```

#### iOS (`ios/Runner/Info.plist`)

Tambahkan permissions berikut:

```xml
<key>NSLocationWhenInUseUsageDescription</key>
<string>Aplikasi memerlukan akses lokasi untuk mengirim SOS emergency</string>
<key>NSLocationAlwaysUsageDescription</key>
<string>Aplikasi memerlukan akses lokasi untuk mengirim SOS emergency</string>
```

Untuk HTTP cleartext (jika backend tidak menggunakan HTTPS), tambahkan:

```xml
<key>NSAppTransportSecurity</key>
<dict>
    <key>NSAllowsArbitraryLoads</key>
    <true/>
</dict>
```

### 4. Struktur Folder

```
lib/
├── main.dart
├── models/
│   └── user_model.dart
├── providers/
│   └── auth_provider.dart
├── screens/
│   ├── auth/
│   │   ├── login_page.dart
│   │   ├── register_page.dart
│   │   └── profile_setup_page.dart
│   ├── features/
│   │   └── sos_page.dart
│   └── dashboard_page.dart
└── services/
    ├── api_service.dart
    └── offline_service.dart
```

### 5. Fitur yang Sudah Diimplementasikan

✅ **Authentication**
- Register (tanpa field phone)
- Login dengan validasi email domain (@gmail.com atau @mitigasi.plus)
- Profile Setup (wajib setelah register/login pertama)
- Auto-redirect berdasarkan `profile_completed`

✅ **SOS Emergency**
- GPS location tracking
- Offline handling (simpan ke local storage)
- Auto-sync saat online kembali
- Permission handling untuk location

✅ **State Management**
- Provider pattern untuk auth state
- Token management dengan SharedPreferences

### 6. Dependencies yang Digunakan

- `http` / `dio`: HTTP client untuk API calls
- `provider`: State management
- `shared_preferences`: Local storage untuk token
- `sqflite`: Database lokal (untuk offline queue)
- `connectivity_plus`: Cek koneksi internet
- `geolocator`: GPS location services
- `permission_handler`: Handle permissions
- `intl`: Date formatting

### 7. Testing

1. **Test Register:**
   - Email harus @gmail.com atau @mitigasi.plus
   - Password minimal 8 karakter
   - Setelah register, harus redirect ke Profile Setup

2. **Test Login:**
   - Jika `profile_completed = false`, redirect ke Profile Setup
   - Jika `profile_completed = true`, redirect ke Dashboard

3. **Test SOS:**
   - Test dengan internet: SOS langsung terkirim
   - Test tanpa internet: SOS tersimpan, sync otomatis saat online

### 8. Troubleshooting

**Error: "Failed to connect to server"**
- Pastikan baseUrl sudah benar
- Pastikan backend Laravel sudah running
- Untuk Android emulator, gunakan `10.0.2.2` bukan `localhost`

**Error: "Location permission denied"**
- Pastikan permission sudah ditambahkan di AndroidManifest.xml / Info.plist
- Buka Settings app dan berikan permission manual

**Error: "Token invalid"**
- Clear app data dan login ulang
- Pastikan backend mengembalikan token yang valid

### 9. Next Steps (Fitur yang Belum Diimplementasikan)

- [ ] News/Reporting page
- [ ] Mitigasi/Materi Edukasi page
- [ ] Safe Locations dengan peta
- [ ] Profile Show/Edit page
- [ ] Change Password

---

**Catatan:** Pastikan backend Laravel sudah mengembalikan response sesuai dengan format yang diharapkan di `AuthProvider` dan `ApiService`.

