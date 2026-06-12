<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Peminjaman::with(['user', 'barang'])
            ->where('status', 'kembali')
            ->latest()
            ->get();

        return view('pengembalian.index', compact('pengembalian'));
    }
}