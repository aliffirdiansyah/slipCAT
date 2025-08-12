<?php

namespace App\Http\Controllers;

use App\Imports\PayrollImport;
use App\Models\Payroll;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use DB;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use OwenIt\Auditing\Models\Audit;

class payrollController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:all-akses|admin-akses|demo-akses')->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
{
    $query = Payroll::with([
    'user' => function ($q) {
        $q->withTrashed(); // supaya user soft delete tetap muncul
    }
]);
    // Filter berdasarkan bulan-tahun dari input <input type="month">
    if ($request->filled('tanggal')) {
        $tanggal = Carbon::parse($request->tanggal);
        $query->whereMonth('periode', $tanggal->month)
              ->whereYear('periode', $tanggal->year);
    }

    // Filter berdasarkan kata kunci pencarian (idKaryawan atau nama user)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('idKaryawan', 'like', "%$search%")
              ->orWhereHas('user', function ($q2) use ($search) {
                  $q2->withTrashed()
                     ->where('name', 'like', "%$search%");
              });
        });
    }

    // Filter berdasarkan daerah
    if ($request->filled('daerah')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->withTrashed()
              ->where('daerah', $request->daerah);
        });
    }


$logs = Audit::where('auditable_type', Payroll::class)
    ->with([
        'user' => fn($q) => $q->withTrashed(),
        'auditable' => fn($q) => $q->withTrashed()
    ])
    ->when($request->filled('payroll'), function ($q) use ($request) {
        $search = $request->payroll;

        $q->where(function ($sub) use ($search) {
    // Cari berdasarkan kode payroll
    $sub->whereHasMorph(
        'auditable',
        [Payroll::class],
        function ($q2) use ($search) {
            $q2->withTrashed()
               ->where('kodePayroll', 'like', "%$search%");
        }
    )
    // Cari berdasarkan nama karyawan dari Payroll
    ->orWhereHasMorph(
        'auditable',
        [Payroll::class],
        function ($q2) use ($search) {
            $q2->withTrashed()
               ->whereHas('user', function ($q3) use ($search) {
                   $q3->withTrashed()
                      ->where('name', 'like', "%$search%");
               });
        }
    );
});

    })
    ->latest()
    ->paginate(10, ['*'], 'audit_page')
    ->withQueryString();

    // Hasil payroll dengan filter yang sudah diterapkan
    $payrolls = $query->latest()
        ->paginate(10, ['*'], 'payroll_page')
        ->withQueryString();

    // Ambil daftar daerah untuk filter
    $daerahList = User::whereIn('jabatan', ['AMT 1', 'AMT 2'])
        ->select('daerah')
        ->distinct()
        ->orderBy('daerah')
        ->pluck('daerah');

    return view('payrolls.index', compact('logs', 'payrolls', 'daerahList'))
        ->with('i', ($payrolls->currentPage() - 1) * $payrolls->perPage());
}


    public function show(Payroll $payroll)
    {
        return view('payrolls.show', compact('payroll'));
    }

    public function edit(Payroll $payroll)
    {
        return view('payrolls.edit', compact('payroll'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $payroll->update($request->all());

        return redirect()->route('payrolls.index')->with('Success', 'Payroll Updated Successfully');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();

        return redirect()->route('payrolls.index')->with('Success', 'Payroll Deleted Successfully');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new PayrollImport(), $request->file('file'));
            return back()->with('success', 'Import berhasil!');
        } catch (\Exception $e) {
            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    public function preview($id)
    {
        $payroll = DB::table('payrolls')->join('users', 'payrolls.idKaryawan', '=', 'users.id')->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')->select('payrolls.*', 'users.idKaryawan as id_karyawan', 'users.name as nama_karyawan', 'users.jabatan as jabatan', 'users.daerah as daerah')->where('payrolls.id', $id)->first();

        if (!$payroll) {
            abort(404, 'Data tidak ditemukan');
        }

        // Perhitungan manual
        $potBpjs_Jamsostek = $payroll->upahTetap * 0.04;

        $earnings = ($payroll->upahTetap ?? 0) + ($payroll->tunjanganJabatan ?? 0) + ($payroll->lembur ?? 0) + ($payroll->tunjanganPulsa ?? 0) + ($payroll->performasi ?? 0) + ($payroll->insentif3 ?? 0) + ($payroll->insentif ?? 0) + ($payroll->tunjanganVariable ?? 0) + ($payroll->tunjangan ?? 0) + ($payroll->pba ?? 0) + ($payroll->tunjanganMakan ?? 0) + ($payroll->tunjanganDaerah ?? 0);

        $deductions = ($payroll->potAdmin ?? 0) + ($payroll->potHariKerja ?? 0) + ($payroll->potKeterlambatan ?? 0) + ($payroll->potPinjaman ?? 0) + ($payroll->potPph21 ?? 0) + ($potBpjs_Jamsostek ?? 0);

        $takeHome = $earnings - $deductions;

        $createdAt = Carbon::parse($payroll->periode);
        $bulanDepan = $createdAt->copy()->addMonth()->addDay(); // gunakan copy() agar tidak mengubah original

        // Format dalam bahasa Indonesia
        $bulanIni = $createdAt->translatedFormat('d F');
        $bulanDepan = $bulanDepan->translatedFormat('d F Y');

        return PDF::loadView('pdf.previewGaji', [
            'payroll' => $payroll,
            'earnings' => $earnings,
            'deductions' => $deductions,
            'takeHome' => $takeHome,
            'idKaryawan' => $payroll->id_karyawan,
            'nama' => $payroll->nama_karyawan,
            'jabatan' => $payroll->jabatan,
            'daerah' => $payroll->daerah,
            'bulanIni' => $bulanIni,
            'bulanDepan' => $bulanDepan,
            'potBpjs_Jamsostek' => $potBpjs_Jamsostek,
        ])->stream("slip-gaji-{$id}.pdf");
    }

    public function downloadZip(Request $request)
    {
        $daerah = $request->daerah;
        $bulanInput = $request->tanggal;

        if (!$daerah || !$bulanInput) {
            return redirect()->back()->with('error', 'Daerah dan Tanggal harus dipilih.');
        }

        // Ubah format dari "2025-08" jadi Carbon untuk ambil bulan & tahun
        try {
            $tanggal = Carbon::createFromFormat('Y-m', $bulanInput);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Format tanggal tidak valid.');
        }

        // Ambil data payroll sesuai daerah dan bulan-tahun
        $payrolls = DB::table('payrolls')->join('users', 'payrolls.idKaryawan', '=', 'users.id')->select('payrolls.*', 'users.idKaryawan as id_karyawan', 'users.name as nama_karyawan', 'users.jabatan', 'users.daerah')->where('users.daerah', $daerah)->whereMonth('payrolls.periode', $tanggal->month)->whereYear('payrolls.periode', $tanggal->year)->get();

        if ($payrolls->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data untuk daerah dan bulan tersebut.');
        }

        // Siapkan folder penyimpanan PDF sementara
        $folder = storage_path('app/payroll_pdfs_tmp');
        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $filePaths = [];

        foreach ($payrolls as $payroll) {
            $potBpjs_Jamsostek = $payroll->upahTetap * 0.04;
            $earnings = ($payroll->upahTetap ?? 0) + ($payroll->tunjangan ?? 0);
            $deductions = ($payroll->potAdmin ?? 0) + $potBpjs_Jamsostek;
            $takeHome = $earnings - $deductions;

            $createdAt = Carbon::parse($payroll->periode);
            $bulanIni = $createdAt->translatedFormat('d F');

            $pdf = Pdf::loadView('pdf.slipGaji', [
                'payroll' => $payroll,
                'earnings' => $earnings,
                'deductions' => $deductions,
                'takeHome' => $takeHome,
                'idKaryawan' => $payroll->id_karyawan,
                'nama' => $payroll->nama_karyawan,
                'jabatan' => $payroll->jabatan,
                'daerah' => $payroll->daerah,
                'bulanIni' => $bulanIni,
                'bulanDepan' => $createdAt->copy()->addMonth()->addDay()->translatedFormat('d F Y'),
                'potBpjs_Jamsostek' => $potBpjs_Jamsostek,
            ]);

            $bulanFormat = $createdAt->translatedFormat('d F Y');

            $namaKaryawan = preg_replace('/[^\w\s-]/', '', $payroll->nama_karyawan);
            $namaKaryawan = str_replace(' ', '_', $namaKaryawan);
            $filename = "{$payroll->daerah}-{$namaKaryawan}-{$payroll->id_karyawan}-{$bulanFormat}.pdf";

            $filePath = $folder . '/' . $filename;
            file_put_contents($filePath, $pdf->output());
            $filePaths[] = $filePath;
        }

        // Buat file ZIP
        $zipFileName = "SlipGaji-{$daerah}-{$tanggal->format('F_Y')}.zip";
        $zipPath = storage_path("app/{$zipFileName}");

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) === true) {
            foreach ($filePaths as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();
        } else {
            return redirect()->back()->with('error', 'Gagal membuat file ZIP.');
        }

        // Bersihkan file sementara
        foreach ($filePaths as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }
        @rmdir($folder);

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function trash()
    {
        $users = Payroll::onlyTrashed()->get(); // hanya data yang sudah dihapus
        return view('payrolls.trash', compact('payrolls'));
    }

    public function restore($id)
    {
        $payroll = Payroll::onlyTrashed()->findOrFail($id);
        $payroll->restore();
        return redirect()->back()->with('success', 'Payroll berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $payroll = Payroll::onlyTrashed()->findOrFail($id);
        $payroll->forceDelete();
        return redirect()->back()->with('success', 'Payroll berhasil dihapus permanen.');
    }
}
