<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\TempatPkl;
use App\Models\Penempatan;
use App\Models\Laporan;
use App\Models\Penilaian;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        $chartData = [];
        $stats = [];
        $notifications = [];

        if ($role === 'admin') {
            // Statistik
            $totalSiswa      = Siswa::count();
            $sudahPenempatan = Penempatan::distinct('siswa_id')->count('siswa_id');
            $belumPenempatan = $totalSiswa - $sudahPenempatan;

            $stats = [
                'total_siswa'      => $totalSiswa,
                'total_tempat_pkl' => TempatPkl::count(),
                'total_penempatan' => Penempatan::count(),
                'total_laporan'    => Laporan::count(),
                'total_penilaian'  => Penilaian::count(),
            ];

            $chartData = [
                'pkl' => [$totalSiswa, $sudahPenempatan, $belumPenempatan],
                'laporan' => [
                    Laporan::whereMonth('created_at', now()->month)->whereBetween('created_at', [now()->startOfMonth(), now()->startOfMonth()->addDays(7)])->count(),
                    Laporan::whereMonth('created_at', now()->month)->whereBetween('created_at', [now()->startOfMonth()->addDays(8), now()->startOfMonth()->addDays(14)])->count(),
                    Laporan::whereMonth('created_at', now()->month)->whereBetween('created_at', [now()->startOfMonth()->addDays(15), now()->startOfMonth()->addDays(21)])->count(),
                    Laporan::whereMonth('created_at', now()->month)->whereBetween('created_at', [now()->startOfMonth()->addDays(22), now()->endOfMonth()])->count(),
                ]
            ];

        } elseif ($role === 'guru') {
            $totalSiswa      = Siswa::count();
            $sudahPenempatan = Penempatan::distinct('siswa_id')->count('siswa_id');
            $belumPenempatan = $totalSiswa - $sudahPenempatan;

            $stats = [
                'total_siswa'      => $totalSiswa,
                'total_penempatan' => Penempatan::count(),
                'total_laporan'    => Laporan::count(),
                'total_penilaian'  => Penilaian::count(),
            ];

            $chartData = [
                'pkl' => [$totalSiswa, $sudahPenempatan, $belumPenempatan],
                'laporan' => [
                    Laporan::whereMonth('created_at', now()->month)->whereBetween('created_at', [now()->startOfMonth(), now()->startOfMonth()->addDays(7)])->count(),
                    Laporan::whereMonth('created_at', now()->month)->whereBetween('created_at', [now()->startOfMonth()->addDays(8), now()->startOfMonth()->addDays(14)])->count(),
                    Laporan::whereMonth('created_at', now()->month)->whereBetween('created_at', [now()->startOfMonth()->addDays(15), now()->startOfMonth()->addDays(21)])->count(),
                    Laporan::whereMonth('created_at', now()->month)->whereBetween('created_at', [now()->startOfMonth()->addDays(22), now()->endOfMonth()])->count(),
                ]
            ];

        } elseif ($role === 'siswa') {
            $stats = [
                'penempatan_saya'  => Penempatan::where('siswa_id', $user->id)->count(),
                'laporan_saya'     => Laporan::where('siswa_id', $user->id)->count(),
                'nilai_saya'       => Penilaian::where('siswa_id', $user->id)->count(),
            ];

            $chartData = [
                'pkl' => [
                    1,
                    Penempatan::where('siswa_id', $user->id)->exists() ? 1 : 0,
                    Penempatan::where('siswa_id', $user->id)->exists() ? 0 : 1
                ],
                'laporan' => [
                    Laporan::where('siswa_id', $user->id)->whereBetween('created_at', [now()->startOfMonth(), now()->startOfMonth()->addDays(7)])->count(),
                    Laporan::where('siswa_id', $user->id)->whereBetween('created_at', [now()->startOfMonth()->addDays(8), now()->startOfMonth()->addDays(14)])->count(),
                    Laporan::where('siswa_id', $user->id)->whereBetween('created_at', [now()->startOfMonth()->addDays(15), now()->startOfMonth()->addDays(21)])->count(),
                    Laporan::where('siswa_id', $user->id)->whereBetween('created_at', [now()->startOfMonth()->addDays(22), now()->endOfMonth()])->count(),
                ]
            ];
        }

        // Notifikasi contoh dinamis
        $notifications = [
            ['title' => 'Laporan minggu ini', 'desc' => Laporan::whereMonth('created_at', now()->month)->count() . ' laporan masuk', 'time' => '1 jam lalu'],
            ['title' => 'Penilaian baru', 'desc' => Penilaian::whereMonth('created_at', now()->month)->count() . ' penilaian dibuat', 'time' => '3 jam lalu'],
            ['title' => 'Tempat PKL baru', 'desc' => TempatPkl::whereMonth('created_at', now()->month)->count() . ' tempat PKL ditambahkan', 'time' => 'Kemarin'],
        ];

        return view('dashboard', compact('stats', 'role', 'chartData', 'notifications'));
    }
}
