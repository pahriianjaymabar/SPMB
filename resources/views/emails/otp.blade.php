<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kode OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #2c5aa0; margin: 0;">SMK BAKTI NUSANTARA 666</h1>
            <p style="color: #666; margin: 5px 0;">Sistem PPDB Online</p>
        </div>
        
        <h2 style="color: #333; text-align: center;">Kode Verifikasi OTP</h2>
        
        <p style="color: #666; line-height: 1.6;">
            Terima kasih telah mendaftar di SMK Bakti Nusantara 666. 
            Gunakan kode OTP berikut untuk memverifikasi email Anda:
        </p>
        
        <div style="text-align: center; margin: 30px 0;">
            <div style="display: inline-block; background-color: #2c5aa0; color: white; padding: 15px 30px; border-radius: 8px; font-size: 24px; font-weight: bold; letter-spacing: 3px;">
                {{ $otpCode }}
            </div>
        </div>
        
        <p style="color: #666; line-height: 1.6;">
            Kode OTP ini berlaku selama <strong>5 menit</strong>. 
            Jangan bagikan kode ini kepada siapa pun.
        </p>
        
        <hr style="border: none; border-top: 1px solid #eee; margin: 30px 0;">
        
        <p style="color: #999; font-size: 12px; text-align: center;">
            Email ini dikirim secara otomatis, mohon tidak membalas email ini.<br>
            SMK Bakti Nusantara 666 - A108 fakhripay, Bandung, BDG 022
        </p>
    </div>
</body>
</html>