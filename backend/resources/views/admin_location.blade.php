@extends('layouts.app', ['title' => 'Admin - Lokasi Aman | Mitigasi+'])

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">

        @if(session('ok'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                {{ session('ok') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow border p-6 mb-8">
            <h2 class="text-2xl font-extrabold mb-4">Tambah Lokasi Aman</h2>

            <form method="POST" action="{{ route('admin.locations.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nama Lokasi</label>
                    <input name="name" class="w-full border rounded-md px-4 py-2" required>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tipe</label>
                    <select name="type" class="w-full border rounded-md px-4 py-2" required>
                        <option value="outdoor">Outdoor</option>
                        <option value="indoor">Indoor</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Alamat</label>
                    <input name="address" class="w-full border rounded-md px-4 py-2">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Latitude</label>
                    <input name="lat" class="w-full border rounded-md px-4 py-2" required>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Longitude</label>
                    <input name="lng" class="w-full border rounded-md px-4 py-2" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Catatan</label>
                    <input name="note" class="w-full border rounded-md px-4 py-2" placeholder="Misal: titik kumpul aman">
                </div>

                <div class="md:col-span-2">
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                        Simpan Lokasi
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow border p-6">
            <h2 class="text-2xl font-extrabold mb-4">Daftar Lokasi Aman</h2>

            <div class="space-y-4">
                @forelse($locations as $l)
                    <div class="border rounded-lg p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold">{{ $l->name }}</h3>
                                <span
                                    class="text-xs px-2 py-1 rounded-full {{ $l->type == 'indoor' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800' }}">
                                    {{ $l->type == 'indoor' ? 'Indoor' : 'Outdoor' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $l->address ?? '-' }}</p>
                            <p class="text-xs text-gray-500 mt-1">LatLng: {{ $l->lat }}, {{ $l->lng }}</p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('admin.locations.edit', $l->id) }}"
                                class="px-3 py-2 rounded-md border text-sm hover:bg-gray-50">Edit</a>

                            <form method="POST" action="{{ route('admin.locations.delete', $l->id) }}">
                                @csrf
                                <button class="px-3 py-2 rounded-md border border-red-200 text-red-600 text-sm hover:bg-red-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada data lokasi aman.</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection