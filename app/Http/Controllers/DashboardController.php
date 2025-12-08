<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;
use App\Models\TempatPkl;
use App\Models\Penempatan;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Laporan;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->role;

        $stats = [];
        $chartData = [];
        $notifications = [];
        $siswaBimbingan = [];
        $penilaianSaya = null;

        if ($role === 'admin') {
            $totalSiswa      = Siswa::count();
            $sudahPenempatan = Penempatan::distinct('siswa_id')->count('siswa_id');
            $belumPenempatan = $totalSiswa - $sudahPenempatan;

            $stats = [
                'total_siswa'      => $totalSiswa,
                'total_tempat_pkl' => TempatPkl::count(),
                'total_penempatan' => Penempatan::count(),
                'total_laporan'    => Laporan::count(),
                'total_penilaian'  => Penilaian::count(),
                'total_user'       => User::count(),
            ];

            $chartData = $this->generateChartData();

        } elseif ($role === 'guru') {
            $totalSiswa      = Siswa::count();
            $sudahPenempatan = Penempatan::distinct('siswa_id')->count('siswa_id');
            $belumPenempatan = $totalSiswa - $sudahPenempatan;

            $stats = [
                'total_siswa'      => $totalSiswa,
                'total_penempatan' => Penempatan::count(),
                'total_laporan'    => Laporan::count(),
                'total_penilaian'  => Penilaian::count(),
                'total_user'       => User::count(),
            ];

            $chartData = $this->generateChartData();

            // daftar siswa bimbingan guru ini
            $siswaBimbingan = Siswa::whereHas('penempatan', function ($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->with(['penempatan.tempat_pkl'])
            ->get();

        } elseif ($role === 'siswa') {
            $siswa = Siswa::where('nama_lengkap', $user->name)->first();

            $stats = [
                'penempatan_saya' => $siswa ? Penempatan::where('siswa_id', $siswa->id)->count() : 0,
                'laporan_saya'    => $siswa ? Laporan::where('siswa_id', $siswa->id)->count() : 0,
                'nilai_saya'      => $siswa ? Penilaian::where('siswa_id', $siswa->id)->count() : 0,
            ];

            $penilaianSaya = $siswa ? Penilaian::with(['siswa.penempatan.tempat_pkl'])
                ->where('siswa_id', $siswa->id)
                ->first() : null;

            $chartData = $this->generateChartData($siswa?->id);
        }

        $notifications = [
            [
                'title' => 'Laporan bulan ini',
                'desc'  => Laporan::whereMonth('created_at', now()->month)->count() . ' laporan masuk',
                'time'  => '1 jam lalu'
            ],
            [
                'title' => 'Penilaian baru',
                'desc'  => Penilaian::whereMonth('created_at', now()->month)->count() . ' penilaian dibuat',
                'time'  => '3 jam lalu'
            ],
            [
                'title' => 'Tempat PKL baru',
                'desc'  => TempatPkl::whereMonth('created_at', now()->month)->count() . ' tempat PKL ditambahkan',
                'time'  => 'Kemarin'
            ],
        ];

        return view('dashboard', compact(
            'stats',
            'role',
            'chartData',
            'notifications',
            'siswaBimbingan',
            'penilaianSaya'
        ));
    }

    /**
     * Generate chart data
     */
    private function generateChartData($siswaId = null)
    {
        if ($siswaId) {
            // Data khusus siswa
            $penempatanAda = Penempatan::where('siswa_id', $siswaId)->exists();

            return [
                'pkl' => [1, $penempatanAda ? 1 : 0, $penempatanAda ? 0 : 1],
                'laporan' => [
                    Laporan::where('siswa_id', $siswaId)->whereBetween('created_at', [now()->startOfMonth(), now()->startOfMonth()->addDays(7)])->count(),
                    Laporan::where('siswa_id', $siswaId)->whereBetween('created_at', [now()->startOfMonth()->addDays(8), now()->startOfMonth()->addDays(14)])->count(),
                    Laporan::where('siswa_id', $siswaId)->whereBetween('created_at', [now()->startOfMonth()->addDays(15), now()->startOfMonth()->addDays(21)])->count(),
                    Laporan::where('siswa_id', $siswaId)->whereBetween('created_at', [now()->startOfMonth()->addDays(22), now()->endOfMonth()])->count(),
                ]
            ];
        }

        // Data global (admin/guru)
        $totalSiswa      = Siswa::count();
        $sudahPenempatan = Penempatan::distinct('siswa_id')->count('siswa_id');
        $belumPenempatan = $totalSiswa - $sudahPenempatan;

        // Laporan bulanan (Jan–Des) untuk grafik
        $laporanBulanan = Laporan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $laporanArray = [];
        for ($i = 1; $i <= 12; $i++) {
            $laporanArray[$i] = $laporanBulanan[$i] ?? 0;
        }

        return [
            'pkl' => [$totalSiswa, $sudahPenempatan, $belumPenempatan],
            'laporan_bulanan' => $laporanArray,
        ];
    }
}