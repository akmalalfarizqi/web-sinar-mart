<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\Pemasok;
use App\Models\Penerimaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $penerimaan = Penerimaan::with(['pemasok', 'details.barang', 'pembuat'])
            ->orderByDesc('id')
            ->get();
        $pemasok = Pemasok::orderBy('nama')->get();
        $barang = Barang::where('aktif', 1)->orderBy('nama')->get();

        return view('gudang.penerimaan.index', compact('penerimaan', 'pemasok', 'barang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_faktur' => 'required|string|max:50|unique:penerimaan,no_faktur',
            'pemasok_id' => 'required|exists:pemasok,id',
            'tanggal' => 'required|date',
            'kode_barang' => 'required|exists:barang,kode',
            'jumlah_faktur' => 'required|integer|min:1',
            'jumlah_baik' => 'required|integer|min:0',
            'jumlah_rusak' => 'required|integer|min:0',
            'catatan' => 'nullable|string|max:255',
            'status_bayar' => 'required|in:tunai,utang',
            'jatuh_tempo' => 'nullable|date|required_if:status_bayar,utang',
        ], [
            'no_faktur.unique' => 'Nomor faktur sudah pernah dicatat.',
            'jatuh_tempo.required_if' => 'Tanggal jatuh tempo wajib diisi untuk pembayaran utang dagang.',
        ]);

        if (($validated['jumlah_baik'] + $validated['jumlah_rusak']) !== (int) $validated['jumlah_faktur']) {
            return back()
                ->withErrors(['jumlah_faktur' => 'Jumlah baik + jumlah rusak harus sama dengan jumlah faktur.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated) {
            $penerimaan = Penerimaan::create([
                'no_faktur' => $validated['no_faktur'],
                'pemasok_id' => $validated['pemasok_id'],
                'tanggal' => $validated['tanggal'],
                'status_verifikasi' => 'menunggu',
                'status_bayar' => $validated['status_bayar'],
                'jatuh_tempo' => $validated['status_bayar'] === 'utang' ? $validated['jatuh_tempo'] : null,
                'dibuat_oleh' => Auth::id(),
                'diverifikasi_oleh' => null,
            ]);

            DetailPenerimaan::create([
                'penerimaan_id' => $penerimaan->id,
                'kode_barang' => $validated['kode_barang'],
                'jumlah_faktur' => $validated['jumlah_faktur'],
                'jumlah_baik' => $validated['jumlah_baik'],
                'jumlah_rusak' => $validated['jumlah_rusak'],
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()->route('gudang.penerimaan.index')
            ->with('sukses', 'Penerimaan barang dicatat (status: menunggu verifikasi pemilik; stok jual belum bertambah).');
    }
}