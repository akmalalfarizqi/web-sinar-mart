<?php

namespace App\Http\Controllers\Pemasok;

use App\Http\Controllers\Controller;
use App\Models\Penerimaan;
use App\Models\PesananRestok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalPemasokController extends Controller
{
    public function pesanan()
    {
        $pemasokId = Auth::user()->pemasok_id;
        $pesanan = PesananRestok::with(['barang', 'pembuat'])
            ->where('pemasok_id', $pemasokId)
            ->orderByDesc('id')
            ->get();

        return view('pemasok.pesanan', compact('pesanan'));
    }

    public function konfirmasiPengiriman(Request $request, $id)
    {
        $request->validate([
            'no_faktur_kirim' => 'required|string|max:50',
        ]);

        $po = PesananRestok::findOrFail($id);
        if ((int) $po->pemasok_id !== (int) Auth::user()->pemasok_id) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini.');
        }

        $po->update([
            'catatan' => trim(($po->catatan ? $po->catatan . ' | ' : '') . 'Dikirim Pemasok - Faktur: ' . $request->no_faktur_kirim),
        ]);

        return back()->with('sukses', 'Konfirmasi pengiriman untuk ' . $po->no_po . ' berhasil dicatat.');
    }

    public function penerimaan()
    {
        $pemasokId = Auth::user()->pemasok_id;
        $penerimaan = Penerimaan::with(['details.barang'])
            ->where('pemasok_id', $pemasokId)
            ->orderByDesc('id')
            ->get();

        return view('pemasok.penerimaan', compact('penerimaan'));
    }

    public function pembayaran()
    {
        $pemasokId = Auth::user()->pemasok_id;
        $pembayaran = Penerimaan::where('pemasok_id', $pemasokId)
            ->orderByDesc('id')
            ->get();

        return view('pemasok.pembayaran', compact('pembayaran'));
    }
}