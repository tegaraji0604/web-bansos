<?php

namespace App\Http\Controllers;

use App\Models\PenerimaBansos;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // ================================
    // Dashboard
    // ================================
public function index()
{
    return view('admin.dashboard', [
        'total' => PenerimaBansos::count(),
        'tersalurkan' => PenerimaBansos::where('status', 'tersalurkan')->count(),
        'belum_tersalurkan' => PenerimaBansos::where('status', 'belum_tersalurkan')->count(),
    ]);
}


    // ================================
    // List Penerima
    // ================================
    public function list()
    {
        $data = PenerimaBansos::orderBy('created_at', 'desc')->paginate(15);

        // Untuk dropdown filter
        $kecamatan = PenerimaBansos::select('kecamatan')->distinct()->pluck('kecamatan');
        $desa = PenerimaBansos::select('desa')->distinct()->pluck('desa');

        return view('admin.penerima.index', compact('data', 'kecamatan', 'desa'));
    }

    // ================================
    // Create
    // ================================
    public function create()
    {
        $kecamatanList = PenerimaBansos::select('kecamatan')->distinct()->orderBy('kecamatan')->pluck('kecamatan');
        return view('admin.penerima.create', compact('kecamatanList'));
    }

    // ================================
    // Store
    // ================================
    public function store(Request $req)
    {
        $req->validate([
            'nik' => 'required',
            'nama' => 'required',
            'kecamatan' => 'required',
            'desa' => 'required',
            'jenis_bantuan' => 'required',
            'status' => 'required',
        ]);

        PenerimaBansos::create($req->only([
            'nik', 'nama', 'kecamatan', 'desa', 'jenis_bantuan', 'status'
        ]));

        return redirect()->route('admin.penerima.list')->with('success', 'Data berhasil ditambahkan');
    }

    // ================================
    // Edit
    // ================================
    public function edit($id)
    {
        $item = PenerimaBansos::findOrFail($id);

        $kecamatanList = PenerimaBansos::select('kecamatan')->distinct()->orderBy('kecamatan')->pluck('kecamatan');

        return view('admin.penerima.edit', compact('item', 'kecamatanList'));
    }

    // ================================
    // Update
    // ================================
    public function update(Request $req, $id)
    {
        $req->validate([
            'nik' => 'required',
            'nama' => 'required',
            'kecamatan' => 'required',
            'desa' => 'required',
            'jenis_bantuan' => 'required',
            'status' => 'required',
        ]);

        $item = PenerimaBansos::findOrFail($id);

        $item->update($req->only([
            'nik', 'nama', 'kecamatan', 'desa', 'jenis_bantuan', 'status'
        ]));

        return redirect()->route('admin.penerima.list')->with('success', 'Data berhasil diperbarui');
    }

    // ================================
    // Delete
    // ================================
    public function delete($id)
    {
        PenerimaBansos::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }

    // ================================
    // Search
    // ================================
    public function search(Request $req)
    {
        $keyword = $req->q; // DISAMAKAN DENGAN index.blade.php

        $data = PenerimaBansos::where('nama', 'LIKE', "%$keyword%")
            ->orWhere('nik', 'LIKE', "%$keyword%")
            ->paginate(15);

        // ambil dropdown lagi
        $kecamatan = PenerimaBansos::select('kecamatan')->distinct()->pluck('kecamatan');
        $desa = PenerimaBansos::select('desa')->distinct()->pluck('desa');

        return view('admin.penerima.index', compact('data', 'kecamatan', 'desa'));
    }

    // ================================
    // FILTER
    // ================================
    public function filter(Request $request)
    {
        $query = PenerimaBansos::query();

        if ($request->nik) {
            $query->where('nik', 'LIKE', "%{$request->nik}%");
        }

        if ($request->nama) {
            $query->where('nama', 'LIKE', "%{$request->nama}%");
        }

        if ($request->kecamatan) {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->desa) {
            $query->where('desa', $request->desa);
        }

        if ($request->jenis_bantuan) {
            $query->where('jenis_bantuan', $request->jenis_bantuan);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $data = $query->get();

        // dropdown tetap terisi
        $kecamatan = PenerimaBansos::select('kecamatan')->distinct()->pluck('kecamatan');
        $desa = PenerimaBansos::select('desa')->distinct()->pluck('desa');

        return view('admin.penerima.index', compact('data', 'kecamatan', 'desa'));
    }

    // ================================
    // EXPORT PDF
    // ================================
    public function exportWeekly()
    {
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        $data = PenerimaBansos::whereBetween('created_at', [$weekStart, $weekEnd])->get();

        $pdf = Pdf::loadView('admin.report_weekly', compact('data'))->setPaper('A4', 'portrait');

        return $pdf->download('laporan-mingguan.pdf');
    }

    public function exportMonthly()
    {
        $month = Carbon::now()->month;

        $data = PenerimaBansos::whereMonth('created_at', $month)->get();

        $pdf = Pdf::loadView('admin.report_monthly', compact('data'))->setPaper('A4', 'portrait');

        return $pdf->download('laporan-bulanan.pdf');
    }
}
