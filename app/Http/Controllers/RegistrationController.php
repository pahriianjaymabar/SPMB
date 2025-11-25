<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['user', 'documents', 'payment'])
            ->when(auth()->user()->hasRole('siswa'), function($query) {
                return $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        return view('registrations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date',
            'birth_day' => 'required|numeric|min:1|max:31',
            'birth_month' => 'required|numeric|min:1|max:12',
            'birth_year' => 'required|numeric|min:' . (date('Y') - 18) . '|max:' . (date('Y') - 15),
            'birth_place' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'address' => 'required|string',
            'school_origin' => 'required|string|max:255',
            'major_choice' => 'required|string|max:255',
        ]);
        
        // Verify that email has been verified via OTP
        $emailVerification = \App\Models\EmailVerification::where('email', $validated['email'])
            ->where('is_verified', true)
            ->first();
            
        if (!$emailVerification) {
            return back()->withErrors(['email' => 'Email belum diverifikasi dengan OTP.'])->withInput();
        }

        // Create user account
        $user = \App\Models\User::create([
            'name' => $validated['full_name'],
            'email' => $validated['email'],
            'password' => \Hash::make('password123'), // Default password
            'role' => 'siswa',
            'is_active' => true,
        ]);

        // Create registration
        $registration = Registration::create([
            ...$validated,
            'user_id' => $user->id,
            'registration_number' => Registration::generateRegistrationNumber(),
            'status' => 'draft'
        ]);

        // Create payment record
        Payment::create([
            'registration_id' => $registration->id,
            'payment_code' => Payment::generatePaymentCode(),
            'amount' => 500000, // Registration fee
            'status' => 'pending'
        ]);

        // Auto login
        auth()->login($user);

        return redirect()->route('registrations.show', $registration)
            ->with('success', 'Pendaftaran berhasil! Silakan lengkapi berkas dan lakukan pembayaran. Password Anda: password123');
    }

    public function show(Registration $registration)
    {
        $registration->load(['documents', 'payment']);
        return view('registrations.show', compact('registration'));
    }

    public function verify(Registration $registration)
    {
        $registration->update(['status' => 'verified']);
        return back()->with('success', 'Pendaftaran berhasil diverifikasi');
    }

    public function accept(Registration $registration)
    {
        $registration->update(['status' => 'accepted']);
        return back()->with('success', 'Pendaftar berhasil diterima');
    }

    public function reject(Registration $registration)
    {
        $registration->update(['status' => 'rejected']);
        return back()->with('success', 'Pendaftar berhasil ditolak');
    }

    public function adminIndex()
    {
        $registrations = Registration::with(['user', 'documents', 'payment'])
            ->latest()
            ->paginate(10);

        return view('dashboard.admin.pendaftar', compact('registrations'));
    }

    public function edit(Registration $registration)
    {
        return view('dashboard.admin.pendaftar-edit', compact('registration'));
    }

    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date',
            'birth_day' => 'sometimes|numeric|min:1|max:31',
            'birth_month' => 'sometimes|numeric|min:1|max:12',
            'birth_year' => 'sometimes|numeric|min:' . (date('Y') - 18) . '|max:' . (date('Y') - 15),
            'birth_place' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'address' => 'required|string',
            'school_origin' => 'required|string|max:255',
            'major_choice' => 'required|string|max:255',
        ]);

        $registration->update($validated);
        $registration->user->update([
            'name' => $validated['full_name'],
            'email' => $validated['email']
        ]);

        return redirect()->route('admin.pendaftar')->with('success', 'Data pendaftar berhasil diperbarui');
    }

    public function destroy(Registration $registration)
    {
        $registration->user->delete();
        $registration->delete();
        
        return redirect()->route('admin.pendaftar')->with('success', 'Pendaftar berhasil dihapus');
    }

    public function downloadPDF(Registration $registration)
    {
        // Ensure user can only access their own registration
        if (auth()->user()->role === 'siswa' && $registration->user_id !== auth()->id()) {
            abort(403);
        }
        
        $registration->load(['documents', 'payment']);
        
        $pdf = Pdf::loadView('registrations.pdf', compact('registration'));
        
        return $pdf->download('Bukti-Pendaftaran-' . $registration->registration_number . '.pdf');
    }
}