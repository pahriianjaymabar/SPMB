<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $table = 'wilayah';
    
    protected $fillable = [
        'provinsi',
        'kabupaten',
        'kecamatan',
        'kelurahan',
        'kodepos'
    ];

    public function pendaftar()
    {
        return $this->hasMany(Pendaftar::class);
    }

    public function getNamaAttribute()
    {
        return $this->kecamatan . ', ' . $this->kabupaten . ', ' . $this->provinsi;
    }
}