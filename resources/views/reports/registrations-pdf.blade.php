<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pendaftaran PPDB</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .status {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-draft { background-color: #ffc107; color: #000; }
        .status-submitted { background-color: #17a2b8; color: #fff; }
        .status-verified { background-color: #28a745; color: #fff; }
        .status-accepted { background-color: #007bff; color: #fff; }
        .status-rejected { background-color: #dc3545; color: #fff; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK BAKTI NUSANTARA 666</h1>
        <h2>Laporan Pendaftaran Peserta Didik Baru</h2>
        <p>Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}</p>
    </div>

    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ date('d/m/Y H:i:s') }}</p>
        <p><strong>Total Pendaftar:</strong> {{ $registrations->count() }} orang</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">No. Pendaftaran</th>
                <th width="20%">Nama Lengkap</th>
                <th width="15%">Email</th>
                <th width="12%">No. Telepon</th>
                <th width="15%">Jurusan Pilihan</th>
                <th width="10%">Status</th>
                <th width="8%">Tgl Daftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $index => $registration)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $registration->registration_number }}</td>
                <td>{{ $registration->full_name }}</td>
                <td>{{ $registration->email }}</td>
                <td>{{ $registration->phone }}</td>
                <td>{{ $registration->major_choice }}</td>
                <td class="text-center">
                    <span class="status status-{{ $registration->status }}">
                        @switch($registration->status)
                            @case('draft')
                                Draft
                                @break
                            @case('submitted')
                                Diajukan
                                @break
                            @case('verified')
                                Terverifikasi
                                @break
                            @case('accepted')
                                Diterima
                                @break
                            @case('rejected')
                                Ditolak
                                @break
                            @default
                                {{ $registration->status }}
                        @endswitch
                    </span>
                </td>
                <td class="text-center">{{ $registration->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada {{ date('d/m/Y H:i:s') }} oleh {{ auth()->user()->name }}</p>
    </div>
</body>
</html>