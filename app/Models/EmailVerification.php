<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EmailVerification extends Model
{
    protected $fillable = [
        'email',
        'otp_code',
        'expires_at',
        'is_verified'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_verified' => 'boolean'
    ];

    public static function generateOTP($email)
    {
        // Delete old OTP for this email
        self::where('email', $email)->delete();
        
        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        return self::create([
            'email' => $email,
            'otp_code' => $otp,
            'expires_at' => Carbon::now()->addMinutes(5), // 5 minutes expiry
        ]);
    }

    public function isExpired()
    {
        return Carbon::now()->isAfter($this->expires_at);
    }

    public static function verifyOTP($email, $otp)
    {
        $verification = self::where('email', $email)
            ->where('otp_code', $otp)
            ->where('is_verified', false)
            ->first();

        if (!$verification || $verification->isExpired()) {
            return false;
        }

        $verification->update(['is_verified' => true]);
        return true;
    }
}