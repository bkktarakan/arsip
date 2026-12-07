<?php

namespace App\Http\Controllers;

use App\Models\KodeKlasifikasi;
use Illuminate\Http\Request;

class KodeKlasifikasiController extends Controller
{
    protected function checkManageAccess()
    {
        if (!auth()->check() || !auth()->user()->canManageKodeKlasifikasi()) {
            return redirect()->route('kode-klasifikasi.index')->with('error', 'Akses ditolak. Anda hanya memiliki izin untuk melihat daftar kode klasifikasi.');
        }
        return null;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = KodeKlasifikasi::withCount([
            'surats' => fn ($q) => $q->visibleTo($user),
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $kodeKlasifikasis = $query->orderBy('kode')->paginate(15)->withQueryString();
        $totalKlasifikasi = KodeKlasifikasi::count();

        return view('kode-klasifikasi.index', compact('kodeKlasifikasis', 'totalKlasifikasi'));
    }

    public function create()
    {
        if ($redirect = $this->checkManageAccess()) {
            return $redirect;
        }

        return view('kode-klasifikasi.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkManageAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:kode_klasifikasis,kode',
            'deskripsi' => 'required|string|max:255',
        ]);

        KodeKlasifikasi::create($validated);

        return redirect()->route('kode-klasifikasi.index')->with('success', 'Kode klasifikasi berhasil ditambahkan.');
    }

    public function edit(KodeKlasifikasi $kodeKlasifikasi)
    {
        if ($redirect = $this->checkManageAccess()) {
            return $redirect;
        }

        return view('kode-klasifikasi.edit', compact('kodeKlasifikasi'));
    }

    public function update(Request $request, KodeKlasifikasi $kodeKlasifikasi)
    {
        if ($redirect = $this->checkManageAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:kode_klasifikasis,kode,' . $kodeKlasifikasi->id,
            'deskripsi' => 'required|string|max:255',
        ]);

        $kodeKlasifikasi->update($validated);

        return redirect()->route('kode-klasifikasi.index')->with('success', 'Kode klasifikasi berhasil diperbarui.');
    }

    public function destroy(KodeKlasifikasi $kodeKlasifikasi)
    {
        if ($redirect = $this->checkManageAccess()) {
            return $redirect;
        }

        if ($kodeKlasifikasi->surats()->exists()) {
            return redirect()->route('kode-klasifikasi.index')->with('error', 'Kode klasifikasi tidak dapat dihapus karena telah digunakan pada arsip surat.');
        }

        $kodeKlasifikasi->delete();

        return redirect()->route('kode-klasifikasi.index')->with('success', 'Kode klasifikasi berhasil dihapus.');
    }
}
