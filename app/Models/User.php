<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable implements AuditableContract
{
    use HasFactory, Notifiable, HasRoles, \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $fillable = [
        'idKaryawan',
        'name',
        'password',
        'daerah',
        'jabatan',
        'login_at'
    ];

    protected $auditInclude = [
        'idKaryawan',
        'name',
        'daerah',
        'jabatan',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
