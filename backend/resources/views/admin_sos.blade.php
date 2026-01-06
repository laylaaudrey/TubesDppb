@extends('layouts.app', ['title' => 'Admin - SOS Masuk | Mitigasi+'])

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">

        @if(session('ok'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                {{ session('ok') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow border p-6">
            <h2 class="text-2xl font-extrabold mb-4">SOS Masuk</h2>

            <div class="space-y-4">
                @forelse($reports as $r)
                    <div class="border rounded-lg p-4">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                            <div>
                                <p class="font-extrabold">
                                    {{ $r->user->name }} <span class="text-gray-500 font-normal">({{ $r->user->email }})</span>
                                </p>
                                <p class="text-sm text-gray-600">
                                    Lokasi: {{ $r->lat }}, {{ $r->lng }}
                                    @if($r->address) — {{ $r->address }} @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Waktu: {{ $r->created_at->format('d M Y H:i') }}</p>

                                <a class="text-blue-600 text-sm hover:underline" target="_blank"
                                    href="https://www.google.com/maps?q={{ $r->lat }},{{ $r->lng }}">
                                    Buka di Google Maps
                                </a>
                            </div>

                            <form method="POST" action="{{ route('admin.sos.update', $r->id) }}"
                                class="flex flex-col md:flex-row gap-2 md:items-center">
                                @csrf
                                <select name="status" class="border rounded-md px-3 py-2 text-sm">
                                    <option value="baru" @selected($r->status == 'baru')>Baru</option>
                                    <option value="diproses" @selected($r->status == 'diproses')>Diproses</option>
                                    <option value="selesai" @selected($r->status == 'selesai')>Selesai</option>
                                    <option value="ditolak" @selected($r->status == 'ditolak')>Ditolak</option>
                                </select>

                                <input name="admin_note" value="{{ old('admin_note', $r->admin_note) }}"
                                    class="border rounded-md px-3 py-2 text-sm" placeholder="Catatan admin (opsional)">

                                <button
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold">
                                    Update
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada SOS masuk.</p>
                @endforelse
            </div>

        </div>

    </div>
@endsection