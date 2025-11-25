<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

class KeuanganController extends Controller
{
    public function index()
    {
        return view('dashboard.keuangan.index');
    }
}