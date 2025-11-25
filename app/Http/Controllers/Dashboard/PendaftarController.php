<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

class PendaftarController extends Controller
{
    public function index()
    {
        return view('dashboard.pendaftar.index');
    }
}