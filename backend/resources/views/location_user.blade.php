@extends('layouts.app', ['title' => 'Lokasi Aman | Mitigasi+'])

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl shadow border p-6 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold">Lokasi Aman</h2>
                    <p class="text-gray-600 text-sm">Peta aman + rekomendasi tempat aman indoor/outdoor.</p>
                </div>

                <div class="flex gap-3">
                    <button id="btnSos" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold">
                        SOS / Darurat
                    </button>
                    <a href="#peta" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold">
                        Peta Aman
                    </a>
                </div>
            </div>

            <div id="msg" class="hidden mt-4 px-4 py-3 rounded border"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- REKOMENDASI -->
            <div class="bg-white rounded-xl shadow border p-6">
                <h3 class="text-lg font-extrabold mb-3">Rekomendasi Aman</h3>

                <div class="space-y-3 text-sm text-gray-700">
                    <div class="p-3 border rounded-lg">
                        <p class="font-semibold">Indoor (di dalam gedung)</p>
                        <p class="text-gray-600">Balai warga, sekolah, kantor BPBD, gedung evakuasi, masjid besar.</p>
                    </div>
                    <div class="p-3 border rounded-lg">
                        <p class="font-semibold">Outdoor (area terbuka)</p>
                        <p class="text-gray-600">Lapangan, taman kota, titik kumpul evakuasi, dataran tinggi aman.</p>
                    </div>
                    <div class="p-3 border rounded-lg">
                        <p class="font-semibold">Catatan</p>
                        <p class="text-gray-600">Ikuti arahan petugas. Jika tsunami, segera menuju dataran tinggi.</p>
                    </div>
                </div>
            </div>

            <!-- LIST LOKASI -->
            <div class="bg-white rounded-xl shadow border p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-extrabold">Daftar Lokasi Aman</h3>
                    <span class="text-xs text-gray-500">data dari REST API: /api/safe-locations</span>
                </div>

                <div id="listLocations" class="space-y-4">
                    <p class="text-gray-500">Memuat data...</p>
                </div>
            </div>
        </div>

        <!-- MAP -->
        <div id="peta" class="bg-white rounded-xl shadow border p-6 mt-6">
            <h3 class="text-lg font-extrabold mb-4">Peta Aman</h3>

            <!-- Leaflet CDN -->
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
            <div id="map" class="w-full rounded-lg border" style="height: 420px;"></div>
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const listEl = document.getElementById('listLocations');
            const msgEl = document.getElementById('msg');

            function showMsg(text, ok = true) {
                msgEl.classList.remove('hidden');
                msgEl.className = 'mt-4 px-4 py-3 rounded border ' + (ok
                    ? 'bg-green-50 border-green-200 text-green-800'
                    : 'bg-red-50 border-red-200 text-red-800');
                msgEl.textContent = text;
            }

            // MAP init (default Palu)
            const map = L.map('map').setView([-0.8917, 119.8707], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }).addTo(map);

            // Load lokasi dari REST API
            const res = await fetch("{{ route('api.safe-locations') }}");
            const data = await res.json();

            if (!data.length) {
                listEl.innerHTML = `<p class="text-gray-500">Belum ada lokasi aman yang ditambahkan admin.</p>`;
            } else {
                listEl.innerHTML = data.map(x => `
                <div class="border rounded-lg p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h4 class="font-extrabold text-gray-900">${escapeHtml(x.name)}</h4>
                            <p class="text-sm text-gray-600">${escapeHtml(x.address ?? '-')}</p>
                            <p class="text-sm text-gray-600 mt-1">${escapeHtml(x.note ?? '')}</p>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full ${x.type === 'indoor' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800'}">
                            ${x.type === 'indoor' ? 'Indoor' : 'Outdoor'}
                        </span>
                    </div>
                    <div class="mt-3 text-sm">
                        <button class="text-blue-600 hover:underline" onclick="focusMap(${x.lat}, ${x.lng}, '${escapeJs(x.name)}')">
                            Lihat di Peta
                        </button>
                    </div>
                </div>
            `).join('');

                data.forEach(x => {
                    L.marker([x.lat, x.lng]).addTo(map)
                        .bindPopup(`<b>${escapeHtml(x.name)}</b><br>${escapeHtml(x.address ?? '')}<br><small>${x.type}</small>`);
                });
            }

            window.focusMap = (lat, lng, name) => {
                map.setView([lat, lng], 15);
                L.popup().setLatLng([lat, lng]).setContent(`<b>${name}</b>`).openOn(map);
                location.hash = '#peta';
            };

            // SOS
            document.getElementById('btnSos').addEventListener('click', async () => {
                if (!navigator.geolocation) {
                    return showMsg('Browser tidak mendukung GPS/Geolocation.', false);
                }

                showMsg('Mengambil lokasi GPS...', true);

                navigator.geolocation.getCurrentPosition(async (pos) => {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;

                    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    const send = await fetch("{{ route('sos.send') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ lat, lng })
                    });

                    const out = await send.json();
                    if (out.ok) showMsg(out.message, true);
                    else showMsg('Gagal mengirim SOS.', false);

                }, () => {
                    showMsg('GPS tidak aktif/izin ditolak. Aktifkan GPS untuk fungsi SOS.', false);
                }, { enableHighAccuracy: true, timeout: 10000 });
            });

            function escapeHtml(str) {
                return String(str).replace(/[&<>"']/g, s => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[s]));
            }
            function escapeJs(str) {
                return String(str).replace(/'/g, "\\'");
            }
        });
    </script>
@endsection