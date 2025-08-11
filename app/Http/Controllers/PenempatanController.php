<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\TempatPkl;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenempatanController extends Controller
{
    public function index(Request $request)
    {
          $user = Auth::user();

        $query = Penempatan::with(['siswa.user', 'tempat_pkl']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('siswa.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('tempat_pkl', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        }

        

    // Role-based filtering
    if ($user->role === 'siswa') {
        // Ambil penempatan siswa yang login
        $query->whereHas('siswa', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });
    
    }
        $penempatan = $query->get();
        return view('penempatan.index', compact('penempatan'));
    }

    public function create()
    {
        // Hanya ADMIN
        $this->authorizeAdmin();

        $siswa = Siswa::with('user')->get();
        $tempat_pkl = TempatPkl::all();
        return view('penempatan.create', compact('siswa', 'tempat_pkl'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tempat_pkl_id' => 'required|exists:tempat_pkls,id',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
        ]);

        Penempatan::create($request->all());
        return redirect()->route('penempatan.index')->with('success', 'Penempatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penempatan = Penempatan::findOrFail($id);
        $siswa = Siswa::with('user')->get();
        $tempat_pkl = TempatPkl::all();
        return view('penempatan.edit', compact('penempatan', 'siswa', 'tempat_pkl'));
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


}
