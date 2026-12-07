<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\WilayahKerja;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    protected function checkAdminAccess()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Menu Pegawai & Staf hanya dapat diakses oleh Administrator.');
        }
        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        return redirect()->route('users.index', $request->only(['search', 'wilayah_kerja_id']));
    }

    public function create()
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        return redirect()->route('users.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:255',
            'wilayah_kerja_id' => 'nullable|exists:wilayah_kerjas,id',
        ]);

        Pegawai::create($validated);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function edit(Pegawai $pegawai)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();

        return view('pegawai.edit', compact('pegawai', 'wilayahKerjas'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:255',
            'wilayah_kerja_id' => 'nullable|exists:wilayah_kerjas,id',
        ]);

        $pegawai->update($validated);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        if ($pegawai->surats()->exists()) {
            return redirect()->route('users.index')->with('error', 'Data pegawai tidak dapat dihapus karena masih terkait dengan arsip surat.');
        }

        $pegawai->delete();

        return redirect()->route('users.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}
