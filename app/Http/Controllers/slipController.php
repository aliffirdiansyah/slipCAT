<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class slipController extends Controller
{
    public function index()
    {
        $slips = Payroll::where('idKaryawan', auth()->user()->id)
            ->latest()
            ->paginate(3);

        return view('slip.index', compact('slips'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }


    public function generateSlip($id)
    {
        $payroll = DB::table('payrolls')
            ->join('users', 'payrolls.idKaryawan', '=', 'users.id')
            ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->select(
                'payrolls.*',
                'users.idKaryawan as id_karyawan',
                'users.name as nama_karyawan',
                'users.jabatan as jabatan',
                'users.daerah as daerah'
            )
            ->where('payrolls.id', $id)
            ->first();

        if (!$payroll) {
            abort(404, 'Data tidak ditemukan');
        }

        // Perhitungan manual
        $potBpjs_Jamsostek = $payroll->upahTetap * 0.04;

        $earnings =
            ($payroll->upahTetap ?? 0) +
            ($payroll->tunjanganJabatan ?? 0) +
            ($payroll->lembur ?? 0) +
            ($payroll->tunjanganPulsa ?? 0) +
            ($payroll->performasi ?? 0) +
            ($payroll->insentif3 ?? 0) +
            ($payroll->insentif ?? 0) +
            ($payroll->tunjanganVariable ?? 0) +
            ($payroll->tunjangan ?? 0) +
            ($payroll->pba ?? 0) +
            ($payroll->tunjanganMakan ?? 0) +
            ($payroll->tunjanganDaerah ?? 0);

        $deductions =
            ($payroll->potAdmin ?? 0) +
            ($payroll->potHariKerja ?? 0) +
            ($payroll->potKeterlambatan ?? 0) +
            ($payroll->potPinjaman ?? 0) +
            ($payroll->potPph21 ?? 0) +
            ($potBpjs_Jamsostek ?? 0);

        $takeHome = $earnings - $deductions;

        $createdAt = Carbon::parse($payroll->periode);
        $bulanDepan = $createdAt->copy()->addMonth()->addDay(); // gunakan copy() agar tidak mengubah original

        // Format dalam bahasa Indonesia
        $bulanIni = $createdAt->translatedFormat('d F');
        $bulanDepan = $bulanDepan->translatedFormat('d F Y');

        return PDF::loadView('pdf.slipGaji', [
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
        ])->download("slip-gaji-{$payroll->nama_karyawan}-{$bulanIni}.pdf");
    }

}
