<?php

namespace App\Http\Controllers;

use App\Models\EmailVerification;
use App\Mail\OTPMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OTPController extends Controller
{
    public function sendOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->email;
        
        // Check if email already exists
        if (\App\Models\User::where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Email sudah terdaftar!'
            ]);
        }

        // Generate OTP
        $verification = EmailVerification::generateOTP($email);

        // Send OTP via email
        try {
            Mail::to($email)->send(new OTPMail($verification->otp_code));
            \Log::info("OTP email sent successfully to: " . $email);
            $message = 'Kode OTP telah dikirim ke email Anda!';
        } catch (\Exception $e) {
            \Log::error("Failed to send OTP email to {$email}: " . $e->getMessage());
            \Log::info("OTP Code for development: " . $verification->otp_code);
            $message = 'Email gagal terkirim. Kode OTP: ' . $verification->otp_code;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6'
        ]);

        $isValid = EmailVerification::verifyOTP($request->email, $request->otp);

        if ($isValid) {
            return response()->json([
                'success' => true,
                'message' => 'Email berhasil diverifikasi!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Kode OTP tidak valid atau sudah kadaluarsa!'
        ]);
    }
}