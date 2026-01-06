# API Documentation - MitigasiPlus Mobile App

## Base URL
```
http://192.168.2.1:8000/api
```
**PENTING:** Ganti dengan IP komputer Anda untuk device fisik, atau `http://10.0.2.2:8000/api` untuk Android Emulator.

---

## Authentication

### 1. Register
**Endpoint:** `POST /api/register`  
**Auth:** Tidak diperlukan

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@gmail.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Registrasi berhasil",
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@gmail.com",
    "profile_completed": false
  }
}
```

**Response Error (422):**
```json
{
  "success": false,
  "message": "Domain email tidak diizinkan. Hanya @gmail.com atau @mitigasi.plus yang diizinkan."
}
```

---

### 2. Login
**Endpoint:** `POST /api/login`  
**Auth:** Tidak diperlukan

**Request Body:**
```json
{
  "email": "john@gmail.com",
  "password": "password123"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Login berhasil",
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@gmail.com",
    "full_name": "John Doe",
    "phone": "081234567890",
    "address": "Jl. Contoh",
    "location": "Kota Palu",
    "profile_completed": true
  }
}
```

**Response Error (401):**
```json
{
  "success": false,
  "message": "Email atau password salah."
}
```

---

### 3. Logout
**Endpoint:** `POST /api/logout`  
**Auth:** Required (Bearer Token)

**Headers:**
```
Authorization: Bearer {token}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Logout berhasil"
}
```

---

## Profile

### 4. Get Profile
**Endpoint:** `GET /api/profile`  
**Auth:** Required (Bearer Token)

**Response Success (200):**
```json
{
  "success": true,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@gmail.com",
    "full_name": "John Doe",
    "phone": "081234567890",
    "address": "Jl. Contoh",
    "location": "Kota Palu",
    "profile_completed": true
  }
}
```

---

### 5. Profile Setup
**Endpoint:** `POST /api/profile/setup`  
**Auth:** Required (Bearer Token)

**Request Body:**
```json
{
  "full_name": "John Doe",
  "phone": "081234567890",
  "address": "Jl. Contoh No. 123",
  "location": "Kota Palu"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Profil berhasil disimpan",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@gmail.com",
    "full_name": "John Doe",
    "phone": "081234567890",
    "address": "Jl. Contoh No. 123",
    "location": "Kota Palu",
    "profile_completed": true
  }
}
```

---

### 6. Update Profile
**Endpoint:** `POST /api/profile/edit`  
**Auth:** Required (Bearer Token)

**Request Body:**
```json
{
  "full_name": "Jane Doe",
  "address": "Jl. Baru No. 456",
  "location": "Kota Palu"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Profil berhasil diperbarui",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@gmail.com",
    "full_name": "Jane Doe",
    "phone": "081234567890",
    "address": "Jl. Baru No. 456",
    "location": "Kota Palu",
    "profile_completed": true
  }
}
```

---

## News (Berita)

### 7. Get List Berita
**Endpoint:** `GET /api/berita`  
**Auth:** Required (Bearer Token)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Banjir di Jl. X",
      "content": "Deskripsi lengkap...",
      "location": "Kota Palu",
      "photo_path": "http://192.168.2.1:8000/storage/news/xxx.jpg",
      "author": {
        "id": 1,
        "name": "Admin"
      },
      "created_at": "2025-01-03T10:00:00.000000Z"
    }
  ]
}
```

---

### 8. Get Detail Berita
**Endpoint:** `GET /api/berita/{id}`  
**Auth:** Required (Bearer Token)

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Banjir di Jl. X",
    "content": "Deskripsi lengkap...",
    "location": "Kota Palu",
    "photo_path": "http://192.168.2.1:8000/storage/news/xxx.jpg",
    "author": {
      "id": 1,
      "name": "Admin"
    },
    "created_at": "2025-01-03T10:00:00.000000Z"
  }
}
```

---

### 9. Create Berita (Lapor Kondisi)
**Endpoint:** `POST /api/berita`  
**Auth:** Required (Bearer Token)  
**Content-Type:** `multipart/form-data`

**Request Body (Form Data):**
```
title: "Banjir di Jl. X"
content: "Deskripsi lengkap..."
location: "Kota Palu"
photo: [File] (optional, max 2MB, jpg/jpeg/png)
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Berita berhasil ditambahkan dan menunggu persetujuan admin.",
  "data": {
    "id": 1,
    "title": "Banjir di Jl. X",
    "status": "pending"
  }
}
```

---

## Mitigasi (Materi Edukasi)

### 10. Get List Mitigasi
**Endpoint:** `GET /api/mitigasi`  
**Auth:** Required (Bearer Token)

**Response Success (200):**
```json
{
  "success": true,
  "articles": [
    {
      "id": 1,
      "type": "article",
      "title": "Cara Menghadapi Gempa",
      "category": "Gempa Bumi",
      "content": "Konten artikel...",
      "thumbnail_url": "https://...",
      "created_at": "2025-01-03T10:00:00.000000Z"
    }
  ],
  "videos": [
    {
      "id": 2,
      "type": "video",
      "title": "Video Mitigasi Tsunami",
      "category": "Tsunami",
      "video_url": "https://youtube.com/embed/xxx",
      "description": "Deskripsi video...",
      "thumbnail_url": "https://img.youtube.com/vi/xxx/hqdefault.jpg",
      "created_at": "2025-01-03T10:00:00.000000Z"
    }
  ]
}
```

---

### 11. Get Detail Mitigasi
**Endpoint:** `GET /api/mitigasi/{id}`  
**Auth:** Required (Bearer Token)

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "type": "article",
    "title": "Cara Menghadapi Gempa",
    "category": "Gempa Bumi",
    "content": "Konten artikel lengkap...",
    "thumbnail_url": "https://...",
    "created_at": "2025-01-03T10:00:00.000000Z"
  }
}
```

---

## Safe Locations (Lokasi Aman)

### 12. Get Safe Locations
**Endpoint:** `GET /api/safe-locations`  
**Auth:** Required (Bearer Token)

**Response Success (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Posko Evakuasi A",
      "address": "Jl. Contoh",
      "type": "indoor",
      "lat": -0.8956,
      "lng": 119.8597,
      "note": "Lokasi aman untuk evakuasi"
    }
  ]
}
```

---

## SOS Emergency

### 13. Send SOS
**Endpoint:** `POST /api/sos`  
**Auth:** Required (Bearer Token)

**Request Body:**
```json
{
  "lat": -0.8956,
  "lng": 119.8597,
  "address": "Jl. Contoh, Kota Palu" (optional)
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "SOS berhasil dikirim. Tunggu admin memproses.",
  "data": {
    "id": 1,
    "lat": -0.8956,
    "lng": 119.8597,
    "address": "Jl. Contoh, Kota Palu",
    "status": "baru",
    "created_at": "2025-01-03T10:00:00.000000Z"
  }
}
```

---

## Error Response Format

Semua error mengikuti format:
```json
{
  "success": false,
  "message": "Pesan error yang jelas"
}
```

**HTTP Status Codes:**
- `200` - Success
- `201` - Created
- `401` - Unauthorized (token invalid/missing)
- `403` - Forbidden
- `422` - Validation Error
- `500` - Server Error

---

## Testing dengan cURL

### Test Register:
```bash
curl -X POST http://192.168.2.1:8000/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@gmail.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Test Login:
```bash
curl -X POST http://192.168.2.1:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "test@gmail.com",
    "password": "password123"
  }'
```

### Test Get Profile (dengan token):
```bash
curl -X GET http://192.168.2.1:8000/api/profile \
  -H "Accept: application/json" \
  -H "Authorization: Bearer {TOKEN_DARI_LOGIN}"
```

---

## Catatan Penting

1. **Token Authentication:** Semua endpoint kecuali `/api/register` dan `/api/login` memerlukan header:
   ```
   Authorization: Bearer {token}
   ```

2. **CORS:** Sudah dikonfigurasi untuk menerima request dari mobile app.

3. **Base URL:** Pastikan base URL di Flutter sesuai dengan IP komputer Anda.

4. **Photo Upload:** Gunakan `multipart/form-data` untuk upload foto, bukan JSON.

