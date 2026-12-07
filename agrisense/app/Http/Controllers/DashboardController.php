<?php

namespace App\Http\Controllers;

use Modules\Laporan\Models\Laporan;
use Modules\Sensor\Models\Sensor;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return view('dashboard', [
                'totalSensor'  => Sensor::count(),
                'totalLaporan' => Laporan::count(),
                'laporans'     => collect(),
            ]);
        }

        // petani: hanya laporan miliknya
        $laporans = Laporan::with('sensor')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard', [
            'totalSensor'  => 0,
            'totalLaporan' => 0,
            'laporans'     => $laporans,
        ]);
    }
}