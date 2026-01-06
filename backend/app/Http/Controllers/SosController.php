<?php

namespace App\Http\Controllers;

use App\Models\SosReport;
use Illuminate\Http\Request;

class SosController extends Controller
{
    private function isAdmin(): bool
    {
        return str_ends_with(strtolower(auth()->user()->email), '@mitigasi.plus');
    }

    // USER kirim SOS
    public function send(Request $request)
    {
        $data = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'address' => 'nullable|string|max:255',
        ]);

        SosReport::create([
            'user_id' => auth()->id(),
            'lat' => $data['lat'],
            'lng' => $data['lng'],
            'address' => $data['address'] ?? null,
            'status' => 'baru',
        ]);

        return response()->json(['ok' => true, 'message' => 'SOS berhasil dikirim. Tunggu admin memproses.']);
    }

    // =====================
    // API METHODS (JSON Response)
    // =====================

    public function apiSend(Request $request)
    {
        $data = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'address' => 'nullable|string|max:255',
        ]);

        $report = SosReport::create([
            'user_id' => auth()->id(),
            'lat' => $data['lat'],
            'lng' => $data['lng'],
            'address' => $data['address'] ?? null,
            'status' => 'baru',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'SOS berhasil dikirim. Tunggu admin memproses.',
            'data' => [
                'id' => $report->id,
                'lat' => $report->lat,
                'lng' => $report->lng,
                'address' => $report->address,
                'status' => $report->status,
                'created_at' => $report->created_at->toISOString(),
            ]
        ], 201);
    }

    // ADMIN lihat & handle SOS
    public function adminIndex()
    {
        if (!$this->isAdmin())
            abort(403);

        $reports = SosReport::with('user')->latest()->get();
        return view('admin_sos', compact('reports'));
    }

    public function adminUpdate(Request $request, $id)
    {
        if (!$this->isAdmin())
            abort(403);

        $report = SosReport::findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:baru,diproses,selesai,ditolak',
            'admin_note' => 'nullable|string|max:500',
        ]);

        $report->update($data);
        return back()->with('ok', 'Status SOS diperbarui.');
    }
}
