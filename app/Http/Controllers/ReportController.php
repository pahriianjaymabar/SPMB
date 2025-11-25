<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function downloadPDF(Request $request)
    {
        $type = $request->get('type', 'all');
        return ReportService::generatePDF($type);
    }

    public function downloadExcel(Request $request)
    {
        $type = $request->get('type', 'all');
        return ReportService::generateExcel($type);
    }
}