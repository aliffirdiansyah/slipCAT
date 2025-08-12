<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Payroll extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $fillable = [
        'kodePayroll',
        'periode',
        'idKaryawan',
        'kmAktual',
        'rit',
        'jmlSpbu',
        'kl',
        'upahTetap',
        'tunjanganJabatan',
        'lembur',
        'tunjanganPulsa',
        'performasi',
        'insentif3',
        'insentif',
        'pba',
        'tunjanganVariable',
        'ritase',
        'tunjangan',
        'tunjanganMakan',
        'tunjanganDaerah',
        'potAdmin',
        'potHariKerja',
        'potKeterlambatan',
        'potPinjaman',
        'potPph21',
    ];

    protected $auditInclude = [
        'kodePayroll',
        'periode',
        'kmAktual',
        'rit',
        'jmlSpbu',
        'kl',
        'upahTetap',
        'tunjanganJabatan',
        'lembur',
        'tunjanganPulsa',
        'performasi',
        'insentif3',
        'insentif',
        'pba',
        'tunjanganVariable',
        'ritase',
        'tunjangan',
        'tunjanganMakan',
        'tunjanganDaerah',
        'potAdmin',
        'potHariKerja',
        'potKeterlambatan',
        'potPinjaman',
        'potPph21',
    ];

    public function user()
{
    return $this->belongsTo(User::class, 'idKaryawan')->withTrashed();
}
}
