<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahUser = User::count();
        $jumlahKategori = Kategori::count();
        $jumlahBarang = Barang::count();

        $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();
        $pengembalian = Peminjaman::where('status', 'kembali')->count();

        return view('dashboard', compact(
            'jumlahUser',
            'jumlahKategori',
            'jumlahBarang',
            'peminjamanAktif',
            'pengembalian'
        ));
    }
}