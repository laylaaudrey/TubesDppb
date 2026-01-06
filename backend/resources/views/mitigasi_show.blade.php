@extends('layouts.app', ['title' => $item->title . ' | Mitigasi+'])

@section('content')
    <div class="max-w-4xl mx-auto py-10 px-4">

        <div class="bg-white border rounded-xl shadow p-6">
            <h1 class="text-3xl font-extrabold text-gray-900">{{ $item->title }}</h1>
            <div class="text-sm text-gray-500 mt-2">
                {{ $item->category ?? '-' }} • {{ $item->created_at->format('d M Y H:i') }}
            </div>

            @if($item->type === 'article')
                <div class="mt-6 text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $item->content }}
                </div>
            @else
                <div class="mt-6">
                    <div class="aspect-video w-full overflow-hidden rounded-lg border">
                        <iframe class="w-full h-full" src="{{ $item->video_url }}" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>

                    @if($item->description)
                        <p class="mt-4 text-gray-700 whitespace-pre-line">{{ $item->description }}</p>
                    @endif
                </div>
            @endif

            <div class="mt-8">
                <a href="{{ route('mitigasi.index') }}" class="text-blue-600 font-semibold hover:underline">
                    ← Kembali ke Mitigasi
                </a>
            </div>
        </div>

    </div>
@endsection