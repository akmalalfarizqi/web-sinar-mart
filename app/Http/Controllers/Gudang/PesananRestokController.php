<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Pemasok;
use App\Models\PesananRestok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananRestokController extends Controller
{
    public function index()
    {
        $pesanan = PesananRestok::with(['pemasok', 'barang', 'pembuat'])
            ->orderByDesc('id')
            ->get();
        $pemasok = Pemasok::orderBy('nama')->get();
        $barang = Barang::where('aktif', 1)->orderBy('nama')->get();

        return view('gudang.pesanan.index', compact('pesanan', 'pemasok', 'barang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pemasok_id' => 'required|exists:pemasok,id',
            'kode_barang' => 'required|exists:barang,kode',
            'jumlah_pesanan' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string|max:255',
        ]);

        $tglPrefix = date('Ymd', strtotime($validated['tanggal']));
        $urutan = PesananRestok::whereDate('tanggal', $validated['tanggal'])->count() + 1;
        $noPo = 'PO-' . $tglPrefix . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

        PesananRestok::create([
            'no_po' => $noPo,
            'pemasok_id' => $validated['pemasok_id'],
            'kode_barang' => $validated['kode_barang'],
            'jumlah_pesanan' => $validated['jumlah_pesanan'],
            'tanggal' => $validated['tanggal'],
            'status' => 'menunggu_penerimaan',
            'dibuat_oleh' => Auth::id(),
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('gudang.pesanan.index')
            ->with('sukses', 'Pesanan restok berhasil diterbitkan dengan nomor ' . $noPo . '.');
    }
}