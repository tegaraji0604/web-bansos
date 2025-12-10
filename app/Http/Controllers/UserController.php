<?php

namespace App\Http\Controllers;

use App\Models\PenerimaBansos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function index()
    {
        return view('user.home', [
            'total' => PenerimaBansos::count(),
            'tersalurkan' => PenerimaBansos::where('status', 'tersalurkan')->count(),
            'belum' => PenerimaBansos::where('status', 'belum_tersalurkan')->count(),
        ]);
    }

    /**
     * Menampilkan data rekapitulasi. Menangani filter dan pencarian.
     */
    public function dataPenerima(Request $request)
    {
        $kecamatanList = PenerimaBansos::select('kecamatan')->distinct()->orderBy('kecamatan')->pluck('kecamatan');
        $desaList = PenerimaBansos::select('desa')->distinct()->orderBy('desa')->pluck('desa');
        $jenisBantuanList = PenerimaBansos::select('jenis_bantuan')->distinct()->orderBy('jenis_bantuan')->pluck('jenis_bantuan');

        $query = PenerimaBansos::select(
            'kecamatan',
            'desa',
            DB::raw("SUM(CASE WHEN status = 'tersalurkan' THEN 1 ELSE 0 END) AS tersalurkan"),
            DB::raw("SUM(CASE WHEN status = 'belum_tersalurkan' THEN 1 ELSE 0 END) AS belum"),
            DB::raw("COUNT(*) AS total")
        )
        ->groupBy('kecamatan', 'desa')
        ->orderBy('kecamatan');

        // PERBAIKAN: Menggunakan LIKE untuk pencarian 'kecamatan' (dari search bar)
        if ($request->filled('kecamatan')) {
            // Karena search bar dan filter modal menggunakan nama input 'kecamatan', 
            // kita asumsikan jika ada nilai 'kecamatan', itu adalah hasil pencarian/filter.
            // Menggunakan LIKE akan memungkinkan pencarian parsial.
            $query->where('kecamatan', 'LIKE', "%{$request->kecamatan}%");
        }

        if ($request->filled('desa')) {
            $query->where('desa', $request->desa);
        }

        if ($request->filled('jenis_bantuan')) {
            $query->where('jenis_bantuan', $request->jenis_bantuan);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rekap = $query->paginate(10);

        return view('user.rekap', compact(
            'rekap',
            'kecamatanList',
            'desaList',
            'jenisBantuanList'
        ));
    }


    /**
     * FUNGSI search DIHAPUS karena logikanya sudah dipindahkan ke dataPenerima.
     * Route 'user.search' sekarang mengarah ke dataPenerima.
     */


    public function exportPdf(Request $request)
    {
        $query = PenerimaBansos::select(
            'kecamatan',
            'desa',
            'jenis_bantuan',
            DB::raw("SUM(CASE WHEN status = 'tersalurkan' THEN 1 ELSE 0 END) AS tersalurkan"),
            DB::raw("SUM(CASE WHEN status = 'belum_tersalurkan' THEN 1 ELSE 0 END) AS belum"),
            DB::raw("COUNT(*) AS total")
        )
        ->groupBy('kecamatan', 'desa', 'jenis_bantuan')
        ->orderBy('kecamatan');

        // Menggunakan logika filter yang sama untuk ekspor PDF
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->filled('desa')) {
            $query->where('desa', $request->desa);
        }

        if ($request->filled('jenis_bantuan')) {
            $query->where('jenis_bantuan', $request->jenis_bantuan);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('user.user_rekap', compact('data'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('laporan-penerima-bansos.pdf');
    }
    
    /**
     * Menampilkan detail daftar penerima bansos (dengan NIK & Nama disensor).
     */
    public function showDetailPenerima(Request $request)
    {
        // Ambil parameter dari URL
        $kecamatan = $request->query('kecamatan');
        $desa = $request->query('desa');

        // Query data penerima dari database
        $penerimaData = PenerimaBansos::where('kecamatan', $kecamatan)
            ->where('desa', $desa)
            // Pilih kolom yang dibutuhkan (NIK, Nama, dll)
            ->select('nik', 'nama', 'kecamatan', 'desa', 'jenis_bantuan', 'status')
            ->paginate(15); 
        
        // Cek jika data tidak ada, kembali ke halaman rekap (opsional, untuk UX)
        if ($penerimaData->isEmpty() && ($kecamatan || $desa)) {
            return redirect()->route('user.data')->with('error', 'Data penerima tidak ditemukan untuk lokasi tersebut.');
        }

        // =======================================================
        // SENSOR NIK dan NAMA untuk User
        // =======================================================
        
        $penerimaData->getCollection()->transform(function ($item) {
            // Masking NIK: Ganti seluruh NIK dengan bintang (*)
            $item->nik = str_repeat('*', strlen($item->nik));
            
            // Masking NAMA: Biarkan kata pertama terlihat, lalu ganti sisanya dengan bintang
            $nameParts = explode(' ', $item->nama);
            $maskedName = $nameParts[0]; // Biarkan kata pertama
            
            for ($i = 1; $i < count($nameParts); $i++) {
                // Tambahkan sensor untuk sisa kata
                $maskedName .= ' ' . str_repeat('*', strlen($nameParts[$i])); 
            }
            
            $item->nama = $maskedName;

            return $item;
        });

        // =======================================================

        // Kirim data ke view baru
        return view('user.detail_penerima', compact('penerimaData', 'kecamatan', 'desa'));
    }
}