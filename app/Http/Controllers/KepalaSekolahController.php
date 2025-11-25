<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KepalaSekolahController extends Controller
{
    public function dashboard()
    {
        // KPI Data
        $totalRegistrations = Registration::count();
        $acceptedStudents = Registration::where('status', 'accepted')->count();
        $totalRevenue = Payment::where('status', 'verified')->sum('amount');
        $conversionRate = $totalRegistrations > 0 ? round(($acceptedStudents / $totalRegistrations) * 100, 2) : 0;

        // Monthly Registration Trend
        $monthlyData = Registration::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Major Distribution
        $majorDistribution = Registration::selectRaw('major_choice, COUNT(*) as count')
            ->where('status', 'accepted')
            ->groupBy('major_choice')
            ->get();

        return view('dashboard.kepala.index', compact(
            'totalRegistrations',
            'acceptedStudents',
            'totalRevenue',
            'conversionRate',
            'monthlyData',
            'majorDistribution'
        ));
    }

    public function reports()
    {
        $registrations = Registration::with(['payment'])
            ->whereIn('status', ['verified', 'accepted'])
            ->latest()
            ->paginate(15);

        return view('dashboard.kepala.reports', compact('registrations'));
    }

    public function pendaftar()
    {
        $registrations = Registration::with(['user', 'documents', 'payment'])
            ->latest()
            ->paginate(10);

        return view('dashboard.kepala.pendaftar', compact('registrations'));
    }
}