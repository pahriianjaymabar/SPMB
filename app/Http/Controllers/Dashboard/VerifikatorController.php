<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

class VerifikatorController extends Controller
{
    public function index()
    {
        return view('dashboard.verifikator.index');
    }
}