<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['barang','user'])->latest()->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('peminjaman.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required'
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak cukup');
        }

        // kurangi stok
        $barang->stok -= $request->jumlah;
        $barang->save();

        Peminjaman::create([
            'user_id' => Auth::id(),
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam'
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil');
    }

    public function updateStatus($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        if ($pinjam->status == 'dipinjam') {
            $pinjam->status = 'kembali';

            // kembalikan stok
            $barang = $pinjam->barang;
            $barang->stok += $pinjam->jumlah;
            $barang->save();
        }

        $pinjam->save();

        return back()->with('success', 'Status berhasil diupdate');
    }
}