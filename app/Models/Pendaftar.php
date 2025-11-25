<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    protected $table = 'pendaftar';
    
    protected $fillable = [
        'user_id',
        'nama',
        'jk',
        'tempat_lahir',
        'tgl_lahir',
        'alamat',
        'wilayah',
        'lat',
        'lng',
        'gelombang_id',
        'jurusan_id',
        'status',
        'tgl_verifikasi_adm',
        'tgl_verifikasi_payment'
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
        'tgl_verifikasi_adm' => 'datetime',
        'tgl_verifikasi_payment' => 'datetime',
        'lat' => 'decimal:7',
        'lng' => 'decimal:7'
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function gelombang()
    {
        return $this->belongsTo(Gelombang::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function dataOrtu()
    {
        return $this->hasOne(PendaftarDataOrtu::class);
    }

    public function berkas()
    {
        return $this->hasMany(PendaftarBerkas::class);
    }
}