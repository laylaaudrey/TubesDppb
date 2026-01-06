<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    /**
     * Get weather data for Palu city
     * API endpoint for mobile app
     */
    public function apiGetWeather()
    {
        // Koordinat Kota Palu
        $lat = -0.8986;
        $lon = 119.8707;

        try {
            $res = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $lat,
                'longitude' => $lon,
                'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m,pressure_msl,weather_code',
                'daily' => 'sunrise,sunset,temperature_2m_max,temperature_2m_min,weather_code',
                'timezone' => 'Asia/Makassar',
            ]);

            if ($res->ok()) {
                $weather = $res->json();
                
                return response()->json([
                    'success' => true,
                    'data' => [
                        'current' => [
                            'temperature' => round($weather['current']['temperature_2m'] ?? 0),
                            'humidity' => $weather['current']['relative_humidity_2m'] ?? 0,
                            'wind_speed' => round($weather['current']['wind_speed_10m'] ?? 0, 1),
                            'pressure' => round($weather['current']['pressure_msl'] ?? 0),
                            'weather_code' => $weather['current']['weather_code'] ?? 0,
                        ],
                        'daily' => [
                            'max_temp' => round($weather['daily']['temperature_2m_max'][0] ?? 0),
                            'min_temp' => round($weather['daily']['temperature_2m_min'][0] ?? 0),
                            'sunrise' => $weather['daily']['sunrise'][0] ?? null,
                            'sunset' => $weather['daily']['sunset'][0] ?? null,
                            'weather_code' => $weather['daily']['weather_code'][0] ?? 0,
                        ],
                        'location' => 'Kota Palu',
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data cuaca dari server eksternal'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data cuaca: ' . $e->getMessage()
            ], 500);
        }
    }
}

