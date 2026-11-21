<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;

class StaffController extends Controller
{
    // Menampilkan semua data staff
    public function index()
    {
        $staff = Staff::all();
        return view('staff.index', compact('staff'));
    }

    // Menampilkan form tambah staff
    public function create()
    {
        return view('staff.create');
    }

    // Menyimpan data staff baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'hp' => 'required',
            'area' => 'required',
            'tugas' => 'required'
        ]);

        Staff::create($request->only([
            'nama', 'hp', 'area', 'tugas'
        ]));

        return redirect('/')->with('success', 'Data staff berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        return view('staff.edit', compact('staff'));
    }

    // Memperbarui data staff
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'hp' => 'required',
            'area' => 'required',
            'tugas' => 'required'
        ]);

        $staff = Staff::findOrFail($id);

        $staff->update($request->only([
            'nama', 'hp', 'area', 'tugas'
        ]));

        return redirect('/')->with('success', 'Data staff berhasil diperbarui!');
    }

    // Menghapus data staff
    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();

        return redirect('/')->with('success', 'Data staff berhasil dihapus!');
    }
}
