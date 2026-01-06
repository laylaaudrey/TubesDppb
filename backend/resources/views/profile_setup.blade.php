@extends('layouts.app', ['title' => 'Lengkapi Profil | Mitigasi+'])

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-10">

        <div class="bg-white border rounded-xl shadow p-6">
            <h2 class="text-2xl font-extrabold mb-2">Lengkapi Profil</h2>
            <p class="text-gray-600 mb-6 text-sm">
                Silakan isi data profil awal terlebih dahulu sebelum menggunakan fitur lainnya.
            </p>

            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.setup.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <input name="full_name" value="{{ old('full_name') }}" class="w-full border rounded-md px-4 py-2"
                        required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Nomor Handphone (Opsional)</label>
                    <input name="phone" value="{{ old('phone') }}" class="w-full border rounded-md px-4 py-2"
                        placeholder="08xxxxxxxxxx">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold text-gray-700 mb-2">Alamat</label>
                    <input name="address" value="{{ old('address') }}" class="w-full border rounded-md px-4 py-2" required>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold text-gray-700 mb-2">Lokasi</label>
                    <input name="location" value="{{ old('location') }}" class="w-full border rounded-md px-4 py-2"
                        placeholder="Contoh: Kota Palu" required>
                </div>

                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                    Simpan Profil
                </button>
            </form>
        </div>

    </div>
@endsection