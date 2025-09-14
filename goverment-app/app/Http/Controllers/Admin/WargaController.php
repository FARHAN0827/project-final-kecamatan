<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warga;
use App\Models\KartuKeluarga;

class WargaController extends Controller
{
    public function index()
    {
        $warga = Warga::with('kartuKeluarga')->paginate(10);
        return view('admin.warga.index', compact('warga'));
    }

    public function create()
    {
        $kartuKeluarga = KartuKeluarga::all();
        return view('admin.warga.create', compact('kartuKeluarga'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:wargas|size:16',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
            'agama' => 'required',
            'status_perkawinan' => 'required',
            'pekerjaan' => 'required',
            'kartu_keluarga_id' => 'required|exists:kartu_keluargas,id'
        ]);

        Warga::create($request->all());

        return redirect()->route('admin.warga.index')
            ->with('success', 'Data warga berhasil ditambahkan');
    }

    public function show(Warga $warga)
    {
        return view('admin.warga.show', compact('warga'));
    }

    public function edit(Warga $warga)
    {
        $kartuKeluarga = KartuKeluarga::all();
        return view('admin.warga.edit', compact('warga', 'kartuKeluarga'));
    }

    public function update(Request $request, Warga $warga)
    {
        $request->validate([
            'nik' => 'required|size:16|unique:wargas,nik,'.$warga->id,
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
            'agama' => 'required',
            'status_perkawinan' => 'required',
            'pekerjaan' => 'required',
            'kartu_keluarga_id' => 'required|exists:kartu_keluargas,id'
        ]);

        $warga->update($request->all());

        return redirect()->route('admin.warga.index')
            ->with('success', 'Data warga berhasil diperbarui');
    }

    public function destroy(Warga $warga)
    {
        $warga->delete();

        return redirect()->route('admin.warga.index')
            ->with('success', 'Data warga berhasil dihapus');
    }
    
    public function search(Request $request)
    {
        $search = $request->input('search');
        $warga = Warga::where('nik', 'like', "%$search%")
            ->orWhere('nama', 'like', "%$search%")
            ->paginate(10);
            
        return view('admin.warga.index', compact('warga'));
    }
}
