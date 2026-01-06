@extends('layouts.app', ['title' => 'Dashboard User | Mitigasi+'])

@section('content')
    <section class="bg-gradient-to-r from-blue-700 to-blue-500 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl font-extrabold">Selamat Datang di Mitigasi+</h1>
            <p class="mt-3 max-w-2xl mx-auto">
                Platform mitigasi bencana untuk Kota Palu yang membantu masyarakat dalam mempersiapkan diri menghadapi
                bencana.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold mb-4">Cuaca di Kota Palu</h2>

        @php
            $current = $weather['current'] ?? null;
            $daily = $weather['daily'] ?? null;
          @endphp

        @if(!$weather)
            <div class="bg-yellow-100 border border-yellow-300 text-yellow-800 px-4 py-3 rounded">
                Gagal mengambil data cuaca. Coba refresh.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-blue-100 rounded-xl p-6 shadow">
                    <p class="text-sm font-semibold text-gray-700">Cuaca Saat Ini</p>
                    <div class="text-5xl font-extrabold text-gray-900 mt-2">
                        {{ $current['temperature_2m'] ?? '-' }}°C
                    </div>
                    <div class="text-gray-700 mt-3 space-y-1">
                        <div>Kelembaban: {{ $current['relative_humidity_2m'] ?? '-' }}%</div>
                        <div>Tekanan: {{ $current['pressure_msl'] ?? '-' }} hPa</div>
                        <div>Angin: {{ $current['wind_speed_10m'] ?? '-' }} m/s</div>
                    </div>
                </div>

                <div class="bg-emerald-100 rounded-xl p-6 shadow">
                    <p class="text-sm font-semibold text-gray-700">Info Tambahan</p>
                    <div class="mt-4 space-y-2 text-gray-800">
                        <div class="flex justify-between">
                            <span>Matahari Terbit</span>
                            <b>{{ isset($daily['sunrise'][0]) ? substr($daily['sunrise'][0], 11, 5) : '-' }}</b>
                        </div>
                        <div class="flex justify-between">
                            <span>Matahari Terbenam</span>
                            <b>{{ isset($daily['sunset'][0]) ? substr($daily['sunset'][0], 11, 5) : '-' }}</b>
                        </div>
                        <div class="flex justify-between">
                            <span>Suhu Min/Max</span>
                            <b>
                                {{ $daily['temperature_2m_min'][0] ?? '-' }}° /
                                {{ $daily['temperature_2m_max'][0] ?? '-' }}°
                            </b>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>



    <div class="bg-blue-700 mb-16">
        <div class="max-w-7xl mx-auto px-4 py-8"> <!-- sebelumnya py-10 -->

            <h2 class="text-xl md:text-2xl font-bold text-white text-center mb-5">
                Informasi Bencanaan
            </h2>

            <div class="bg-blue-600 rounded-xl shadow-md p-4">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                    <a href="#" class="bg-blue-500 hover:bg-blue-400 transition rounded-xl p-4
                         flex flex-col items-center justify-center text-center shadow-sm h-28">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mb-2">
                            <i class="fa-regular fa-newspaper text-white text-lg"></i>
                        </div>
                        <span class="text-white text-xs font-semibold">BERITA BENCANA</span>
                    </a>

                    <a href="#" class="bg-blue-500 hover:bg-blue-400 transition rounded-xl p-4
                         flex flex-col items-center justify-center text-center shadow-sm h-28">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mb-2">
                            <i class="fa-regular fa-file-lines text-white text-lg"></i>
                        </div>
                        <span class="text-white text-xs font-semibold">MITIGASI EDUKASI</span>
                    </a>

                    <a href="#" class="bg-blue-500 hover:bg-blue-400 transition rounded-xl p-4
                         flex flex-col items-center justify-center text-center shadow-sm h-28">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mb-2">
                            <i class="fa-solid fa-phone text-white text-lg"></i>
                        </div>
                        <span class="text-white text-xs font-semibold">SOS/Darurat</span>
                    </a>

                    <a href="#" class="bg-blue-500 hover:bg-blue-400 transition rounded-xl p-4
                         flex flex-col items-center justify-center text-center shadow-sm h-28">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mb-2">
                            <i class="fa-solid fa-map text-white text-lg"></i>
                        </div>
                        <span class="text-white text-xs font-semibold">Lokasi Aman</span>
                    </a>

                </div>
            </div>
        </div>
    </div>

@endsection