@extends('layouts.app', ['title' => 'Login | Mitigasi+'])

@section('content')
    <div class="flex justify-center items-center min-h-[calc(100vh-4rem)] px-4">
        <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Login ke Mitigasi+</h2>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" autocomplete="off">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="off"
                        class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    <p class="text-xs text-gray-500 mt-2">User: @gmail.com | Admin: @mitigasi.plus</p>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" autocomplete="new-password"
                        class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">Login</button>

                <div class="flex items-center my-4">
                    <div class="flex-grow h-px bg-gray-300"></div>
                    <span class="px-2 text-gray-500 text-sm">Atau</span>
                    <div class="flex-grow h-px bg-gray-300"></div>
                </div>

                <p class="text-center text-sm text-gray-600">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Daftar di
                        sini</a>
                </p>
            </form>
        </div>
    </div>
@endsection