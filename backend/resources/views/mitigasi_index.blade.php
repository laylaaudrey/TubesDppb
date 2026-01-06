@extends('layouts.app', ['title' => 'Mitigasi | Mitigasi+'])

@section('content')
    <div class="max-w-6xl mx-auto py-10 px-4">

        @if(session('ok'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                {{ session('ok') }}
            </div>
        @endif

        @if($isAdmin)
            <div class="mb-6 flex justify-end">
                <a href="{{ route('admin.mitigasi.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md">
                    + Tambah Mitigasi
                </a>
            </div>
        @endif

        <!-- ARTIKEL -->
        <section class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-3xl font-bold text-gray-800">ARTIKEL</h2>
            </div>

            <div class="space-y-6">
                @forelse($articles as $a)
                    <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
                        <div class="p-6 flex flex-col md:flex-row gap-6">
                            <div class="w-full md:w-64">
                                <img src="{{ $a->thumbnail_url ?? 'https://images.unsplash.com/photo-1523843268911-45a882919fec?auto=format&fit=crop&w=900&q=60' }}"
                                    class="w-full h-40 object-cover rounded-md" alt="thumb">
                            </div>

                            <div class="flex-1">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <a href="{{ route('mitigasi.show', $a->id) }}"
                                            class="text-2xl font-extrabold text-gray-900 hover:underline">
                                            {{ $a->title }}
                                        </a>
                                        <p class="mt-2 text-gray-600 line-clamp-3">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($a->content), 160) }}
                                        </p>
                                    </div>

                                    <div class="text-gray-500 text-sm whitespace-nowrap">
                                        {{ $a->created_at->format('d M Y H:i') }}
                                    </div>
                                </div>

                                @if($isAdmin)
                                    <div class="mt-4 flex gap-3">
                                        <a href="{{ route('admin.mitigasi.edit', $a->id) }}"
                                            class="text-blue-600 font-semibold">Edit</a>
                                        <form action="{{ route('admin.mitigasi.delete', $a->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus artikel ini?')" class="inline">
                                            @csrf
                                            <button class="text-red-600 font-semibold">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada artikel mitigasi.</p>
                @endforelse
            </div>
        </section>

        <!-- VIDEO -->
        <section>
            <h2 class="text-3xl font-bold text-gray-800 mb-6">VIDEO</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($videos as $v)
                    <div class="bg-white shadow-md rounded-lg overflow-hidden border">
                        <a href="{{ route('mitigasi.show', $v->id) }}">
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                                <span class="text-gray-500 text-sm">Klik untuk menonton</span>
                            </div>
                        </a>

                        <div class="p-5">
                            <a href="{{ route('mitigasi.show', $v->id) }}"
                                class="text-xl font-semibold text-gray-900 hover:underline">
                                {{ $v->title }}
                            </a>
                            <p class="text-sm text-gray-500 mb-3">{{ $v->category ?? '-' }}</p>
                            <p class="text-gray-700 text-sm">{{ \Illuminate\Support\Str::limit($v->description, 110) }}</p>

                            @if($isAdmin)
                                <div class="mt-4 flex gap-3">
                                    <a href="{{ route('admin.mitigasi.edit', $v->id) }}"
                                        class="text-blue-600 font-semibold">Edit</a>
                                    <form action="{{ route('admin.mitigasi.delete', $v->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus video ini?')" class="inline">
                                        @csrf
                                        <button class="text-red-600 font-semibold">Hapus</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada video mitigasi.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection