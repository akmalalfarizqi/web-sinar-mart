<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailPenerimaan;
use App\Models\DetailTransaksi;
use App\Models\JejakPerubahan;
use App\Models\Penerimaan;
use App\Models\Retur;
use App\Models\Shift;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemilikController extends Controller
{
    public function dashboard()
    {
        $hariIni = date('Y-m-d');
        $trxHariIni = Transaksi::whereDate('waktu', $hariIni)->where('status', 'lunas');

        $penjualanHariIni = (clone $trxHariIni)->sum('total');
        $jumlahTransaksi = (clone $trxHariIni)->count();

        $labaKotor = DetailTransaksi::join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->whereDate('transaksi.waktu', $hariIni)
            ->where('transaksi.status', 'lunas')
            ->selectRaw('COALESCE(SUM((detail_transaksi.harga_satuan - detail_transaksi.harga_beli) * detail_transaksi.jumlah), 0) as laba')
            ->value('laba');

        $barangTerlaris = DetailTransaksi::join('barang', 'detail_transaksi.kode_barang', '=', 'barang.kode')
            ->join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->where('transaksi.status', 'lunas')
            ->selectRaw('barang.kode, barang.nama, SUM(detail_transaksi.jumlah) as total_qty')
            ->groupBy('barang.kode', 'barang.nama')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $stokMenipis = Barang::whereColumn('stok', '<=', 'stok_minimum')->where('aktif', 1)->get();
        $menungguVerifikasi = Penerimaan::where('status_verifikasi', 'menunggu')->count();

        $penjualan7Hari = Transaksi::where('status', 'lunas')
            ->where('waktu', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(waktu) as tanggal, SUM(total) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('pemilik.dashboard', compact(
            'penjualanHariIni', 'jumlahTransaksi', 'labaKotor',
            'barangTerlaris', 'stokMenipis', 'menungguVerifikasi',
            'penjualan7Hari'
        ));
    }

    public function verifikasiIndex()
    {
        $penerimaan = Penerimaan::with(['pemasok', 'details.barang', 'pembuat'])
            ->orderByDesc('id')
            ->get();

        $returPemasok = DetailPenerimaan::with(['penerimaan.pemasok', 'barang'])
            ->where('jumlah_rusak', '>', 0)
            ->orderByDesc('id')
            ->get();

        $stokMenipis = Barang::whereColumn('stok', '<=', 'stok_minimum')
            ->where('aktif', 1)
            ->orderBy('stok')
            ->get();

        return view('pemilik.verifikasi', compact('penerimaan', 'returPemasok', 'stokMenipis'));
    }

    public function verifikasiProses(Request $request, $id)
    {
        $setuju = $request->input('aksi') === 'setuju' ? 1 : 0;
        DB::statement('CALL sp_verifikasi_penerimaan(?, ?, ?)', [$id, Auth::id(), $setuju]);

        $pesan = $setuju === 1
            ? 'Penerimaan disetujui. Stok jual bertambah sebesar jumlah baik, barang rusak masuk daftar retur pemasok, dan kebutuhan pengadaan diperbarui.'
            : 'Penerimaan ditolak.';

        return redirect()->route('pemilik.verifikasi.index')->with('sukses', $pesan);
    }

    public function transaksiIndex()
    {
        $transaksi = Transaksi::with(['shift.kasir', 'details.barang'])
            ->orderByDesc('waktu')
            ->get();
        return view('pemilik.transaksi', compact('transaksi'));
    }

    public function tandaiDuplikat(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string|min:5|max:255',
        ], [
            'alasan.required' => 'Alasan penandaan wajib diisi.',
        ]);

        $trx = Transaksi::findOrFail($id);
        if ($trx->status !== 'lunas') {
            return back()->with('galat', 'Transaksi sudah berstatus diduga duplikat.');
        }

        DB::transaction(function () use ($trx, $request) {
            $trx->update(['status' => 'diduga_duplikat']);

            JejakPerubahan::create([
                'waktu' => now(),
                'pengguna_id' => Auth::id(),
                'tabel' => 'transaksi',
                'aksi' => 'TANDAI_DUPLIKAT',
                'nilai_lama' => 'status=lunas',
                'nilai_baru' => 'status=diduga_duplikat',
                'alasan' => $request->alasan,
            ]);
        });

        return back()->with('sukses', 'Transaksi ' . $trx->no_transaksi . ' ditandai diduga duplikat.');
    }

    public function returIndex()
    {
        $retur = Retur::with(['transaksi', 'barang', 'penyetuju'])->orderByDesc('id')->get();
        return view('pemilik.retur', compact('retur'));
    }

    public function returProses(Request $request, $id)
    {
        $retur = Retur::findOrFail($id);
        if ($retur->status !== 'menunggu') {
            return back()->with('galat', 'Retur sudah diproses sebelumnya.');
        }

        $aksi = $request->input('aksi') === 'setuju' ? 'disetujui' : 'ditolak';

        DB::transaction(function () use ($retur, $aksi) {
            $retur->update([
                'status' => $aksi,
                'disetujui_oleh' => Auth::id(),
            ]);

            if ($aksi === 'disetujui') {
                if ((int) $retur->layak_jual === 1) {
                    Barang::where('kode', $retur->kode_barang)->increment('stok', $retur->jumlah);
                    $ket = 'Stok bertambah ' . $retur->jumlah . ' (layak jual)';
                } else {
                    $ket = 'Barang rusak tidak menambah stok; dicatat sebagai kerugian';
                }

                JejakPerubahan::create([
                    'waktu' => now(),
                    'pengguna_id' => Auth::id(),
                    'tabel' => 'retur',
                    'aksi' => 'PERSETUJUAN_RETUR',
                    'nilai_lama' => 'status=menunggu',
                    'nilai_baru' => 'status=disetujui',
                    'alasan' => $retur->no_retur . ' - ' . $ket,
                ]);
            }
        });

        return back()->with('sukses', 'Status retur ' . $retur->no_retur . ' diperbarui menjadi ' . $aksi . '.');
    }

    public function shiftIndex()
    {
        $shifts = Shift::with('kasir')->orderByDesc('waktu_buka')->get()->map(function ($s) {
            $s->total_tunai = Transaksi::where('shift_id', $s->id)->where('metode_bayar', 'tunai')->where('status', 'lunas')->sum('total');
            $s->total_qris = Transaksi::where('shift_id', $s->id)->where('metode_bayar', 'qris')->where('status', 'lunas')->sum('total');
            $s->total_transfer = Transaksi::where('shift_id', $s->id)->where('metode_bayar', 'transfer')->where('status', 'lunas')->sum('total');
            $s->uang_seharusnya = $s->modal_awal + $s->total_tunai;
            return $s;
        });

        return view('pemilik.shift', compact('shifts'));
    }

    public function laporan(Request $request)
    {
        $periode = $request->input('periode', 'semua');
        $trxQuery = Transaksi::where('status', 'lunas');

        if ($periode === 'harian') {
            $trxQuery->whereDate('waktu', date('Y-m-d'));
        } elseif ($periode === 'mingguan') {
            $trxQuery->whereBetween('waktu', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($periode === 'bulanan') {
            $trxQuery->whereMonth('waktu', date('m'))->whereYear('waktu', date('Y'));
        }

        $totalOmzet = (clone $trxQuery)->sum('total');
        $metodeBayar = (clone $trxQuery)
            ->selectRaw('metode_bayar, COUNT(*) as jumlah, SUM(total) as nominal')
            ->groupBy('metode_bayar')
            ->get();

        $labaPerBarang = DetailTransaksi::join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->join('barang', 'detail_transaksi.kode_barang', '=', 'barang.kode')
            ->where('transaksi.status', 'lunas')
            ->when($periode === 'harian', fn ($q) => $q->whereDate('transaksi.waktu', date('Y-m-d')))
            ->when($periode === 'mingguan', fn ($q) => $q->whereBetween('transaksi.waktu', [now()->startOfWeek(), now()->endOfWeek()]))
            ->when($periode === 'bulanan', fn ($q) => $q->whereMonth('transaksi.waktu', date('m'))->whereYear('transaksi.waktu', date('Y')))
            ->selectRaw('barang.kode, barang.nama, SUM(detail_transaksi.jumlah) as qty, SUM(detail_transaksi.harga_satuan * detail_transaksi.jumlah) as omzet, SUM((detail_transaksi.harga_satuan - detail_transaksi.harga_beli) * detail_transaksi.jumlah) as laba_kotor')
            ->groupBy('barang.kode', 'barang.nama')
            ->orderByDesc('laba_kotor')
            ->get();

        return view('pemilik.laporan', compact('periode', 'totalOmzet', 'metodeBayar', 'labaPerBarang'));
    }

    public function utangIndex()
    {
        $penerimaan = Penerimaan::with(['pemasok', 'details.barang'])->orderByDesc('id')->get();
        return view('pemilik.utang', compact('penerimaan'));
    }

    public function lunasiUtang($id)
    {
        $pn = Penerimaan::findOrFail($id);
        if ($pn->status_bayar !== 'utang') {
            return back()->with('galat', 'Faktur ini sudah berstatus lunas/tunai.');
        }

        DB::transaction(function () use ($pn) {
            $pn->update(['status_bayar' => 'tunai']);

            JejakPerubahan::create([
                'waktu' => now(),
                'pengguna_id' => Auth::id(),
                'tabel' => 'penerimaan',
                'aksi' => 'PELUNASAN_UTANG',
                'nilai_lama' => 'status_bayar=utang',
                'nilai_baru' => 'status_bayar=tunai',
                'alasan' => 'Pelunasan faktur ' . $pn->no_faktur,
            ]);
        });

        return back()->with('sukses', 'Status pembayaran faktur ' . $pn->no_faktur . ' berhasil diubah menjadi lunas.');
    }

    public function jejakIndex()
    {
        $jejak = JejakPerubahan::with('pengguna')->orderByDesc('waktu')->get();
        return view('pemilik.jejak', compact('jejak'));
    }
}