<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\Retur;
use App\Models\Shift;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    private function shiftAktif()
    {
        return Shift::where('kasir_id', Auth::id())
            ->whereNull('waktu_tutup')
            ->where('terkunci', 0)
            ->first();
    }

    public function transaksi()
    {
        $shift = $this->shiftAktif();
        $barang = Barang::where('aktif', 1)->orderBy('nama')->get();
        $keranjang = session('keranjang', []);

        $subtotal = collect($keranjang)->sum(fn ($item) => $item['harga'] * $item['qty']);
        $diskon = $subtotal > 100000 ? round($subtotal * 0.05, 2) : 0;
        $total = $subtotal - $diskon;

        return view('kasir.transaksi', compact('shift', 'barang', 'keranjang', 'subtotal', 'diskon', 'total'));
    }

    public function tambahKeranjang(Request $request)
    {
        if (!$this->shiftAktif()) {
            return redirect()->route('kasir.shift.index')->with('galat', 'Buka shift terlebih dahulu sebelum melakukan transaksi.');
        }

        $request->validate([
            'kode_barang' => 'required|exists:barang,kode',
            'qty' => 'required|integer|min:1',
        ]);

        $barang = Barang::where('kode', $request->kode_barang)->where('aktif', 1)->firstOrFail();
        $keranjang = session('keranjang', []);
        $qtyBaru = ($keranjang[$barang->kode]['qty'] ?? 0) + (int) $request->qty;

        if ($qtyBaru > $barang->stok) {
            return back()->with('galat', 'Jumlah melebihi stok yang tersedia (Stok ' . $barang->nama . ': ' . $barang->stok . ').');
        }

        $keranjang[$barang->kode] = [
            'kode' => $barang->kode,
            'nama' => $barang->nama,
            'harga' => (float) $barang->harga_jual,
            'harga_beli' => (float) $barang->harga_beli,
            'qty' => $qtyBaru,
        ];

        session(['keranjang' => $keranjang]);
        return back()->with('sukses', $barang->nama . ' ditambahkan ke keranjang.');
    }

    public function ubahKeranjang(Request $request, $kode)
    {
        $request->validate(['qty' => 'required|integer|min:1']);
        $barang = Barang::findOrFail($kode);
        $keranjang = session('keranjang', []);

        if ((int) $request->qty > $barang->stok) {
            return back()->with('galat', 'Jumlah melebihi stok yang tersedia (Stok ' . $barang->nama . ': ' . $barang->stok . ').');
        }

        if (isset($keranjang[$kode])) {
            $keranjang[$kode]['qty'] = (int) $request->qty;
            session(['keranjang' => $keranjang]);
        }

        return back();
    }

    public function hapusKeranjang($kode)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$kode]);
        session(['keranjang' => $keranjang]);
        return back();
    }

    public function bayar(Request $request)
    {
        $shift = $this->shiftAktif();
        if (!$shift) {
            return redirect()->route('kasir.shift.index')->with('galat', 'Shift belum dibuka.');
        }

        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return back()->with('galat', 'Keranjang transaksi masih kosong.');
        }

        $request->validate([
            'metode_bayar' => 'required|in:tunai,qris,transfer',
            'nominal_bayar' => 'nullable|numeric|min:0',
            'referensi' => 'nullable|string|max:80',
        ]);

        $subtotal = collect($keranjang)->sum(fn ($item) => $item['harga'] * $item['qty']);
        $diskon = $subtotal > 100000 ? round($subtotal * 0.05, 2) : 0;
        $total = $subtotal - $diskon;

        $metode = $request->metode_bayar;
        $nominalBayar = $metode === 'tunai' ? (float) $request->nominal_bayar : $total;

        if ($metode === 'tunai' && $nominalBayar < $total) {
            return back()->with('galat', 'Pembayaran tunai kurang dari total belanja (Total: Rp' . number_format($total, 0, ',', '.') . ').');
        }

        foreach ($keranjang as $item) {
            $stokSaatIni = Barang::where('kode', $item['kode'])->value('stok');
            if ($stokSaatIni < $item['qty']) {
                return back()->with('galat', 'Jumlah melebihi stok yang tersedia untuk ' . $item['nama'] . '.');
            }
        }

        $kembalian = $metode === 'tunai' ? ($nominalBayar - $total) : 0;
        $waktu = now();
        $tglStr = $waktu->format('Ymd');

        $trxId = DB::transaction(function () use ($shift, $waktu, $tglStr, $subtotal, $diskon, $total, $metode, $nominalBayar, $kembalian, $keranjang, $request) {
            $prefix = 'TRX-' . $tglStr . '-';
            $lastNo = Transaksi::where('no_transaksi', 'like', $prefix . '%')
                ->orderByDesc('no_transaksi')
                ->value('no_transaksi');
            $urutan = $lastNo ? ((int) substr($lastNo, -4)) + 1 : 1;
            $noTrx = $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
            $kunci = $request->filled('referensi') ? $request->referensi : 'WEB-' . $noTrx . '-' . uniqid();

            $trx = Transaksi::create([
                'no_transaksi' => $noTrx,
                'kunci_idempoten' => $kunci,
                'shift_id' => $shift->id,
                'waktu' => $waktu,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'total' => $total,
                'metode_bayar' => $metode,
                'nominal_bayar' => $nominalBayar,
                'kembalian' => $kembalian,
                'status' => 'lunas',
            ]);

            foreach ($keranjang as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $trx->id,
                    'kode_barang' => $item['kode'],
                    'jumlah' => $item['qty'],
                    'harga_satuan' => $item['harga'],
                    'harga_beli' => $item['harga_beli'],
                ]);
            }

            return $trx->id;
        });

        session()->forget('keranjang');
        return redirect()->route('kasir.struk', $trxId)->with('sukses', 'Pembayaran berhasil.');
    }

    public function struk($id)
    {
        $transaksi = Transaksi::with(['shift.kasir', 'details.barang'])->findOrFail($id);
        return view('kasir.struk', compact('transaksi'));
    }

    public function shift()
    {
        $shiftAktif = $this->shiftAktif();
        $riwayatShift = Shift::where('kasir_id', Auth::id())->orderByDesc('waktu_buka')->get();

        $ringkasanAktif = null;
        if ($shiftAktif) {
            $tunai = Transaksi::where('shift_id', $shiftAktif->id)->where('metode_bayar', 'tunai')->where('status', 'lunas')->sum('total');
            $qris = Transaksi::where('shift_id', $shiftAktif->id)->where('metode_bayar', 'qris')->where('status', 'lunas')->sum('total');
            $transfer = Transaksi::where('shift_id', $shiftAktif->id)->where('metode_bayar', 'transfer')->where('status', 'lunas')->sum('total');
            $ringkasanAktif = [
                'tunai' => $tunai,
                'qris' => $qris,
                'transfer' => $transfer,
                'seharusnya' => $shiftAktif->modal_awal + $tunai,
            ];
        }

        return view('kasir.shift', compact('shiftAktif', 'ringkasanAktif', 'riwayatShift'));
    }

    public function bukaShift(Request $request)
    {
        if ($this->shiftAktif()) {
            return back()->with('galat', 'Shift masih terbuka. Satu kasir hanya boleh memiliki satu shift terbuka pada satu waktu.');
        }

        $request->validate(['modal_awal' => 'required|numeric|min:0']);

        Shift::create([
            'kasir_id' => Auth::id(),
            'waktu_buka' => now(),
            'modal_awal' => $request->modal_awal,
            'terkunci' => 0,
        ]);

        return back()->with('sukses', 'Shift kasir berhasil dibuka.');
    }

    public function tutupShift(Request $request)
    {
        $shift = $this->shiftAktif();
        if (!$shift) {
            return back()->with('galat', 'Tidak ada shift terbuka untuk ditutup.');
        }

        $request->validate([
            'uang_fisik' => 'required|numeric|min:0',
            'catatan_klarifikasi' => 'nullable|string|max:255',
        ]);

        DB::statement('CALL sp_tutup_shift(?, ?, ?)', [$shift->id, $request->uang_fisik, now()]);

        if ($request->filled('catatan_klarifikasi')) {
            $shift->update(['catatan_klarifikasi' => $request->catatan_klarifikasi]);
        }

        return back()->with('sukses', 'Shift berhasil ditutup dan dikunci.');
    }

    public function retur()
    {
        $retur = Retur::with(['transaksi', 'barang'])->orderByDesc('id')->get();
        return view('kasir.retur', compact('retur'));
    }

    public function simpanRetur(Request $request)
    {
        $validated = $request->validate([
            'no_transaksi' => 'required|string',
            'kode_barang' => 'required|exists:barang,kode',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required|string|max:255',
            'tindakan' => 'required|in:uang_kembali,tukar_barang',
            'layak_jual' => 'required|in:0,1',
        ]);

        $trx = Transaksi::where('no_transaksi', $validated['no_transaksi'])->first();
        if (!$trx) {
            return back()->withErrors(['no_transaksi' => 'Nomor transaksi tidak ditemukan atau struk tidak sah.'])->withInput();
        }

        $selisihHari = Carbon::parse($trx->waktu)->startOfDay()->diffInDays(now()->startOfDay());
        if ($selisihHari > 2) {
            return back()->withErrors(['no_transaksi' => 'Retur ditolak: batas pengajuan retur maksimal 2 hari setelah pembelian.'])->withInput();
        }

        $prefixRetur = 'RTR-' . date('Ymd') . '-';
        $lastNoRetur = Retur::where('no_retur', 'like', $prefixRetur . '%')
            ->orderByDesc('no_retur')
            ->value('no_retur');
        $urutan = $lastNoRetur ? ((int) substr($lastNoRetur, -4)) + 1 : 1;
        $noRetur = $prefixRetur . str_pad($urutan, 4, '0', STR_PAD_LEFT);

        Retur::create([
            'no_retur' => $noRetur,
            'transaksi_id' => $trx->id,
            'kode_barang' => $validated['kode_barang'],
            'jumlah' => $validated['jumlah'],
            'alasan' => $validated['alasan'],
            'tindakan' => $validated['tindakan'],
            'layak_jual' => (int) $validated['layak_jual'],
            'status' => 'menunggu',
            'disetujui_oleh' => null,
        ]);

        return back()->with('sukses', 'Pengajuan retur ' . $noRetur . ' berhasil dicatat (menunggu persetujuan Pemilik).');
    }
}