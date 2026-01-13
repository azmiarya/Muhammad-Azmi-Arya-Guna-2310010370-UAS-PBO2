<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index(Request $request)
{
    $resep = Resep::query();

    if ($request->filled('nama')) {
        $resep->where('nama_resep', 'LIKE', '%' . $request->nama . '%');
    }

    if ($request->filled('kategori')) {
        $resep->where('kategori', $request->kategori);
    }

    $resep = $resep->orderBy('nama_resep')->get();

    return view('resep.index', compact('resep'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('resep.create');
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_resep' => 'required',
            'kategori' => 'required',
            'bahan' => 'required',
            'cara_masak' => 'required',
            'gambar' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $namaFile = null;
        if ($request->hasFile('gambar')) {
            $namaFile = time().'_'.$request->gambar->getClientOriginalName();
            $request->gambar->move(public_path('gambar'), $namaFile);
        }

        Resep::create([
            'nama_resep' => $request->nama_resep,
            'kategori' => $request->kategori,
            'bahan' => $request->bahan,
            'cara_masak' => $request->cara_masak,
            'gambar' => $namaFile
        ]);

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $resep = Resep::findOrFail($id);
        return view('resep.show', compact('resep'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $resep = Resep::findOrFail($id);
        return view('resep.edit', compact('resep'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $resep = Resep::findOrFail($id);

        $namaFile = $resep->gambar;

        if ($request->hasFile('gambar')) {
            $namaFile = time().'_'.$request->gambar->getClientOriginalName();
            $request->gambar->move(public_path('gambar'), $namaFile);
        }

        $resep->update([
            'nama_resep' => $request->nama_resep,
            'kategori' => $request->kategori,
            'bahan' => $request->bahan,
            'cara_masak' => $request->cara_masak,
            'gambar' => $namaFile
        ]);

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $resep = Resep::findOrFail($id);
        $resep->delete();

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil dihapus.');
    }
}
