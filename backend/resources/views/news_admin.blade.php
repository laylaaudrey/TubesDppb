@extends('layouts.app', ['title' => 'Kelola Berita | Mitigasi+'])

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">

        @if(session('ok'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                {{ session('ok') }}
            </div>
        @endif

        <!-- LAPORAN MASUK (PENDING) -->
        <div class="bg-white border rounded-xl shadow p-6">
            <h2 class="text-2xl font-extrabold mb-4">Laporan Masuk (Pending)</h2>

            <div class="space-y-4">
                @forelse($pending as $item)
                    <div class="border rounded-xl p-5">
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="md:w-56">
                                @if($item->photo_path)
                                    <img src="{{ asset('storage/' . $item->photo_path) }}" class="w-full h-36 object-cover rounded-lg"
                                        alt="foto">
                                @else
                                    <div
                                        class="w-full h-36 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">
                                        Tidak ada foto
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1">
                                <h3 class="text-lg font-extrabold">{{ $item->title }}</h3>
                                <p class="text-sm text-gray-600 mt-1 line-clamp-3">{{ $item->content }}</p>

                                <div class="mt-3 text-xs text-gray-500 flex flex-wrap gap-4">
                                    <span>Lokasi: {{ $item->location }}</span>
                                    <span>Oleh: {{ $item->author->name ?? 'Unknown' }}</span>
                                    <span>{{ $item->created_at->format('d M Y H:i') }}</span>
                                </div>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('admin.news.approve', $item->id) }}">
                                        @csrf
                                        <button
                                            class="px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-semibold">
                                            Publikasikan
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.news.reject', $item->id) }}">
                                        @csrf
                                        <button
                                            class="px-4 py-2 rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold">
                                            Tolak
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.news.edit', $item->id) }}"
                                        class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.news.delete', $item->id) }}"
                                        onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf
                                        <button
                                            class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Tidak ada laporan pending.</p>
                @endforelse
            </div>
        </div>

        <!-- BERITA TERPUBLISH -->
        <div class="bg-white border rounded-xl shadow p-6 mt-8">
            <h2 class="text-2xl font-extrabold mb-4">Berita Terpublikasi</h2>
            <div class="space-y-3">
                @forelse($approved as $item)
                    <div class="border rounded-lg p-4 flex items-center justify-between">
                        <div>
                            <p class="font-bold">{{ $item->title }}</p>
                            <p class="text-xs text-gray-500">Lokasi: {{ $item->location }} •
                                {{ $item->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.news.edit', $item->id) }}"
                                class="text-blue-600 text-sm font-semibold hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.news.delete', $item->id) }}"
                                onsubmit="return confirm('Hapus berita ini?')">
                                @csrf
                                <button class="text-red-600 text-sm font-semibold hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada berita terpublikasi.</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection