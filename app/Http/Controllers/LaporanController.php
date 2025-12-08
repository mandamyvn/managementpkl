<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LaporanController extends Controller
{
   public function index(Request $request)
{
    $user = auth()->user();
    $query = Laporan::with('siswa');

    if ($user->role === 'siswa') {
        // Ambil siswa berdasarkan nama_lengkap
        $siswa = Siswa::where('nama_lengkap', $user->name)->first();
        $siswaId = $siswa?->id;

        if ($siswaId) {
            $query->where('siswa_id', $siswaId);
        }
    }

    // Admin dan guru bisa mencari semua laporan
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->whereHas('siswa', function ($qs) use ($search) {
                $qs->where('nama_lengkap', 'like', "%{$search}%");
            })->orWhere('minggu_ke', 'like', "%{$search}%");
        });
    }

    $laporan = $query->get();

    // Cek apakah siswa sudah lapor minggu ini
    $isSiswaSudahLapor = false;
    if ($user->role === 'siswa') {
        $siswa = Siswa::where('nama_lengkap', $user->name)->first();
        if ($siswa) {
            $currentWeek = now()->weekOfYear;
            $isSiswaSudahLapor = Laporan::where('siswa_id', $siswa->id)
                ->where('minggu_ke', $currentWeek)
                ->exists();
        }
    }

    return view('laporan.index', compact('laporan', 'isSiswaSudahLapor'));
}


  public function create()
{
    $user = auth()->user();

  if ($user->role === 'siswa') {
    $siswa = Siswa::where('nama_lengkap', $user->name)->first();
    if (!$siswa) {
        abort(403, 'Data siswa tidak ditemukan.');
    }
} else {
    $siswa = Siswa::all();
}

    return view('laporan.create', compact('siswa'));
}


  public function store(Request $request)
{
    $request->validate([
        'siswa_id'            => 'required|exists:siswas,id',
        'tanggal_laporan'     => 'required|date',
        'tempat_pkl'          => 'required|string',
        'nama_instruktur'     => 'required|string',
        'nama_guru_pembimbing'=> 'required|string',
        'nama_proyek'         => 'required|string',
        'perencanaan'         => 'required|string',
        'pelaksanaan'         => 'required|string',
        'hasil'               => 'required|string',
        'minggu_ke'           => 'required|integer|min:1',
        'catatan'             => 'nullable|string',
    ]);

    // Paksa siswa_id jika siswa login
    if (auth()->user()->role === 'siswa') {
        $siswa = Siswa::where('nama_lengkap', auth()->user()->name)->first();
        if (!$siswa) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
        }

        $request->merge(['siswa_id' => $siswa->id]);

        // Cek apakah sudah ada laporan minggu ini
        $sudahAda = Laporan::where('siswa_id', $siswa->id)
                    ->where('minggu_ke', $request->minggu_ke)
                    ->exists();

        if ($sudahAda) {
            return redirect()->route('siswa.laporan.index')
                ->with('error', 'Anda sudah mengirim laporan untuk minggu ke-' . $request->minggu_ke);
        }
    }

    Laporan::create($request->all());

    // ✅ Redirect sesuai role
    if (auth()->user()->role === 'siswa') {
        return redirect()->route('siswa.laporan.index')->with('success', 'Laporan berhasil ditambahkan.');
    } else {
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan.');
    }
}


    public function edit(Laporan $laporan)
    {
        $siswa = Siswa::all();
        return view('laporan.edit', compact('laporan', 'siswa'));
    }

  public function update(Request $request, Laporan $laporan)
{
    $request->validate([
        'siswa_id'            => 'required|exists:siswas,id',
        'tanggal_laporan'     => 'required|date',
        'tempat_pkl'          => 'required|string',
        'nama_instruktur'     => 'required|string',
        'nama_guru_pembimbing'=> 'required|string',
        'nama_proyek'         => 'required|string',
        'perencanaan'         => 'required|string',
        'pelaksanaan'         => 'required|string',
        'hasil'               => 'required|string',
        'minggu_ke'           => 'required|integer|min:1',
        'catatan'             => 'nullable|string',
    ]);

    $laporan->update($request->all());

    // ✅ Redirect sesuai role
    if (auth()->user()->role === 'siswa') {
        return redirect()->route('siswa.laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    } else {
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    }
}

public function show($id)
{
   $laporan = Laporan::with('siswa')->findOrFail($id);
    return view('laporan.show', compact('laporan'));
}

public function destroy($id)
{
    $laporan = Laporan::findOrFail($id);

    // Jika siswa yang login, hanya boleh hapus laporannya sendiri
    if (auth()->user()->role === 'siswa') {
        if ($laporan->siswa_id !== auth()->user()->siswa->id) {
            return redirect()->back()->with('error', 'Anda tidak punya akses menghapus laporan ini.');
        }
    }

    $laporan->delete();

    // Redirect sesuai role
    if (auth()->user()->role === 'admin') {
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    } elseif (auth()->user()->role === 'siswa') {
        return redirect()->route('siswa.laporan.index')->with('success', 'Laporan berhasil dihapus.');
    } else {
        return redirect()->route('guru.laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}



public function exportPdfGuru(Request $request)
{
    $user = auth()->user();

    // default query
    $query = Laporan::with('siswa');

    if ($user->role === 'guru') {
        // gunakan filter yang sama seperti index laporan
        $guruId = $user->id;

        $query->whereHas('siswa.penempatan', function ($q) use ($guruId) {
            $q->where('guru_id', $guruId);
        });
    }

    $laporan = $query->get();

    $pdf = Pdf::loadView('laporan.pdf_guru', compact('laporan'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('rekap_laporan_guru.pdf');
}



}