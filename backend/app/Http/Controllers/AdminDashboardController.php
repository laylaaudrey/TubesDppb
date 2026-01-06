<?php

namespace App\Http\Controllers; 

use App\Models\News;
use App\Models\Mitigation;
use App\Models\SosReport;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $email = strtolower(auth()->user()->email);
        if (!str_ends_with($email, '@mitigasi.plus')) {
            abort(403, 'Khusus admin mitigasi.plus.');
        }

        // biasanya: pending / approved / rejected
        $pendingNews = News::where('status', 'pending')->count();

        // "Total Berita" sebaiknya yang sudah disetujui (yang tampil ke user)
        $approvedNews = News::where('status', 'approved')->count();

        // Total mitigasi (artikel + video)
        $totalMitigasi = Mitigation::count();

        // Total laporan SOS/Darurat
        $totalSos = SosReport::count();

        $stats = [
            'pending' => $pendingNews,
            'berita' => $approvedNews,
            'mitigasi' => $totalMitigasi,
            'sos' => $totalSos,
        ];
                $latestNews = News::with('author')->latest()->take(5)->get();

        return view('dashboard_admin', compact('stats', 'latestNews'));
    }
}
