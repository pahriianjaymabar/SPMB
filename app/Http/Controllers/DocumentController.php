<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function store(Request $request, Registration $registration)
    {
        $request->validate([
            'ijazah' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'kk' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'akta' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'foto' => 'required|file|mimes:jpg,jpeg,png|max:1024',
        ]);

        $documents = [
            'ijazah' => 'Ijazah/SKHUN',
            'kk' => 'Kartu Keluarga',
            'akta' => 'Akta Kelahiran',
            'foto' => 'Pas Foto 3x4'
        ];

        foreach ($documents as $key => $name) {
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $filename = time() . '_' . $key . '_' . $registration->id . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('documents', $filename, 'public');

                Document::create([
                    'registration_id' => $registration->id,
                    'document_type' => $name,
                    'file_name' => $filename,
                    'file_path' => $path,
                    'status' => 'pending'
                ]);
            }
        }

        // Update registration status
        $registration->update(['status' => 'submitted']);

        return redirect()->back()->with('success', 'Berkas berhasil diupload! Silakan lakukan pembayaran.');
    }

    public function verify(Document $document)
    {
        $document->update(['status' => 'verified']);
        return back()->with('success', 'Dokumen berhasil diverifikasi');
    }

    public function reject(Document $document)
    {
        $document->update(['status' => 'rejected']);
        return back()->with('success', 'Dokumen ditolak');
    }
}