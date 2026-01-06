@extends('layouts.app', ['title' => 'Tambah Mitigasi | Mitigasi+'])

@section('content')
    <div class="max-w-4xl mx-auto py-10 px-4">
        <div class="bg-white border rounded-xl shadow p-6">
            <h2 class="text-2xl font-extrabold mb-6">Tambah Mitigasi</h2>

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.mitigasi.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Tipe</label>
                    <select name="type" id="typeSelect" class="w-full border rounded-md px-4 py-2" required>
                        <option value="article">Artikel (Teks)</option>
                        <option value="video">Video</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Judul</label>
                    <input name="title" class="w-full border rounded-md px-4 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Kategori</label>
                    <input name="category" class="w-full border rounded-md px-4 py-2"
                        placeholder="Contoh: Gempa, Banjir...">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">Thumbnail URL (optional)</label>
                    <input name="thumbnail_url" class="w-full border rounded-md px-4 py-2" placeholder="https://...">
                </div>

                <!-- ARTICLE -->
                <div id="articleBox" class="mb-4">
                    <label class="block font-semibold mb-2">Konten Artikel</label>
                    <textarea name="content" rows="8" class="w-full border rounded-md px-4 py-2"></textarea>
                </div>

                <!-- VIDEO -->
                <div id="videoBox" class="hidden">
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Video URL (Embed)</label>
                        <input name="video_url" class="w-full border rounded-md px-4 py-2"
                            placeholder="https://www.youtube.com/embed/xxxx">
                        <p class="text-xs text-gray-500 mt-2">Gunakan format embed: https://www.youtube.com/embed/VIDEO_ID
                        </p>
                    </div>
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Deskripsi (optional)</label>
                        <textarea name="description" rows="5" class="w-full border rounded-md px-4 py-2"></textarea>
                    </div>
                </div>

                <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg">
                    Simpan
                </button>
                <a href="{{ route('mitigasi.index') }}" class="ml-3 text-gray-600 hover:underline">Batal</a>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('typeSelect');
            const articleBox = document.getElementById('articleBox');
            const videoBox = document.getElementById('videoBox');

            function toggle() {
                if (typeSelect.value === 'video') {
                    articleBox.classList.add('hidden');
                    videoBox.classList.remove('hidden');
                } else {
                    videoBox.classList.add('hidden');
                    articleBox.classList.remove('hidden');
                }
            }
            typeSelect.addEventListener('change', toggle);
            toggle();
        });
    </script>
@endsection