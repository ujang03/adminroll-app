<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class warga extends Model
{
    use SoftDeletes, HasRoles;
    protected $table = 'wargas';
    protected $fillable = [
        'nomor_rumah',
        'no_telepon',
        'nik',
        'role',
        'email',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'agama',
        'pendidikan',
        'pekerjaan',
        'status_perkawinan',
        'golongan_darah',
        'status_dalam_keluarga',
        'status_tinggal',
        'kewarganegaraan',
        'foto',
        'is_active',
    ];
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user', 'user_id', 'role_id');
    }
    public function user()
    {
        return $this->hasOne(User::class);
    }
}
