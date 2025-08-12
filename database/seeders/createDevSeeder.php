<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class createDevSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'idKaryawan' => 'alif123',
            'name' => 'Alif Firdiansyah',
            'password' => bcrypt('123456'),
            'jabatan' => 'DEVELOPER'
        ]);

        $role = Role::create(['name' => 'DEVELOPER']);

        $permissions = Permission::pluck('id', 'id')->all();

        $role->syncPermissions($permissions);

        $user->assignRole([$role->id]);
    }
}
