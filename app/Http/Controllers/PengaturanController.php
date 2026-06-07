<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::orderBy('group')->orderBy('label')->get()->groupBy('group');
        return view('pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        foreach ($request->settings as $key => $value) {
            Pengaturan::setValue($key, $value);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}