<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\User;
use App\Models\TempatPkl;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(Request $request)
{
    $user = auth()->user();
 if ($user->role === User::ROLE_SISWA) {
        $siswa = $user->siswa;

        // Jika siswa belum ada relasi, tampilkan kosong
        if (!$siswa) {
            return view('penilaian.index', [
                'penilaian' => collect(), // data kosong
                'message' => 'Data siswa belum lengkap. Hubungi admin atau guru.'
            ]);
        }

        // Ambil penilaian sesuai siswa
        $penilaian = Penilaian::where('siswa_id', $siswa->id)
            ->latest()
            ->paginate(10);

        return view('penilaian.index', [
            'penilaian' => $penilaian,
            'message' => $penilaian->isEmpty() ? 'Anda belum memiliki nilai.' : null
        ]);
    }

    // Untuk Admin/Guru
    $query = Penilaian::with(['siswa.user'])
        ->latest();

    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->whereHas('siswa.user', fn($q) => $q->where('name', 'like', "%{$search}%"))
              ->orWhere('pembimbing', 'like', "%{$search}%")
              ->orWhere('nilai', 'like', "%{$search}%");
        });
    }

    return view('penilaian.index', [
        'penilaian' => $query->paginate(10) // Pagination
    ]);
}
    public function create()
    {
        $siswa = Siswa::with('user')->get();
        $pembimbing = TempatPkl::pluck('pembimbing')->unique();
        return view('penilaian.create', compact('siswa', 'pembimbing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'pembimbing' => 'required|string',
            'nilai' => 'required|integer|min:0|max:100',
            'catatan' => 'nullable|string',
        ]);

        Penilaian::create($request->all());

        if (auth()->user()->role === User::ROLE_GURU) {
        return redirect()->route('guru.penilaian.index')->with('success', 'Penilaian berhasil ditambahkan.');
    }

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil ditambahkan.');
        
    }

    public function edit(Penilaian $penilaian)
    {
        $siswa = Siswa::with('user')->get();
        $guru = User::where('role', User::ROLE_GURU)->get();
        return view('penilaian.edit', compact('penilaian', 'siswa', 'guru'));
    }

    public function update(Request $request, Penilaian $penilaian)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'pembimbing' => 'required|string',
            'nilai' => 'required|integer|min:0|max:100',
            'catatan' => 'nullable|string',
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
}
