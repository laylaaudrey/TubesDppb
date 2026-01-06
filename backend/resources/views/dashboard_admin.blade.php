@extends('layouts.app', ['title' => 'Dashboard Admin | Mitigasi+'])

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-extrabold mb-6">Dashboard Admin</h1>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-sm text-gray-500 font-semibold">Berita Pending</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-sm text-gray-500 font-semibold">Total Berita</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['berita'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-sm text-gray-500 font-semibold">Total Mitigasi</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['mitigasi'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-sm text-gray-500 font-semibold">Total SOS / Darurat</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['sos'] }}</p>
            </div>
        </div>

        <h2 class="text-xl font-bold mt-8 mb-3">Aksi Cepat</h2>
        <div class="flex flex-wrap gap-3">
            <a class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-semibold"
                href="{{ route('admin.news') }}">
                Kelola Berita
            </a>

            <a class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-semibold"
                href="{{ route('admin.mitigasi.create') }}">
                + Tambah Mitigasi
            </a>

            <a class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 font-semibold"
                href="{{ route('admin.locations') }}">
                Kelola Lokasi Aman
            </a>
        </div>

        <h2 class="text-xl font-bold mt-8 mb-3">Berita Terbaru</h2>
        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-left text-gray-600">
                        <th class="p-4">Judul</th>
                        <th class="p-4">Penulis</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestNews as $item)
                        <tr class="border-t">
                            <td class="p-4 font-semibold">{{ $item->title }}</td>
                            <td class="p-4">{{ $item->author->name ?? 'Unknown' }}</td>
                            <td class="p-4">{{ $item->created_at->format('d-m-Y H:i') }}</td>

                            <td class="p-4">
                                @php $st = $item->status ?? 'pending'; @endphp

                                @if($st === 'approved')
                                    <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full font-bold text-xs">
                                        approved
                                    </span>
                                @elseif($st === 'rejected')
                                    <span class="bg-red-200 text-red-800 px-3 py-1 rounded-full font-bold text-xs">
                                        rejected
                                    </span>
                                @else
                                    <span class="bg-yellow-200 text-yellow-800 px-3 py-1 rounded-full font-bold text-xs">
                                        pending
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 space-x-3">
                                {{-- SETUJU cuma muncul kalau pending --}}
                                @if(($item->status ?? 'pending') === 'pending')
                                    <form action="{{ route('admin.news.approve', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button class="text-blue-600 font-semibold">Setuju</button>
                                    </form>

                                    <form action="{{ route('admin.news.reject', $item->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Tolak berita ini?')">
                                        @csrf
                                        <button class="text-orange-600 font-semibold">Tolak</button>
                                    </form>
                                @endif

                                <a class="text-blue-600 font-semibold" href="{{ route('admin.news.edit', $item->id) }}">
                                    Edit
                                </a>

                                <form action="{{ route('admin.news.delete', $item->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus berita ini?')">
                                    @csrf
                                    <button class="text-red-600 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t">
                            <td class="p-6 text-gray-500" colspan="5">Belum ada data berita.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection