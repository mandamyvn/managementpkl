<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Siswa::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('sekolah', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
        }

        if ($user->role === 'admin') {
            // admin lihat semua
        } elseif ($user->role === 'guru') {
            // guru hanya lihat siswa bimbingannya
            $query->whereHas('penempatan', function ($q) use ($user) {
                $q->where('guru_id', $user->id);
            });
        } elseif ($user->role === 'siswa') {
            // siswa hanya lihat dirinya sendiri (cocokkan email/relasi sesuai struktur Anda)
            $query->where('nama_lengkap', $user->name);
        } else {
            abort(403, 'Akses ditolak');
        }

        $siswa = $query->get();

        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'nis'           => 'required|string|unique:siswas,nis',
            'sekolah'       => 'required|string',
            'jurusan'       => 'required|string',
            'alamat'        => 'nullable|string',
            'telepon'       => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'nis'           => 'required|string|unique:siswas,nis,' . $siswa->id,
            'sekolah'       => 'required|string',
            'jurusan'       => 'required|string',
            'alamat'        => 'nullable|string',
            'telepon'       => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir'  => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    public function exportPdfByGuru()
    {
        $guruId = auth()->id(); // ID guru login

        $siswa = Siswa::whereHas('penempatan', function ($q) use ($guruId) {
            $q->where('guru_id', $guruId);
        })->get();

        $pdf = Pdf::loadView('siswa.pdf', compact('siswa'));
        return $pdf->download('siswa-bimbingan.pdf');
    }
}
