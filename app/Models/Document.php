<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'registration_id', 'document_type', 'file_name', 'file_path', 'status', 'notes'
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }
}