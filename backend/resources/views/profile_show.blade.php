@extends('layouts.app', ['title' => 'Profil | Mitigasi+'])

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-10">

        @if(session('ok'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                {{ session('ok') }}
            </div>
        @endif

        <div class="bg-white border rounded-xl shadow p-6">
            <h2 class="text-2xl font-extrabold mb-6">Profil Pengguna</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700">
                <div>
                    <p class="font-semibold">Username</p>
                    <p class="text-gray-600">{{ $user->name }}</p>
                </div>

                <div>
                    <p class="font-semibold">Email</p>
                    <p class="text-gray-600">{{ $user->email }}</p>
                </div>

                <div>
                    <p class="font-semibold">Nomor Telepon</p>
                    <p class="text-gray-600">{{ $user->phone ?? '-' }}</p>
                </div>

                <div>
                    <p class="font-semibold">Status</p>
                    <p class="text-gray-600">{{ str_ends_with(strtolower($user->email),'@mitigasi.plus') ? 'Admin' : 'User'
                        }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="font-semibold">Alamat</p>
                    <p class="text-gray-600">{{ $user->address ?? '-' }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="font-semibold">Lokasi</p>
                    <p class="text-gray-600">{{ $user->location ?? '-' }}</p>
                    <div class="mt-6 flex justify-end gap-3">
                        <a href="{{ route('profile.edit') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold">
                            Edit Profil
                        </a>
                    </div>

                </div>
            </div>

            <p class="text-sm text-gray-500 mt-6">Bergabung sejak: {{ $user->created_at->format('d M Y H:i') }}</p>
        </div>

    </div>
@endsection