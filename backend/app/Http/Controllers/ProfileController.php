<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function setup()
    {
        if (auth()->user()->profile_completed) {
            return redirect()->route('profile.show');
        }
        return view('profile_setup');
    }

    public function storeSetup(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:150',
            'location' => 'required|string|max:150',
        ]);

        $user = auth()->user();
        $user->full_name = $data['full_name'];
        $user->phone = $data['phone'] ?? null;
        $user->address = $data['address'];
        $user->location = $data['location'];
        $user->profile_completed = true;
        $user->save();

        return redirect()->route('profile.show')->with('ok', 'Profil berhasil disimpan');
    }

    public function show()
    {
        if (!auth()->user()->profile_completed) {
            return redirect()->route('profile.setup');
        }
        return view('profile_show', ['user' => auth()->user()]);
    }

    public function edit()
    {
        if (!auth()->user()->profile_completed) {
            return redirect()->route('profile.setup');
        }

        return view('profile_edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:100',
            'address' => 'required|string|max:150',
            'location' => 'required|string|max:150',
        ]);

        auth()->user()->update($data);

        return redirect()->route('profile.show')
            ->with('ok', 'Profil berhasil diperbarui');
    }

    // =====================
    // API METHODS (JSON Response)
    // =====================

    public function apiShow()
    {
        $user = auth()->user();
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'full_name' => $user->full_name,
                'phone' => $user->phone,
                'address' => $user->address,
                'location' => $user->location,
                'profile_completed' => $user->profile_completed ? true : false,
            ]
        ]);
    }

    public function apiSetup(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:150',
            'location' => 'required|string|max:150',
        ]);

        $user = auth()->user();
        $user->full_name = $data['full_name'];
        $user->phone = $data['phone'];
        $user->address = $data['address'];
        $user->location = $data['location'];
        $user->profile_completed = true;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil disimpan',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'full_name' => $user->full_name,
                'phone' => $user->phone,
                'address' => $user->address,
                'location' => $user->location,
                'profile_completed' => true,
            ]
        ]);
    }

    public function apiUpdate(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:150',
            'location' => 'required|string|max:150',
        ]);

        $user = auth()->user();
        $user->full_name = $data['full_name'];
        $user->phone = $data['phone'] ?? $user->phone;
        $user->address = $data['address'];
        $user->location = $data['location'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'full_name' => $user->full_name,
                'phone' => $user->phone,
                'address' => $user->address,
                'location' => $user->location,
                'profile_completed' => $user->profile_completed ? true : false,
            ]
        ]);
    }

    public function apiUpdatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Verify current password
        if (!\Hash::check($data['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama tidak sesuai'
            ], 422);
        }

        // Update password
        $user->password = \Hash::make($data['password']);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui'
        ]);
    }
}
