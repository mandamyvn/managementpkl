<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Siswa;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
         $user = auth()->user();
    $query = Laporan::with('siswa.user');

    if ($user->role === 'siswa') {
        // Siswa hanya lihat laporan miliknya
        $siswaId = $user->siswa?->id;
        $query->where('siswa_id', $siswaId);
    } else {
        // Admin dan guru bisa mencari semua laporan
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->whereHas('siswa.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('minggu_ke', 'like', "%{$search}%");
        }
    }

    $laporan = $query->get();

     $isSiswaSudahLapor = false;
if ($user->role === 'siswa') {
    $siswaId = $user->siswa?->id;

    // ✅ Cek hanya minggu saat ini
    $currentWeek = now()->weekOfYear;
    $isSiswaSudahLapor = Laporan::where('siswa_id', $siswaId)
                            ->where('minggu_ke', $currentWeek)
                            ->exists();
}


    return view('laporan.index', compact('laporan', 'isSiswaSudahLapor'));
    }

    public function create()
{
    $user = auth()->user();

    if ($user->role === 'siswa') {
        $siswa = Siswa::where('user_id', $user->id)->with('user')->first();

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }
    } else {
        // Admin dan guru bisa lihat semua siswa
        $siswa = Siswa::with('user')->get();
    }

    return view('laporan.create', compact('siswa'));
}


    public function store(Request $request)
{
    $request->validate([
        'siswa_id' => 'required|exists:siswas,id',
        'minggu_ke' => 'required|integer|min:1',
        'catatan' => 'required|string',
    ]);

    // Paksa siswa_id jika siswa login
    if (auth()->user()->role === 'siswa') {
        $siswaId = auth()->user()->siswa?->id;
        $request->merge([
            'siswa_id' => $siswaId
        ]);

        // ✅ Cek apakah sudah ada laporan untuk minggu yang sama
        $sudahAda = Laporan::where('siswa_id', $siswaId)
                    ->where('minggu_ke', $request->minggu_ke)
                    ->exists();

        if ($sudahAda) {
            return redirect()->route('siswa.laporan.index')
                ->with('error', 'Anda sudah mengirim laporan untuk minggu ke-' . $request->minggu_ke);
        }
    }

    Laporan::create($request->all());

    if (auth()->user()->role === 'siswa') {
        return redirect()->route('siswa.laporan.index')->with('success', 'Laporan berhasil ditambahkan.');
    }

    return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan.');
}


    public function edit(Laporan $laporan)
    {
        $siswa = Siswa::with('user')->get();
        return view('laporan.edit', compact('laporan', 'siswa'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'minggu_ke' => 'required|integer|min:1',
            'catatan' => 'required|string',
        ]);

        $laporan->update($request->all());

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        $laporan->delete();
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}