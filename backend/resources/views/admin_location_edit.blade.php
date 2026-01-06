@extends('layouts.app', ['title' => 'Edit Lokasi Aman | Mitigasi+'])

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-10">
        <div class="bg-white rounded-xl shadow border p-6">
            <h2 class="text-2xl font-extrabold mb-4">Edit Lokasi Aman</h2>

            <form method="POST" action="{{ route('admin.locations.update', $location->id) }}"
                class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Nama</label>
                    <input name="name" value="{{ old('name', $location->name) }}" class="w-full border rounded-md px-4 py-2"
                        required>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tipe</label>
                    <select name="type" class="w-full border rounded-md px-4 py-2" required>
                        <option value="outdoor" @selected(old('type', $location->type) == 'outdoor')>Outdoor</option>
                        <option value="indoor" @selected(old('type', $location->type) == 'indoor')>Indoor</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Alamat</label>
                    <input name="address" value="{{ old('address', $location->address) }}"
                        class="w-full border rounded-md px-4 py-2">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Latitude</label>
                    <input name="lat" value="{{ old('lat', $location->lat) }}" class="w-full border rounded-md px-4 py-2"
                        required>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Longitude</label>
                    <input name="lng" value="{{ old('lng', $location->lng) }}" class="w-full border rounded-md px-4 py-2"
                        required>
                </div>

                <div class="md:col-span-2">
                    <label class="block font-semibold text-gray-700 mb-1">Catatan</label>
                    <input name="note" value="{{ old('note', $location->note) }}"
                        class="w-full border rounded-md px-4 py-2">
                </div>

                <div class="md:col-span-2 flex gap-3">
                    <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                        Simpan
                    </button>
                    <a href="{{ route('admin.locations') }}"
                        class="flex-1 text-center py-3 rounded-lg border hover:bg-gray-50">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection