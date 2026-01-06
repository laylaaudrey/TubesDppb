@extends('layouts.app', ['title' => 'Ubah Password | Mitigasi+'])

@section('content')
    <div class="flex justify-center items-center py-14 px-4">
        <div class="w-full max-w-lg bg-white border rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Ubah Password</h2>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.password.update') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Password Lama</label>
                    <input type="password" name="current_password"
                        class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Password Baru</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                        class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <button class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 font-semibold">
                    Simpan Password
                </button>

                <a href="{{ route('profile.show') }}" class="block text-center mt-4 text-blue-600 hover:underline">
                    Kembali ke Profil
                </a>
            </form>
        </div>
    </div>
@endsection