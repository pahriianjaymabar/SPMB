<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'registration_id', 'payment_code', 'amount', 'status', 
        'payment_method', 'payment_proof', 'proof_path', 'paid_at', 'notes'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'amount' => 'decimal:2'
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public static function generatePaymentCode(): string
    {
        return 'PAY' . date('Ymd') . rand(1000, 9999);
    }
}