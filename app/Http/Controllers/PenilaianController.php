<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\User;
use App\Models\TempatPkl;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Jika login sebagai siswa
        if ($user->role === User::ROLE_SISWA) {
            $siswa = Siswa::where('nama_lengkap', $user->name)->first();

            if (!$siswa) {
                return view('penilaian.index', [
                    'penilaian' => collect(),
                    'message' => 'Data siswa belum lengkap. Hubungi admin atau guru.'
                ]);
            }

            $penilaian = Penilaian::where('siswa_id', $siswa->id)
                ->latest()
                ->paginate(10);

            return view('penilaian.index', [
                'penilaian' => $penilaian,
                'message' => $penilaian->isEmpty() ? 'Anda belum memiliki nilai.' : null
            ]);
        }

        // Jika login sebagai admin/guru
        $query = Penilaian::with('siswa')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('siswa', fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%"))
                  ->orWhere('pembimbing', 'like', "%{$search}%")
                  ->orWhere('nilai', 'like', "%{$search}%");
            });
        }

        return view('penilaian.index', [
            'penilaian' => $query->paginate(10)
        ]);
    }

    public function create()
    {
        if (auth()->user()->role === User::ROLE_GURU) {
            $siswa = Siswa::whereHas('penempatan', function ($q) {
                $q->where('guru_id', auth()->id());
            })->get();
        } else {
            $siswa = Siswa::all();
        }

        $pembimbing = TempatPkl::pluck('pembimbing')->unique();
        return view('penilaian.create', compact('siswa', 'pembimbing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'   => 'required|exists:siswas,id',
            'pembimbing' => 'required|string',
            'nilai'      => 'required|integer|min:0|max:100',
            'catatan'    => 'nullable|string',
        ]);

        // Jika guru, pastikan siswa memang dibimbing oleh guru ini
        if (auth()->user()->role === User::ROLE_GURU) {
            $validSiswa = Siswa::whereHas('penempatan', function ($q) {
                $q->where('guru_id', auth()->id());
            })->pluck('id')->toArray();

            if (!in_array($request->siswa_id, $validSiswa)) {
                abort(403, 'Anda tidak berhak menilai siswa ini.');
            }
        }

        Penilaian::create($request->all());

        if (auth()->user()->role === User::ROLE_GURU) {
            return redirect()->route('guru.penilaian.index')->with('success', 'Penilaian berhasil ditambahkan.');
        }

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil ditambahkan.');
    }

    public function edit(Penilaian $penilaian)
    {
        if (auth()->user()->role === User::ROLE_GURU) {
            $siswa = Siswa::whereHas('penempatan', function ($q) {
                $q->where('guru_id', auth()->id());
            })->get();
        } else {
            $siswa = Siswa::all();
        }

        $guru = User::where('role', User::ROLE_GURU)->get();
        return view('penilaian.edit', compact('penilaian', 'siswa', 'guru'));
    }

    public function update(Request $request, Penilaian $penilaian)
    {
        $request->validate([
            'siswa_id'   => 'required|exists:siswas,id',
            'pembimbing' => 'required|string',
            'nilai'      => 'required|integer|min:0|max:100',
            'catatan'    => 'nullable|string',
        ]);

        $penilaian->update($request->all());

        if (auth()->user()->role === User::ROLE_GURU) {
            return redirect()->route('guru.penilaian.index')->with('success', 'Penilaian berhasil diperbarui.');
        }

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil diperbarui.');
    }

    public function destroy(Penilaian $penilaian)
    {
        $penilaian->delete();
        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil dihapus.');
    }

    public function show($id)
    {
        $penilaian = Penilaian::with('siswa')->findOrFail($id);
        return view('penilaian.show', compact('penilaian'));
    }

   public function exportPdfSiswa()
{
    $user = auth()->user();

    // Cari siswa berdasarkan nama_lengkap (pastikan mapping benar)
    $siswa = Siswa::where('nama_lengkap', $user->name)->first();

    if (!$siswa) {
        return back()->with('error', 'Data siswa tidak ditemukan.');
    }

    $penilaian = Penilaian::where('siswa_id', $siswa->id)->get();

    // Generate PDF dari view resources/views/penilaian/pdf.blade.php
    $pdf = Pdf::loadView('penilaian.pdf', compact('penilaian', 'siswa'));

    // Unduh dengan nama file dinamis
    return $pdf->download('penilaian_' . $siswa->nama_lengkap . '.pdf');
}

}
