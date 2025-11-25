<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Document;
use Illuminate\Http\Request;

class VerifikatorController extends Controller
{
    public function dashboard()
    {
        $pendingDocuments = Document::where('status', 'pending')->count();
        $pendingRegistrations = Registration::where('status', 'submitted')->count();
        $verifiedStudents = Registration::whereIn('status', ['verified', 'accepted'])
            ->count();

        return view('dashboard.verifikator.index', compact(
            'pendingDocuments', 
            'pendingRegistrations', 
            'verifiedStudents'
        ));
    }

    public function documents()
    {
        $documents = Document::with('registration')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('dashboard.verifikator.documents', compact('documents'));
    }

    public function registrations()
    {
        $registrations = Registration::with(['documents', 'payment'])
            ->whereIn('status', ['draft', 'submitted', 'verified', 'accepted', 'rejected'])
            ->latest()
            ->paginate(10);

        return view('dashboard.verifikator.registrations', compact('registrations'));
    }
}