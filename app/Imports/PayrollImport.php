<?php
namespace App\Imports;

use App\Models\Payroll;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PayrollImport implements ToModel, WithHeadingRow
{
    protected static $lastNumber = null;

    public function model(array $row)
    {
        $idKaryawan = $row['idkaryawan'] ?? null;
        $periode = $row['periode'] ?? null;

        // Validasi input wajib
        if (!$idKaryawan || !$periode) {
            throw new \Exception("ID Karyawan atau Periode tidak boleh kosong.");
        }

        // Cari user
        $user = User::where('idKaryawan', $idKaryawan)->first();
        if (!$user) {
            throw new \Exception("User dengan ID Karyawan $idKaryawan tidak ditemukan.");
        }

        // ✅ CEK DUPLIKAT: apakah slip gaji untuk karyawan ini dan periode ini sudah ada?
        $exists = Payroll::where('idKaryawan', $user->id)
                         ->where('periode', $periode)
                         ->exists();

        if ($exists) {
            throw new \Exception("Slip gaji untuk ID Karyawan $idKaryawan pada periode $periode sudah ada. Import dibatalkan.");
        }

        // Generate kode payroll (sekali ambil dari database)
        if (is_null(self::$lastNumber)) {
            $lastPayroll = Payroll::latest('id')->first();
            $lastCode = $lastPayroll ? $lastPayroll->kodePayroll : 'PR-00000';
            self::$lastNumber = (int) substr($lastCode, strrpos($lastCode, '-') + 1);
        }

        self::$lastNumber++;
        $prefix = 'PR-' . $idKaryawan . '-' . date('Ym') . '-';
        $kodeBaru = $prefix . str_pad(self::$lastNumber, 5, '0', STR_PAD_LEFT);

        return new Payroll([
            'kodePayroll' => $kodeBaru,
            'periode' => $periode,
            'idKaryawan' => $user->id,
            'kmAktual' => $row['kmaktual'] ?? 0,
            'rit' => $row['rit'] ?? 0,
            'jmlSpbu' => $row['jmlspbu'] ?? 0,
            'kl' => $row['kl'] ?? 0,
            'upahTetap' => $row['upahtetap'] ?? 0,
            'tunjanganJabatan' => $row['tunjanganjabatan'] ?? 0,
            'tunjanganPulsa' => $row['tunjanganpulsa'] ?? 0,
            'performasi' => $row['performasi'] ?? 0,
            'insentif3' => $row['insentif3'] ?? 0,
            'insentif' => $row['insentif'] ?? 0,
            'pba' => $row['pba'] ?? 0,
            'tunjanganVariable' => $row['tunjanganvariable'] ?? 0,
            'ritase' => $row['ritase'] ?? 0,
            'tunjangan' => $row['tunjangan'] ?? 0,
            'tunjanganMakan' => $row['tunjanganmakan'] ?? 0,
            'tunjanganDaerah' => $row['tunjangandaerah'] ?? 0,
            'potAdmin' => $row['potadmin'] ?? 0,
            'potHariKerja' => $row['potharikerja'] ?? 0,
            'potKeterlambatan' => $row['potketerlambatan'] ?? 0,
            'potPinjaman' => $row['potpinjaman'] ?? 0,
            'potPph21' => $row['potpph21'] ?? 0,
        ]);
    }
}
