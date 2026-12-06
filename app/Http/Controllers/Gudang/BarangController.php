<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::orderBy('kode')->get();
        return view('gudang.barang.index', compact('barang'));
    }

    public function stokMenipis()
    {
        $barang = Barang::whereColumn('stok', '<=', 'stok_minimum')
            ->where('aktif', 1)
            ->orderBy('stok')
            ->get();

        return view('gudang.barang.stok_menipis', compact('barang'));
    }

    public function create()
    {
        return view('gudang.barang.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:20|unique:barang,kode',
            'nama' => 'required|string|max:100|unique:barang,nama',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|string|max:20',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ], [
            'kode.unique' => 'Kode barcode sudah digunakan.',
            'nama.unique' => 'Nama barang sudah terdaftar.',
            'harga_beli.min' => 'Harga beli tidak boleh bernilai negatif.',
            'harga_jual.min' => 'Harga jual tidak boleh bernilai negatif.',
            'stok.min' => 'Stok awal tidak boleh bernilai negatif.',
            'stok_minimum.min' => 'Stok minimum tidak boleh bernilai negatif.',
        ]);

        if ($validated['harga_jual'] < $validated['harga_beli'] && Auth::user()->peran !== 'pemilik') {
            return back()
                ->withErrors(['harga_jual' => 'Harga jual tidak boleh lebih rendah dari harga beli tanpa otorisasi pemilik.'])
                ->withInput();
        }

        $validated['aktif'] = 1;
        Barang::create($validated);

        return redirect()->route('gudang.barang.index')
            ->with('sukses', 'Barang baru berhasil disimpan.');
    }

    public function edit($kode)
    {
        $barang = Barang::findOrFail($kode);
        return view('gudang.barang.form', compact('barang'));
    }

    public function update(Request $request, $kode)
    {
        $barang = Barang::findOrFail($kode);

        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:barang,nama,' . $kode . ',kode',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|string|max:20',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ], [
            'nama.unique' => 'Nama barang sudah terdaftar.',
            'harga_beli.min' => 'Harga beli tidak boleh bernilai negatif.',
            'harga_jual.min' => 'Harga jual tidak boleh bernilai negatif.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
            'stok_minimum.min' => 'Stok minimum tidak boleh bernilai negatif.',
        ]);

        if ($validated['harga_jual'] < $validated['harga_beli'] && Auth::user()->peran !== 'pemilik') {
            return back()
                ->withErrors(['harga_jual' => 'Harga jual tidak boleh lebih rendah dari harga beli tanpa otorisasi pemilik.'])
                ->withInput();
        }

        DB::statement('SET @pengguna_id = ?, @alasan_ubah = ?', [
            Auth::id(),
            $request->input('alasan_ubah', 'Pembaruan data barang'),
        ]);

        $barang->update($validated);

        return redirect()->route('gudang.barang.index')
            ->with('sukses', 'Data barang berhasil diperbarui.');
    }

    public function nonaktifkan($kode)
    {
        $barang = Barang::findOrFail($kode);
        $statusBaru = $barang->aktif ? 0 : 1;
        $barang->update(['aktif' => $statusBaru]);

        $pesan = $statusBaru === 0
            ? 'Barang berhasil dinonaktifkan (soft delete).'
            : 'Barang berhasil diaktifkan kembali.';

        return redirect()->route('gudang.barang.index')->with('sukses', $pesan);
    }
}