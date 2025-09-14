<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
   public function index()
    {
        $settings = Setting::all();
        return view('admin.settings.index', compact('settings'));
    }

    // Menampilkan form untuk membuat setting baru
    public function create()
    {
        return view('admin.settings.create');
    }

    // Simpan setting baru
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|unique:settings,key',
            'value' => 'required|string',
        ]);

        Setting::create($request->only('key', 'value'));

        return redirect()->route('admin.setting.index')->with('success', 'Setting berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Setting $setting)
    {
        return view('admin.settings.edit', compact('setting'));
    }

    // Update setting
    public function update(Request $request, Setting $setting)
    {
        $request->validate([
            'key' => 'required|string|unique:settings,key,' . $setting->id,
            'value' => 'required|string',
        ]);

        $setting->update($request->only('key', 'value'));

        return redirect()->route('admin.setting.index')->with('success', 'Setting berhasil diupdate.');
    }

    // Hapus setting
    public function destroy(Setting $setting)
    {
        $setting->delete();
        return redirect()->route('admin.setting.index')->with('success', 'Setting berhasil dihapus.');
    }
}
