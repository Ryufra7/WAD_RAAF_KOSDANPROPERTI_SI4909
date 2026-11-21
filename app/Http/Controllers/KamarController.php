<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::all();
        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipe_kamar' => 'required',
            'ukuran'     => 'required',
            'harga'      => 'required|integer',
            'fasilitas'  => 'required',
        ]);

        Kamar::create($data);

        return redirect()->route('kamar.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $data = $request->validate([
            'tipe_kamar' => 'required',
            'ukuran'     => 'required',
            'harga'      => 'required|integer',
            'fasilitas'  => 'required',
        ]);

        $kamar->update($data);

        return redirect()->route('kamar.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Kamar $kamar)
    {
        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Data berhasil dihapus');
    }
}