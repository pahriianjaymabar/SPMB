<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\PendaftarDataOrtu;
use App\Models\PendaftarBerkas;
use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class PendaftarController extends Controller
{
    public function index()
    {
        $pendaftar = Pendaftar::with(['jurusan', 'gelombang', 'wilayah'])->get();
        return view('pendaftar.index', compact('pendaftar'));
    }

    public function create()
    {
        return view('pendaftar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:120',
            'jk' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:120',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required|string',
            'wilayah' => 'required|string|max:255',
            'gelombang_id' => 'required|in:1,2',
            'jurusan_id' => 'required|in:1,2,3,4,5'
        ]);

        $data = $request->all();
        $data['user_id'] = 0; // Default user_id
        $pendaftar = Pendaftar::create($data);
        
        return redirect()->route('pendaftar.create')
                        ->with('success', 'Pendaftaran berhasil dibuat! Data Anda telah tersimpan.');
    }

    public function show(Pendaftar $pendaftar)
    {
        $pendaftar->load(['jurusan', 'gelombang', 'wilayah', 'dataOrtu', 'berkas']);
        return view('pendaftar.show', compact('pendaftar'));
    }

    public function edit(Pendaftar $pendaftar)
    {
        $jurusan = Jurusan::all();
        $gelombang = Gelombang::all();
        $wilayah = Wilayah::all();
        return view('pendaftar.edit', compact('pendaftar', 'jurusan', 'gelombang', 'wilayah'));
    }

    public function update(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'nama' => 'required|string|max:120',
            'jk' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:120',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required|string',
            'wilayah_id' => 'required|exists:wilayah,id',
            'gelombang_id' => 'required|exists:gelombang,id',
            'jurusan_id' => 'required|exists:jurusan,id'
        ]);

        $pendaftar->update($request->all());
        
        return redirect()->route('pendaftar.show', $pendaftar->id)
                        ->with('success', 'Data pendaftar berhasil diupdate');
    }

    public function destroy(Pendaftar $pendaftar)
    {
        $pendaftar->delete();
        return redirect()->route('pendaftar.index')
                        ->with('success', 'Data pendaftar berhasil dihapus');
    }

    public function updateStatus(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'status' => 'required|in:SUBMIT,ADM_PASS,ADM_REJECT,PAID'
        ]);

        $pendaftar->update(['status' => $request->status]);
        
        return response()->json(['success' => true, 'message' => 'Status berhasil diupdate']);
    }
}