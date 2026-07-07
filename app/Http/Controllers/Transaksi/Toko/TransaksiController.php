<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use App\Models\Produk;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ✅ Tambah with produk
        $transaksi = Transaksi::with(['pelanggan', 'produk'])->get();

        return view('transaksi.index', compact('transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $produk = Produk::orderBy('nama_produk')->get();

        return view('transaksi.create', compact('pelanggan', 'produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'id_produk'    => 'required|exists:produk,id_produk', // ✅ validasi id_produk
            'jumlah'       => 'required|numeric|min:1',
            'status'       => 'required',
        ]);

        // ✅ Ambil data produk otomatis dari database
        $produk = Produk::findOrFail($request->id_produk);

        Transaksi::create([
            'id_pelanggan' => $request->id_pelanggan,
            'id_produk'    => $request->id_produk,       // ✅ simpan id_produk
            'nama_produk'  => $produk->nama_produk,      // ✅ otomatis dari produk
            'jumlah'       => $request->jumlah,
            'harga_satuan' => $produk->harga,            // ✅ otomatis dari produk
            'total_harga'  => $request->jumlah * $produk->harga, // ✅ otomatis hitung
            'status'       => $request->status,
        ]);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // ✅ Tambah with produk
        $transaksi = Transaksi::with(['pelanggan', 'produk'])->findOrFail($id);

        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $produk    = Produk::orderBy('nama_produk')->get(); // ✅ tambah produk

        return view('transaksi.edit', compact('transaksi', 'pelanggan', 'produk')); // ✅
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'id_produk'    => 'required|exists:produk,id_produk', // ✅
            'jumlah'       => 'required|numeric|min:1',
            'status'       => 'required',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        // ✅ Ambil data produk otomatis dari database
        $produk = Produk::findOrFail($request->id_produk);

        $transaksi->update([
            'id_pelanggan' => $request->id_pelanggan,
            'id_produk'    => $request->id_produk,            // ✅
            'nama_produk'  => $produk->nama_produk,           // ✅ otomatis dari produk
            'jumlah'       => $request->jumlah,
            'harga_satuan' => $produk->harga,                 // ✅ otomatis dari produk
            'total_harga'  => $request->jumlah * $produk->harga, // ✅ otomatis hitung
            'status'       => $request->status,
        ]);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil dihapus.');
    }
}