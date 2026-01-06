<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class UserDashboardController extends Controller
{
    public function index()
    {
        $email = strtolower(auth()->user()->email);
        if (!str_ends_with($email, '@gmail.com')) {
            abort(403, 'Khusus user gmail.');
        }

        // Koordinat Palu
        $lat = -0.8986;
        $lon = 119.8707;

        $res = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
            'latitude' => $lat,
            'longitude' => $lon,
            'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m,pressure_msl',
            'daily' => 'sunrise,sunset,temperature_2m_max,temperature_2m_min',
            'timezone' => 'Asia/Makassar',
        ]);

        $weather = $res->ok() ? $res->json() : null;

        return view('dashboard_user', compact('weather'));
    }
}
