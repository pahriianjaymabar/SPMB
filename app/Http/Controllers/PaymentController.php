<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function uploadProof(Request $request, Payment $payment)
    {
        $request->validate([
            'proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'payment_method' => 'required|string',
        ]);

        if ($request->hasFile('proof')) {
            $file = $request->file('proof');
            $filename = time() . '_proof_' . $payment->id . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payments', $filename, 'public');
            
            // Set proper file permissions
            $fullPath = storage_path('app/public/' . $path);
            if (file_exists($fullPath)) {
                chmod($fullPath, 0644);
            }

            $payment->update([
                'proof_path' => $path,
                'payment_method' => $request->payment_method,
                'status' => 'paid',
                'paid_at' => now()
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi.');
    }

    public function verify(Payment $payment)
    {
        $payment->update(['status' => 'verified']);
        $payment->registration->update(['status' => 'verified']);
        return back()->with('success', 'Pembayaran berhasil diverifikasi');
    }

    public function reject(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);
        return back()->with('success', 'Pembayaran ditolak');
    }

    public function show(Payment $payment)
    {
        $payment->load('registration');
        return view('payments.show', compact('payment'));
    }
}