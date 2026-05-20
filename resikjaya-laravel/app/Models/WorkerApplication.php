<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkerApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pekerja',
        'nik_pekerja',
        'alamat_pekerja',
        'email_pekerja',
        'password_hash',
        'telepon_pekerja',
        'sumber_lowongan',
        'status',
        'user_id',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
