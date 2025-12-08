<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\TempatPkl;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PenempatanController extends Controller
{
    public function index(Request $request)
    {
          $user = Auth::user();

       $query = Penempatan::with(['siswa', 'tempat_pkl']);

if ($request->has('search') && $request->search != '') {
    $search = $request->search;
    $query->whereHas('siswa', function ($q) use ($search) {
        $q->where('nama_lengkap', 'like', "%{$search}%");
    })->orWhereHas('tempat_pkl', function ($q) use ($search) {
        $q->where('nama', 'like', "%{$search}%");
    });
}

// Filtering role siswa
if ($user->role === 'siswa') {
    $query->whereHas('siswa', function ($q) use ($user) {
        $q->where('nama_lengkap', $user->name);
    });
}

        $penempatan = $query->get();
        return view('penempatan.index', compact('penempatan'));
    }

    public function create()
    {
        // Hanya ADMIN
        $this->authorizeAdmin();

       $siswa = Siswa::all(); 
        $tempat_pkl = TempatPkl::all();
        $guru = \App\Models\User::where('role', 'guru')->get();
        return view('penempatan.create', compact('siswa', 'tempat_pkl', 'guru'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tempat_pkl_id' => 'required|exists:tempat_pkls,id',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
             'guru_id' => 'required|exists:users,id',
        ]);

        Penempatan::create($request->all());
        return redirect()->route('penempatan.index')->with('success', 'Penempatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penempatan = Penempatan::findOrFail($id);
       $siswa = Siswa::all(); 
        $tempat_pkl = TempatPkl::all();
        $guru = \App\Models\User::where('role', 'guru')->get();
        return view('penempatan.edit', compact('penempatan', 'siswa', 'tempat_pkl', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $penempatan = Penempatan::findOrFail($id);

        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tempat_pkl_id' => 'required|exists:tempat_pkls,id',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
        ]);

        $penempatan->update($request->all());
         // Redirect sesuai role
    if (auth()->user()->role === 'guru') {
        return redirect()->route('guru.penempatan.index')
                         ->with('success', 'Penempatan berhasil diperbarui.');
    }
    
        return redirect()->route('penempatan.index')->with('success', 'Penempatan berhasil diperbarui.');
    }

    public function destroy(Penempatan $penempatan)
    {
        $this->authorizeAdmin();

        $penempatan->delete();
        return redirect()->route('penempatan.index')->with('success', 'Penempatan berhasil dihapus.');
    }

    private function authorizeAdmin()
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
    }
}

public function show($id)
{
    $penempatan = Penempatan::with(['siswa', 'tempat_pkl', 'guru'])->findOrFail($id);
    return view('penempatan.show', compact('penempatan'));
}

public function exportPdf()
{
    $penempatan = Penempatan::with(['siswa', 'tempat_pkl', 'guru'])->get();

    $pdf = Pdf::loadView('penempatan.pdf', compact('penempatan'));
    return $pdf->download('data-penempatan.pdf');
}

}
