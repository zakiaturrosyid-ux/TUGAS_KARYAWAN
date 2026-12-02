<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class BukuController extends Controller
{
    public function index()
    {
        return Inertia::render('Welcome');
    }

    public function tampil()
    {
        $bukus = [
            ['judul' => 'Laskar Pelangi', 'pengarang' => 'Andrea Hirata'],
            ['judul' => 'Bumi', 'pengarang' => 'Tere Liye'],
            ['judul' => 'Negeri 5 Menara', 'pengarang' => 'Ahmad Fuadi'],
            ['judul' => 'Perahu Kertas', 'pengarang' => 'Dee Lestari'],
            ['judul' => 'Pulang', 'pengarang' => 'Tere Liye'],
        ];

        return view('buku')->with('bukus', $bukus);
    }
}
