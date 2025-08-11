<?php

namespace App\Http\Controllers;

use App\Models\TempatPkl;
use Illuminate\Http\Request;

class TempatPklController extends Controller
{
    public function index(Request $request)
    {
        $query = TempatPkl::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('pembimbing', 'like', "%{$search}%");
        }

        $tempat_pkls = $query->get();

        return view('tempat-pkl.index', compact('tempat_pkls'));
    }


    public function create()
    {
        return view('tempat-pkl.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'pembimbing' => 'required|string',
        ]);

        TempatPkl::create($request->all());

        return redirect()->route('tempat-pkl.index')->with('success', 'Tempat PKL berhasil ditambahkan.');
    }

    public function edit(TempatPkl $tempat_pkl)
    {
        return view('tempat-pkl.edit', compact('tempat_pkl'));
    }

    public function update(Request $request, TempatPkl $tempat_pkl)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'pembimbing' => 'required|string',
        ]);

        $tempat_pkl->update($request->all());

        return redirect()->route('tempat-pkl.index')->with('success', 'Tempat PKL berhasil diperbarui.');
    }

    public function destroy(TempatPkl $tempat_pkl)
    {
        $tempat_pkl->delete();
        return redirect()->route('tempat-pkl.index')->with('success', 'Tempat PKL berhasil dihapus.');
    }
}