@extends('layouts.app', ['title' => 'Edit Berita | Mitigasi+'])

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-10">

        <div class="bg-white border rounded-xl shadow p-6">
            <h2 class="text-2xl font-extrabold mb-5">Edit Berita</h2>

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.news.update', $item->id) }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Judul</label>
                    <input name="title" value="{{ old('title', $item->title) }}" class="w-full border rounded-md px-4 py-2"
                        required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="content" rows="6" class="w-full border rounded-md px-4 py-2"
                        required>{{ old('content', $item->content) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Lokasi</label>
                    <input name="location" value="{{ old('location', $item->location) }}"
                        class="w-full border rounded-md px-4 py-2" required>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold text-gray-700 mb-2">Ganti Foto (Opsional)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full border rounded-md px-4 py-2 bg-white">

                    @if($item->photo_path)
                        <img src="{{ asset('storage/' . $item->photo_path) }}"
                            class="mt-3 w-full max-h-64 object-cover rounded-lg" alt="foto lama">
                    @endif
                </div>

                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.news') }}" class="block text-center mt-4 text-blue-600 hover:underline">
                    Kembali
                </a>
            </form>
        </div>

    </div>
@endsection