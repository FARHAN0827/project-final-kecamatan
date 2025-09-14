<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KartuKeluarga;
use App\Models\Warga;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class KartuKeluargaController extends Controller
{
    public function index()
    {
        $kartuKeluarga = KartuKeluarga::withCount('warga')->paginate(10);
        return view('admin.kartu-keluarga.index', compact('kartuKeluarga'));
    }

    public function create()
    {
        return view('admin.kartu-keluarga.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_kk' => 'required|unique:kartu_keluargas|size:16',
            'kepala_keluarga' => 'required',
            'alamat' => 'required',
            'rt' => 'required',
            'rw' => 'required',
            'kode_pos' => 'required',
            'kelurahan' => 'required',
            'kecamatan' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required'
        ]);

        KartuKeluarga::create($request->all());

        return redirect()->route('admin.kartu-keluarga.index')
            ->with('success', 'Kartu Keluarga berhasil ditambahkan');
    }

    public function show(KartuKeluarga $kartuKeluarga)
    {
        $warga = $kartuKeluarga->warga()->paginate(5);
        return view('admin.kartu-keluarga.show', compact('kartuKeluarga', 'warga'));
    }

    public function edit(KartuKeluarga $kartuKeluarga)
    {
        return view('admin.kartu-keluarga.edit', compact('kartuKeluarga'));
    }

    public function update(Request $request, KartuKeluarga $kartuKeluarga)
    {
        $request->validate([
            'no_kk' => 'required|size:16|unique:kartu_keluargas,no_kk,'.$kartuKeluarga->id,
            'kepala_keluarga' => 'required',
            'alamat' => 'required',
            'rt' => 'required',
            'rw' => 'required',
            'kode_pos' => 'required',
            'kelurahan' => 'required',
            'kecamatan' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required'
        ]);

        $kartuKeluarga->update($request->all());

        return redirect()->route('admin.kartu-keluarga.index')
            ->with('success', 'Kartu Keluarga berhasil diperbarui');
    }

    public function destroy(KartuKeluarga $kartuKeluarga)
    {
        $kartuKeluarga->delete();

        return redirect()->route('admin.kartu-keluarga.index')
            ->with('success', 'Kartu Keluarga berhasil dihapus');
    }
}
