<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public static function send(User $user, string $title, string $message, string $type = 'info'): void
    {
        Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type
        ]);
    }

    public static function sendRegistrationSubmitted(User $user): void
    {
        self::send($user, 'Pendaftaran Berhasil', 'Pendaftaran Anda telah berhasil disubmit dan sedang menunggu verifikasi.', 'success');
    }

    public static function sendDocumentVerified(User $user): void
    {
        self::send($user, 'Dokumen Diverifikasi', 'Dokumen Anda telah diverifikasi. Silakan lakukan pembayaran.', 'success');
    }

    public static function sendPaymentVerified(User $user): void
    {
        self::send($user, 'Pembayaran Dikonfirmasi', 'Pembayaran Anda telah dikonfirmasi. Menunggu pengumuman hasil seleksi.', 'success');
    }

    public static function sendAccepted(User $user): void
    {
        self::send($user, 'Selamat! Anda Diterima', 'Selamat! Anda telah diterima di SMK Bakti Nusantara 666.', 'success');
    }

    public static function sendRejected(User $user, string $reason = ''): void
    {
        $message = 'Mohon maaf, pendaftaran Anda tidak dapat kami terima.';
        if ($reason) {
            $message .= ' Alasan: ' . $reason;
        }
        self::send($user, 'Pendaftaran Tidak Diterima', $message, 'error');
    }
}