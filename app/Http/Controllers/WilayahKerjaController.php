<?php

namespace App\Http\Controllers;

use App\Models\WilayahKerja;
use Illuminate\Http\Request;

class WilayahKerjaController extends Controller
{
    protected function checkAdminAccess()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Menu Wilayah Kerja hanya dapat diakses oleh Administrator.');
        }
        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $query = WilayahKerja::withCount(['surats', 'pegawais']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $wilayahKerjas = $query->orderBy('nama')->paginate(15)->withQueryString();
        $totalWilker = WilayahKerja::count();

        return view('wilayah-kerja.index', compact('wilayahKerjas', 'totalWilker'));
    }

    public function create()
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        return view('wilayah-kerja.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
        ]);

        WilayahKerja::create($validated);

        return redirect()->route('wilayah-kerja.index')->with('success', 'Wilayah kerja berhasil ditambahkan.');
    }

    public function edit(WilayahKerja $wilayahKerja)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        return view('wilayah-kerja.edit', compact('wilayahKerja'));
    }

    public function update(Request $request, WilayahKerja $wilayahKerja)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
        ]);

        $wilayahKerja->update($validated);

        return redirect()->route('wilayah-kerja.index')->with('success', 'Wilayah kerja berhasil diperbarui.');
    }

    public function destroy(WilayahKerja $wilayahKerja)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        if ($wilayahKerja->surats()->exists()) {
            return redirect()->route('wilayah-kerja.index')->with('error', 'Wilayah kerja tidak dapat dihapus karena masih memiliki relasi data arsip surat.');
        }

        $wilayahKerja->delete();

        return redirect()->route('wilayah-kerja.index')->with('success', 'Wilayah kerja berhasil dihapus.');
    }
}
