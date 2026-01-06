<?php

namespace App\Http\Controllers;

use App\Models\SafeLocation;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    private function isAdmin(): bool
    {
        return str_ends_with(strtolower(auth()->user()->email), '@mitigasi.plus');
    }

    // USER: halaman lokasi aman + peta + tombol SOS
    public function userIndex()
    {
        return view('location_user');
    }

    // REST API sederhana untuk peta (bisa dipakai Flutter/Dart juga)
    public function apiSafeLocations()
    {
        $items = SafeLocation::latest()->get(['id', 'name', 'address', 'type', 'lat', 'lng', 'note'])
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'address' => $item->address,
                    'type' => $item->type,
                    'lat' => (float) $item->lat,
                    'lng' => (float) $item->lng,
                    'note' => $item->note,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    // ADMIN: halaman kelola lokasi
    public function adminIndex()
    {
        if (!$this->isAdmin())
            abort(403);

        $locations = SafeLocation::latest()->get();
        return view('admin_location', compact('locations'));
    }

    public function store(Request $request)
    {
        if (!$this->isAdmin())
            abort(403);

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'address' => 'nullable|string|max:255',
            'type' => 'required|in:indoor,outdoor',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'note' => 'nullable|string|max:500',
        ]);

        $data['created_by'] = auth()->id();
        SafeLocation::create($data);

        return back()->with('ok', 'Lokasi aman berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!$this->isAdmin())
            abort(403);

        $location = SafeLocation::findOrFail($id);
        return view('admin_location_edit', compact('location'));
    }

    public function update(Request $request, $id)
    {
        if (!$this->isAdmin())
            abort(403);

        $location = SafeLocation::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'address' => 'nullable|string|max:255',
            'type' => 'required|in:indoor,outdoor',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'note' => 'nullable|string|max:500',
        ]);

        $location->update($data);
        return redirect()->route('admin.locations')->with('ok', 'Lokasi aman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!$this->isAdmin())
            abort(403);

        SafeLocation::findOrFail($id)->delete();
        return back()->with('ok', 'Lokasi aman berhasil dihapus.');
    }
}
