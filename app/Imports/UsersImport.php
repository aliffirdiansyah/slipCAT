<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Cek apakah user sudah ada berdasarkan id_karyawan
        $user = User::firstOrNew(['idKaryawan' => $row['id_karyawan']]);

        $user->name = $row['name'];
        $user->password = Hash::make($row['password']); // Pastikan password diisi di Excel
        $user->jabatan = $row['jabatan'];
        $user->daerah = $row['daerah'];
        $user->save();

        // Tambahkan role jika ada
        if (!empty($row['role'])) {
            $user->syncRoles([$row['role']]);
        }

        return $user;
    }
}
