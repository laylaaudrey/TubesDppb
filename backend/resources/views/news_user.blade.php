@extends('layouts.app', ['title' => 'Berita | Mitigasi+'])

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">

        @if(session('ok'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                {{ session('ok') }}
            </div>
        @endif

        <!-- FORM LAPOR KONDISI -->
        <div class="bg-white rounded-xl shadow border p-6">
            <h2 class="text-2xl font-extrabold mb-1">Lapor Kondisi</h2>
            <p class="text-sm text-gray-600 mb-5">Isi judul, deskripsi kondisi, lokasi kejadian, dan (opsional) upload foto.
            </p>

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('user.news.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Judul Berita</label>
                    <input name="title" value="{{ old('title') }}" class="w-full border rounded-md px-4 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Deskripsi Kondisi</label>
                    <textarea name="content" rows="5" class="w-full border rounded-md px-4 py-2"
                        required>{{ old('content') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Lokasi Kejadian</label>
                    <input name="location" value="{{ old('location') }}" class="w-full border rounded-md px-4 py-2"
                        placeholder="Contoh: Palu Barat" required>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold text-gray-700 mb-2">Upload Foto (Opsional)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full border rounded-md px-4 py-2 bg-white">
                    <p class="text-xs text-gray-500 mt-2">jpg/png max 2MB</p>
                </div>

                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                    Kirim
                </button>
            </form>
        </div>

        <!-- LIST BERITA APPROVED (klik untuk detail) -->
        <div class="bg-white rounded-xl shadow border p-6 mt-8">
            <h2 class="text-2xl font-extrabold mb-5">Berita Terpublikasi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @forelse($news as $item)
                    <a href="{{ route('news.show', $item->id) }}"
                        class="block border rounded-xl overflow-hidden hover:shadow-md transition">
                        @if($item->photo_path)
                            <img src="{{ asset('storage/' . $item->photo_path) }}" class="w-full h-44 object-cover" alt="foto berita">
                        @else
                            <div class="w-full h-44 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                                Tidak ada foto
                            </div>
                        @endif

                        <div class="p-5">
                            <h3 class="text-lg font-extrabold text-gray-900">{{ $item->title }}</h3>
                            <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $item->content }}</p>

                            <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                                <span>Lokasi: {{ $item->location }}</span>
                                <span>{{ $item->created_at->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="text-gray-500">Belum ada berita yang disetujui.</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection