@extends('layouts.app', ['title' => 'Register | Mitigasi+'])

@section('content')
    <div class="flex justify-center items-center min-h-[calc(100vh-4rem)] px-4">
        <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Daftar di Mitigasi+</h2>

            @if($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" autocomplete="off">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Username</label>
                    <input type="text" name="name" value="{{ old('name') }}" 
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="off"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                    <p class="text-xs text-gray-500 mt-2">User: @gmail.com | Admin: @mitigasi.plus</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" autocomplete="new-password"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password"
                        class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                </div>

                <button class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">
                    Register
                </button>
            </form>
        </div>
    </div>
@endsection