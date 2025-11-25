<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran - {{ $registration->registration_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2c5aa0;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #2c5aa0;
            margin: 0;
            font-size: 18px;
        }
        .header h2 {
            color: #666;
            margin: 5px 0;
            font-size: 14px;
        }
        .info-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .info-box h3 {
            margin: 0 0 10px 0;
            color: #2c5aa0;
            font-size: 14px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        .data-table td {
            padding: 5px;
            border-bottom: 1px solid #eee;
        }
        .data-table td:first-child {
            width: 30%;
            font-weight: bold;
        }
        .status-box {
            text-align: center;
            padding: 15px;
            margin: 20px 0;
            border: 2px solid #28a745;
            background: #d4edda;
            border-radius: 4px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .contact-info {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            padding: 10px;
            margin: 15px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK BAKTI NUSANTARA 666</h1>
        <h2>BUKTI PENDAFTARAN PPDB ONLINE</h2>
        <p>No. Pendaftaran: <strong>{{ $registration->registration_number }}</strong></p>
        <p>Tanggal Daftar: <strong>{{ $registration->created_at->format('d/m/Y H:i') }}</strong></p>
    </div>

    <div class="info-box">
        <h3>Informasi Akun Login</h3>
        <table class="data-table">
            <tr>
                <td>Email</td>
                <td>: {{ $registration->email }}</td>
            </tr>
            <tr>
                <td>Password Default</td>
                <td>: password123</td>
            </tr>
        </table>
    </div>

    <div class="info-box">
        <h3>Data Diri</h3>
        <table class="data-table">
            <tr>
                <td>Nama Lengkap</td>
                <td>: {{ $registration->full_name }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: {{ $registration->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>: {{ $registration->birth_place }}, {{ $registration->birth_date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td>No. Telepon</td>
                <td>: {{ $registration->phone }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: {{ $registration->address }}</td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td>: {{ $registration->school_origin }}</td>
            </tr>
            <tr>
                <td>Jurusan Pilihan</td>
                <td>: {{ $registration->major_choice }}</td>
            </tr>
        </table>
    </div>

    <div class="status-box">
        <h3>Status Pendaftaran</h3>
        <p>
            @if($registration->status == 'accepted')
                ✓ DITERIMA - Selamat! Anda diterima di SMK Bakti Nusantara 666
            @elseif($registration->status == 'verified')
                ⏳ DIPROSES - Pendaftaran sedang diproses
            @else
                ⚠ DRAFT - Lengkapi semua tahap pendaftaran
            @endif
        </p>
    </div>

    <div class="info-box">
        <h3>Status Berkas dan Pembayaran</h3>
        <table class="data-table">
            <tr>
                <td>Upload Berkas</td>
                <td>: {{ $registration->documents->count() > 0 ? '✓ Lengkap' : '✗ Belum Upload' }}</td>
            </tr>
            <tr>
                <td>Pembayaran</td>
                <td>: 
                    @if($registration->payment && $registration->payment->status == 'verified')
                        ✓ Lunas
                    @elseif($registration->payment && $registration->payment->status == 'paid')
                        ⏳ Menunggu Verifikasi
                    @else
                        ✗ Belum Bayar
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="contact-info">
        <h3>Informasi Kontak Sekolah</h3>
        <table class="data-table">
            <tr>
                <td>Alamat</td>
                <td>: Jl. Percobaan No. 65, Kec Cileunyi, Kabupaten Bandung</td>
            </tr>
            <tr>
                <td>Telepon</td>
                <td>: +62 831 7456 8325</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>: ppdb@baknus.sch.id</td>
            </tr>
            <tr>
                <td>Instagram</td>
                <td>: @smkbaktinusantara666</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
        <p>Simpan bukti pendaftaran ini dengan baik sebagai tanda bukti yang sah</p>
    </div>
</body>
</html>