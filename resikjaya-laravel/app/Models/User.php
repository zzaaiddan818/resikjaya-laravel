<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password_hash',
        'umur',
        'no_telepon',
        'alamat',
        'jenis_kelamin',
        'tanggal_lahir',
        'role',
        'status',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function workerApplication()
    {
        return $this->hasOne(WorkerApplication::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
