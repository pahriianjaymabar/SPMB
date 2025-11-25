<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

class KepalaSekolahController extends Controller
{
    public function index()
    {
        return view('dashboard.kepala-sekolah.index');
    }
}