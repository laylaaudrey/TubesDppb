<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? 'Mitigasi+' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- LEFT MENU -->
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <span class="text-xl font-bold text-blue-600">Mitigasi+</span>
                    </div>

                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        @auth
                            @php
                                $user = auth()->user();
                                $email = strtolower($user->email);
                                $isAdmin = str_ends_with($email, '@mitigasi.plus');
                            @endphp

                            {{-- DASHBOARD --}}
                            <a href="{{ route('dashboard') }}"
                                class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                Dashboard
                            </a>


                            {{-- BERITA --}}
                            <a href="{{ $isAdmin ? route('admin.news') : route('user.news') }}"
                                class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                Berita
                            </a>

                            {{-- MITIGASI --}}
                            <a href="{{ route('mitigasi.index') }}"
                                class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                Mitigasi
                            </a>

                            {{-- LOKASI AMAN --}}
                            <a href="{{ route('locations.user') }}"
                                class="border-transparent text-gray-500 hover:border-blue-500 hover:text-blue-600 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                Lokasi Aman
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- RIGHT MENU -->
                <div class="flex items-center space-x-4">
                    @auth
                                    <div class="relative">
                                        <!-- AVATAR -->
                                        <button id="userMenuBtn" type="button"
                                            class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold focus:outline-none">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </button>

                                        <!-- DROPDOWN -->
                                        <div id="userMenu"
                                            class="hidden absolute right-0 mt-3 w-44 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden z-50">

                                            {{-- PROFIL --}}
                                            <a href="{{ auth()->user()->profile_completed
                        ? route('profile.show')
                        : route('profile.setup') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                Profil
                                                @if(!auth()->user()->profile_completed)
                                                    <span class="text-xs text-red-500">(Wajib)</span>
                                                @endif
                                            </a>

                                            <div class="border-t"></div>

                                            {{-- LOGOUT --}}
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                    Logout
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-500 hover:text-blue-600 text-sm font-medium">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="bg-blue-600 text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-blue-600 text-white mt-auto">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">MITIGASI+</h3>
                    <p class="text-sm">
                        Platform mitigasi bencana untuk Kota Palu yang membantu masyarakat dalam
                        mempersiapkan diri menghadapi bencana.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontak Darurat</h3>
                    <ul class="text-sm space-y-2">
                        <li>BPBD Kota Palu: 0451-4131091</li>
                        <li>PMI Kota Palu: 0451-421173</li>
                        <li>Polresta Palu: 0451-421100</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="hover:text-gray-200"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="hover:text-gray-200"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-blue-500 text-center text-sm">
                <p>&copy; {{ date('Y') }} MITIGASI+ . All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('userMenuBtn');
            const menu = document.getElementById('userMenu');

            if (!btn || !menu) return;

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                menu.classList.toggle('hidden');
            });

            document.addEventListener('click', function () {
                menu.classList.add('hidden');
            });

            menu.addEventListener('click', function (e) {
                e.stopPropagation();
            });
        });
    </script>

</body>

</html>