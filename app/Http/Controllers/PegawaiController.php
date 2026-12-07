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

        $query = Pegawai::with('wilayahKerja')->withCount('surats');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('wilayah_kerja_id')) {
            $query->where('wilayah_kerja_id', $request->wilayah_kerja_id);
        }

        $pegawais = $query->orderBy('nama')->paginate(15)->withQueryString();
        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();
        $totalPegawai = Pegawai::count();

        return view('pegawai.index', compact('pegawais', 'wilayahKerjas', 'totalPegawai'));
    }

    public function create()
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();

        return view('pegawai.create', compact('wilayahKerjas'));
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

        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}
