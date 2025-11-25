<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function dashboard()
    {
        $pendingPayments = Payment::where('status', 'paid')->count();
        $verifiedPayments = Payment::where('status', 'verified')->count();
        $totalRevenue = Payment::where('status', 'verified')->sum('amount');
        $todayRevenue = Payment::where('status', 'verified')
            ->whereDate('updated_at', today())
            ->sum('amount');

        return view('dashboard.keuangan.index', compact(
            'pendingPayments',
            'verifiedPayments', 
            'totalRevenue',
            'todayRevenue'
        ));
    }

    public function payments()
    {
        $payments = Payment::with('registration')
            ->whereIn('status', ['paid', 'verified', 'rejected'])
            ->latest()
            ->paginate(10);

        return view('dashboard.keuangan.payments', compact('payments'));
    }

    public function verifyPayment(Payment $payment)
    {
        $payment->update(['status' => 'verified']);
        return back()->with('success', 'Pembayaran berhasil diverifikasi');
    }

    public function rejectPayment(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);
        return back()->with('success', 'Pembayaran ditolak');
    }
}