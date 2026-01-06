@extends('layouts.app', ['title' => $item->title . ' | Mitigasi+'])

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-8">

        <div class="bg-white border rounded-xl shadow overflow-hidden">
            @if($item->photo_path)
                <img src="{{ asset('storage/' . $item->photo_path) }}" class="w-full h-72 object-cover" alt="foto berita">
            @endif

            <div class="p-6">
                <h1 class="text-2xl font-extrabold text-gray-900">{{ $item->title }}</h1>

                <div class="mt-2 text-sm text-gray-500 flex flex-wrap gap-4">
                    <span>Lokasi: <span class="font-semibold text-gray-700">{{ $item->location }}</span></span>
                    <span>Oleh: <span
                            class="font-semibold text-gray-700">{{ $item->author->name ?? 'Unknown' }}</span></span>
                    <span>{{ $item->created_at->format('d M Y H:i') }}</span>
                </div>

                <div class="mt-6 text-gray-700 whitespace-pre-line">
                    {{ $item->content }}
                </div>

                <a href="{{ route('user.news') }}" class="inline-block mt-6 text-blue-600 hover:underline">
                    ← Kembali ke Berita
                </a>
            </div>
        </div>

    </div>
@endsection