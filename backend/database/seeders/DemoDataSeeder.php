<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\News;
use App\Models\Mitigation;
use App\Models\SafeLocation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create demo user (Admin)
        $demoUser = User::firstOrCreate(
            ['email' => 'demo@mitigasi.plus'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('password'),
                'profile_completed' => true,
                'full_name' => 'Admin Demo',
                'phone' => '081234567890',
                'address' => 'Kota Palu, Sulawesi Tengah',
            ]
        );

        // Get or create demo user (Regular User)
        $regularUser = User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('password'),
                'profile_completed' => true,
                'full_name' => 'User Demo',
                'phone' => '081234567891',
                'address' => 'Kota Palu, Sulawesi Tengah',
            ]
        );

        // Create demo account for testing login
        $testUser = User::firstOrCreate(
            ['email' => 'demo@gmail.com'],
            [
                'name' => 'demo',
                'password' => Hash::make('demo12345'),
                'profile_completed' => true,
                'full_name' => 'Akun Demo',
                'phone' => '081234567892',
                'address' => 'Kota Palu, Sulawesi Tengah',
            ]
        );

        // Delete existing demo data
        News::where('user_id', $regularUser->id)->delete();
        Mitigation::where('user_id', $demoUser->id)->delete();
        SafeLocation::where('created_by', $demoUser->id)->delete();

        // Seed News (Lapor Kondisi) - Approved
        $newsData = [
            [
                'user_id' => $regularUser->id,
                'title' => 'Banjir di Jalan Sudirman',
                'content' => 'Terjadi banjir setinggi 50 cm di Jalan Sudirman akibat hujan deras. Warga diimbau untuk menghindari area tersebut dan menggunakan jalur alternatif.',
                'location' => 'Jalan Sudirman, Kelurahan Lere, Kecamatan Palu Barat',
                'status' => 'approved',
                'photo_path' => null,
            ],
            [
                'user_id' => $regularUser->id,
                'title' => 'Longsor di Perbukitan Tondo',
                'content' => 'Terjadi longsor kecil di area perbukitan Tondo. Tidak ada korban jiwa, namun beberapa rumah terancam. Tim evakuasi sudah dikerahkan.',
                'location' => 'Perbukitan Tondo, Kecamatan Palu Utara',
                'status' => 'approved',
                'photo_path' => null,
            ],
            [
                'user_id' => $regularUser->id,
                'title' => 'Angin Kencang di Pantai Talise',
                'content' => 'Angin kencang dengan kecepatan hingga 60 km/jam terjadi di area Pantai Talise. Warga diimbau untuk tidak beraktivitas di pantai hingga kondisi membaik.',
                'location' => 'Pantai Talise, Kecamatan Palu Timur',
                'status' => 'approved',
                'photo_path' => null,
            ],
            [
                'user_id' => $regularUser->id,
                'title' => 'Gempa Susulan di Kota Palu',
                'content' => 'Terjadi gempa susulan dengan magnitudo 4.2 di Kota Palu. Tidak ada kerusakan yang signifikan, namun warga diimbau tetap waspada.',
                'location' => 'Kota Palu, Sulawesi Tengah',
                'status' => 'approved',
                'photo_path' => null,
            ],
            [
                'user_id' => $regularUser->id,
                'title' => 'Kebakaran Hutan di Sekitar Palu',
                'content' => 'Kebakaran hutan terjadi di area sekitar Kota Palu. Tim pemadam kebakaran sedang berupaya memadamkan api. Warga diimbau untuk menutup jendela dan pintu.',
                'location' => 'Kawasan Hutan sekitar Kota Palu',
                'status' => 'approved',
                'photo_path' => null,
            ],
        ];

        foreach ($newsData as $news) {
            News::create($news);
        }

        // Seed Mitigation (Artikel)
        $articleData = [
            [
                'user_id' => $demoUser->id,
                'type' => 'article',
                'title' => 'Cara Menghadapi Gempa Bumi',
                'category' => 'Gempa Bumi',
                'content' => 'Gempa bumi adalah bencana alam yang tidak dapat diprediksi. Berikut langkah-langkah yang harus dilakukan saat terjadi gempa:

1. Jangan Panik
   - Tetap tenang dan jangan berlari keluar rumah
   - Cari tempat yang aman di dalam rumah

2. Berlindung di Bawah Meja
   - Berlindung di bawah meja yang kuat
   - Jauhi jendela, kaca, dan benda yang mudah jatuh

3. Jika di Luar Ruangan
   - Jauhi bangunan, pohon, dan tiang listrik
   - Cari lapangan terbuka

4. Setelah Gempa
   - Periksa kondisi sekitar
   - Evakuasi jika diperlukan
   - Hubungi keluarga untuk memastikan keselamatan',
                'thumbnail_url' => null,
            ],
            [
                'user_id' => $demoUser->id,
                'type' => 'article',
                'title' => 'Persiapan Menghadapi Banjir',
                'category' => 'Banjir',
                'content' => 'Banjir dapat terjadi kapan saja, terutama saat musim hujan. Berikut persiapan yang harus dilakukan:

1. Persiapan Sebelum Banjir
   - Simpan dokumen penting di tempat yang aman
   - Siapkan tas darurat berisi makanan, air, dan obat-obatan
   - Tinggikan barang-barang berharga

2. Saat Banjir
   - Matikan listrik di rumah
   - Pindah ke tempat yang lebih tinggi
   - Jangan berjalan di air banjir

3. Setelah Banjir
   - Periksa kerusakan rumah
   - Bersihkan rumah dengan disinfektan
   - Waspada penyakit pasca banjir',
                'thumbnail_url' => null,
            ],
            [
                'user_id' => $demoUser->id,
                'type' => 'article',
                'title' => 'Tindakan Saat Terjadi Longsor',
                'category' => 'Longsor',
                'content' => 'Longsor dapat terjadi secara tiba-tiba. Berikut tindakan yang harus dilakukan:

1. Tanda-Tanda Longsor
   - Retakan di tanah
   - Air yang keluar dari tanah
   - Pohon yang miring

2. Saat Terjadi Longsor
   - Segera evakuasi ke tempat aman
   - Jauhi lereng yang rawan longsor
   - Jangan kembali ke area longsor

3. Pencegahan
   - Jangan menebang pohon di lereng
   - Buat terasering di lahan miring
   - Pasang sistem drainase yang baik',
                'thumbnail_url' => null,
            ],
        ];

        foreach ($articleData as $article) {
            Mitigation::create($article);
        }

        // Seed Mitigation (Video)
        $videoData = [
            [
                'user_id' => $demoUser->id,
                'type' => 'video',
                'title' => 'Simulasi Evakuasi Gempa Bumi',
                'category' => 'Gempa Bumi',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'description' => 'Video tutorial tentang cara melakukan simulasi evakuasi saat terjadi gempa bumi. Pelajari langkah-langkah yang benar untuk menyelamatkan diri.',
                'thumbnail_url' => 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
            ],
            [
                'user_id' => $demoUser->id,
                'type' => 'video',
                'title' => 'Cara Membuat Tas Siaga Bencana',
                'category' => 'Persiapan',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'description' => 'Pelajari cara membuat tas siaga bencana yang lengkap. Video ini menjelaskan barang-barang apa saja yang harus disiapkan untuk menghadapi bencana.',
                'thumbnail_url' => 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
            ],
            [
                'user_id' => $demoUser->id,
                'type' => 'video',
                'title' => 'Teknik Pertolongan Pertama',
                'category' => 'Pertolongan Pertama',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'description' => 'Video edukasi tentang teknik pertolongan pertama pada korban bencana. Pelajari cara memberikan bantuan medis dasar saat terjadi bencana.',
                'thumbnail_url' => 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
            ],
        ];

        foreach ($videoData as $video) {
            Mitigation::create($video);
        }

        // Seed Safe Locations
        $safeLocations = [
            [
                'name' => 'Gedung Balai Kota Palu',
                'address' => 'Jalan Sudirman No. 1, Kota Palu',
                'type' => 'indoor',
                'lat' => -0.8947,
                'lng' => 119.8597,
                'note' => 'Gedung pemerintahan yang aman untuk evakuasi. Memiliki ruang terbuka yang cukup luas.',
                'created_by' => $demoUser->id,
            ],
            [
                'name' => 'Lapangan Vatulemo',
                'address' => 'Jalan Vatulemo, Kecamatan Palu Timur',
                'type' => 'outdoor',
                'lat' => -0.8900,
                'lng' => 119.8700,
                'note' => 'Lapangan terbuka yang aman untuk titik kumpul evakuasi. Dapat menampung hingga 5000 orang.',
                'created_by' => $demoUser->id,
            ],
            [
                'name' => 'Masjid Raya Darussalam',
                'address' => 'Jalan Gadjah Mada, Kota Palu',
                'type' => 'indoor',
                'lat' => -0.9000,
                'lng' => 119.8500,
                'note' => 'Masjid dengan struktur bangunan yang kuat. Cocok untuk evakuasi saat bencana.',
                'created_by' => $demoUser->id,
            ],
            [
                'name' => 'Stadion Gawalise',
                'address' => 'Jalan Setia Budi, Kota Palu',
                'type' => 'outdoor',
                'lat' => -0.8800,
                'lng' => 119.8600,
                'note' => 'Stadion dengan area terbuka yang luas. Dapat digunakan sebagai titik kumpul evakuasi.',
                'created_by' => $demoUser->id,
            ],
            [
                'name' => 'Rumah Sakit Undata',
                'address' => 'Jalan Thamrin, Kota Palu',
                'type' => 'indoor',
                'lat' => -0.8950,
                'lng' => 119.8550,
                'note' => 'Rumah sakit dengan fasilitas lengkap. Dapat menampung korban bencana yang memerlukan perawatan medis.',
                'created_by' => $demoUser->id,
            ],
            [
                'name' => 'Pantai Talise',
                'address' => 'Pantai Talise, Kecamatan Palu Timur',
                'type' => 'outdoor',
                'lat' => -0.8850,
                'lng' => 119.8750,
                'note' => 'Area pantai yang aman untuk evakuasi. Jauhi area pantai jika terjadi tsunami warning.',
                'created_by' => $demoUser->id,
            ],
        ];

        foreach ($safeLocations as $location) {
            SafeLocation::create($location);
        }

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('- News (Lapor Kondisi): ' . count($newsData) . ' items');
        $this->command->info('- Mitigation Articles: ' . count($articleData) . ' items');
        $this->command->info('- Mitigation Videos: ' . count($videoData) . ' items');
        $this->command->info('- Safe Locations: ' . count($safeLocations) . ' items');
    }
}

