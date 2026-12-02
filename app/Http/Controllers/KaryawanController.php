<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // Menampilkan data karyawan
    public function index()
    {
        $karyawans = Karyawan::all();

        return view('karyawan.index', compact('karyawans'));
    }

    // Menyimpan data karyawan
   
public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'jurusan' => 'required',
        'alamat' => 'required'
    ]);

    Karyawan::create([
        'nama' => $request->nama,
        'jurusan' => $request->jurusan,
        'alamat' => $request->alamat
    ]);

    return redirect()->route('karyawan.index')
        ->with('success', 'Data berhasil disimpan!');
}


    // Menghapus data karyawan
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan berhasil dihapus');
    }
}
