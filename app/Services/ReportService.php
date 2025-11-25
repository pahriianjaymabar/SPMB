<?php

namespace App\Services;

use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportService
{
    public static function generatePDF($type = 'all')
    {
        $registrations = Registration::with(['user', 'documents', 'payment'])
            ->when($type !== 'all', function($query) use ($type) {
                return $query->where('status', $type);
            })
            ->get();

        $pdf = Pdf::loadView('reports.registrations-pdf', compact('registrations'));
        return $pdf->download('laporan-pendaftaran.pdf');
    }

    public static function generateExcel($type = 'all')
    {
        $registrations = Registration::with(['user', 'documents', 'payment'])
            ->when($type !== 'all', function($query) use ($type) {
                return $query->where('status', $type);
            })
            ->get();

        return Excel::download(new RegistrationExport($registrations), 'laporan-pendaftaran.xlsx');
    }
}

class RegistrationExport implements FromCollection, WithHeadings
{
    protected $registrations;

    public function __construct($registrations)
    {
        $this->registrations = $registrations;
    }

    public function collection()
    {
        return $this->registrations->map(function($registration) {
            return [
                'No. Pendaftaran' => $registration->registration_number,
                'Nama Lengkap' => $registration->full_name,
                'Email' => $registration->email,
                'Telepon' => $registration->phone,
                'Tanggal Lahir' => date('d/m/Y', strtotime($registration->birth_date)),
                'Tempat Lahir' => $registration->birth_place,
                'Jenis Kelamin' => $registration->gender === 'L' ? 'Laki-laki' : 'Perempuan',
                'Asal Sekolah' => $registration->school_origin,
                'Jurusan Pilihan' => $registration->major_choice,
                'Status' => ucfirst($registration->status),
                'Tanggal Daftar' => $registration->created_at->format('d/m/Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No. Pendaftaran',
            'Nama Lengkap',
            'Email',
            'Telepon',
            'Tanggal Lahir',
            'Tempat Lahir',
            'Jenis Kelamin',
            'Asal Sekolah',
            'Jurusan Pilihan',
            'Status',
            'Tanggal Daftar',
        ];
    }
}