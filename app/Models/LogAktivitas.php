<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    
    protected $fillable = [
        'user_id',
        'aksi',
        'objek_data',
        'waktu',
        'ip'
    ];

    protected $casts = [
        'waktu' => 'datetime'
    ];
}