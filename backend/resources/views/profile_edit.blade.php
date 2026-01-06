@extends('layouts.app', ['title' => 'Edit Profil | Mitigasi+'])

@section('content')
    <div class="flex justify-center items-center py-14 px-4">
        <div class="w-full max-w-lg bg-white border rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Edit Profil</h2>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf

                {{-- NAMA LENGKAP --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                </div>

                {{-- ALAMAT --}}
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Alamat</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                </div>

                {{-- LOKASI --}}
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $user->location) }}"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                </div>

                <button class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 font-semibold">
                    Simpan Perubahan
                </button>

                <a href="{{ route('profile.show') }}" class="block text-center mt-4 text-blue-600 hover:underline">
                    Kembali ke Profil
                </a>
            </form>
        </div>
    </div>
@endsection