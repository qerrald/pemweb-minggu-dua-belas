<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // Menampilkan halaman utama dan daftar pegawai
    public function index()
    {
        $employees = Pegawai::all();

        return view('home', [
            'employees' => $employees
        ]);
    }

    // Menyimpan data pegawai baru ke database
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'posisi' => 'required|string|max:100',
            'gaji' => 'required|integer|min:0'
        ]);

        Pegawai::create($validated);

        return redirect('/')
            ->with('status', 'Data berhasil ditambahkan');
    }

    // Menampilkan halaman form tambah pegawai
    public function createView()
    {
        return view('create');
    }
}