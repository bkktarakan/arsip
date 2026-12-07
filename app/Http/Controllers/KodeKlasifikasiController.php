<?php

namespace App\Http\Controllers;

use App\Models\KodeKlasifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KodeKlasifikasiController extends Controller
{
    protected function checkManageAccess()
    {
        if (!auth()->check() || !auth()->user()->canManageKodeKlasifikasi()) {
            return redirect()->route('kode-klasifikasi.index')->with('error', 'Akses ditolak. Anda hanya memiliki izin untuk melihat daftar kode klasifikasi.');
        }
        return null;
    }

    protected function getExistingHierarchyOptions(): array
    {
        $all = KodeKlasifikasi::orderBy('kode')->get([
            'kode_pokok',
            'pokok_masalah',
            'kode_sub',
            'sub_masalah',
        ]);

        $existingPokoks = [];
        $existingSubs = [];

        foreach ($all as $item) {
            if ($item->kode_pokok) {
                $kp = strtoupper(trim($item->kode_pokok));
                if (!isset($existingPokoks[$kp]) || (empty($existingPokoks[$kp]['pokok_masalah']) && !empty($item->pokok_masalah))) {
                    $existingPokoks[$kp] = [
                        'kode_pokok' => $kp,
                        'pokok_masalah' => $item->pokok_masalah ?? '',
                    ];
                }
            }

            if ($item->kode_pokok && $item->kode_sub) {
                $key = strtoupper(trim($item->kode_pokok)) . '.' . trim($item->kode_sub);
                if (!isset($existingSubs[$key]) || (empty($existingSubs[$key]['sub_masalah']) && !empty($item->sub_masalah))) {
                    $existingSubs[$key] = [
                        'kode_pokok' => strtoupper(trim($item->kode_pokok)),
                        'kode_sub' => trim($item->kode_sub),
                        'sub_masalah' => $item->sub_masalah ?? '',
                    ];
                }
            }
        }

        return [
            'existingPokoks' => array_values($existingPokoks),
            'existingSubs' => array_values($existingSubs),
        ];
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = KodeKlasifikasi::withCount([
            'surats' => fn ($q) => $q->visibleTo($user),
        ]);

        if ($request->filled('kode_pokok')) {
            $query->where('kode_pokok', strtoupper(trim($request->kode_pokok)));
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('kode_pokok', 'like', "%{$search}%")
                  ->orWhere('pokok_masalah', 'like', "%{$search}%")
                  ->orWhere('kode_sub', 'like', "%{$search}%")
                  ->orWhere('sub_masalah', 'like', "%{$search}%")
                  ->orWhere('kode_sub_sub', 'like', "%{$search}%")
                  ->orWhere('sub_sub_masalah', 'like', "%{$search}%");
            });
        }

        $kodeKlasifikasis = $query
            ->orderBy('kode_pokok')
            ->orderBy('kode_sub')
            ->orderBy('kode')
            ->paginate(50)
            ->withQueryString();
        $totalKlasifikasi = KodeKlasifikasi::count();
        $pokokOptions = $this->getExistingHierarchyOptions()['existingPokoks'];

        return view('kode-klasifikasi.index', compact('kodeKlasifikasis', 'totalKlasifikasi', 'pokokOptions'));
    }

    public function create()
    {
        if ($redirect = $this->checkManageAccess()) {
            return $redirect;
        }

        $options = $this->getExistingHierarchyOptions();

        return view('kode-klasifikasi.create', $options);
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkManageAccess()) {
            return $redirect;
        }

        // Mode struktur 3 tingkat (Pokok Masalah -> Sub Masalah -> Sub-sub Masalah)
        if ($request->filled('kode_pokok') || $request->has('sub_subs')) {
            $validated = $request->validate([
                'kode_pokok' => 'required|string|max:20',
                'pokok_masalah' => 'required|string|max:255',
                'kode_sub' => 'required|string|max:20',
                'sub_masalah' => 'required|string|max:255',
                'sub_subs' => 'required|array|min:1',
                'sub_subs.*.kode_sub_sub' => 'required|string|max:30',
                'sub_subs.*.sub_sub_masalah' => 'required|string|max:255',
            ], [
                'kode_pokok.required' => 'Kode Pokok Masalah wajib diisi (contoh: KP).',
                'pokok_masalah.required' => 'Uraian Pokok Masalah wajib diisi (contoh: Kepegawaian).',
                'kode_sub.required' => 'Kode Sub Masalah wajib diisi (contoh: 01).',
                'sub_masalah.required' => 'Uraian Sub Masalah wajib diisi (contoh: Pengadaan Pegawai).',
                'sub_subs.required' => 'Minimal 1 Sub-sub Masalah harus diisi.',
                'sub_subs.*.kode_sub_sub.required' => 'Kode Sub-sub Masalah wajib diisi (contoh: 01.01).',
                'sub_subs.*.sub_sub_masalah.required' => 'Uraian Sub-sub Masalah wajib diisi.',
            ]);

            $kodePokok = strtoupper(trim($validated['kode_pokok'], " .\t\n\r"));
            $pokokMasalah = trim($validated['pokok_masalah']);
            $kodeSub = trim($validated['kode_sub'], " .\t\n\r");
            $subMasalah = trim($validated['sub_masalah']);

            $recordsToCreate = [];
            $seenCodes = [];

            foreach ($validated['sub_subs'] as $idx => $item) {
                $kodeSubSub = KodeKlasifikasi::normalizeSubSubKode($kodeSub, $item['kode_sub_sub']);
                $subSubMasalah = trim($item['sub_sub_masalah']);
                $fullKode = KodeKlasifikasi::composeFullKode($kodePokok, $kodeSub, $kodeSubSub);

                if (in_array($fullKode, $seenCodes, true)) {
                    throw ValidationException::withMessages([
                        "sub_subs.{$idx}.kode_sub_sub" => "Kode {$fullKode} duplikat di dalam formulir.",
                    ]);
                }

                if (KodeKlasifikasi::where('kode', $fullKode)->exists()) {
                    throw ValidationException::withMessages([
                        "sub_subs.{$idx}.kode_sub_sub" => "Kode klasifikasi {$fullKode} sudah terdaftar di sistem.",
                    ]);
                }

                $seenCodes[] = $fullKode;
                $recordsToCreate[] = [
                    'kode' => $fullKode,
                    'kode_pokok' => $kodePokok,
                    'pokok_masalah' => $pokokMasalah,
                    'kode_sub' => $kodeSub,
                    'sub_masalah' => $subMasalah,
                    'kode_sub_sub' => $kodeSubSub,
                    'sub_sub_masalah' => $subSubMasalah,
                    'deskripsi' => $subSubMasalah,
                ];
            }

            DB::transaction(function () use ($recordsToCreate) {
                foreach ($recordsToCreate as $record) {
                    KodeKlasifikasi::create($record);
                }
            });

            $count = count($recordsToCreate);
            $msg = $count > 1
                ? "{$count} kode klasifikasi berhasil ditambahkan di bawah {$kodePokok}.{$kodeSub}."
                : "Kode klasifikasi {$recordsToCreate[0]['kode']} berhasil ditambahkan.";

            return redirect()->route('kode-klasifikasi.index')->with('success', $msg);
        }

        // Fallback mode langsung (kompatibilitas)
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

        $options = $this->getExistingHierarchyOptions();

        return view('kode-klasifikasi.edit', array_merge(compact('kodeKlasifikasi'), $options));
    }

    public function update(Request $request, KodeKlasifikasi $kodeKlasifikasi)
    {
        if ($redirect = $this->checkManageAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'kode_pokok' => 'required|string|max:20',
            'pokok_masalah' => 'required|string|max:255',
            'kode_sub' => 'required|string|max:20',
            'sub_masalah' => 'required|string|max:255',
            'kode_sub_sub' => 'required|string|max:30',
            'sub_sub_masalah' => 'required|string|max:255',
        ], [
            'kode_pokok.required' => 'Kode Pokok Masalah wajib diisi.',
            'pokok_masalah.required' => 'Uraian Pokok Masalah wajib diisi.',
            'kode_sub.required' => 'Kode Sub Masalah wajib diisi.',
            'sub_masalah.required' => 'Uraian Sub Masalah wajib diisi.',
            'kode_sub_sub.required' => 'Kode Sub-sub Masalah wajib diisi.',
            'sub_sub_masalah.required' => 'Uraian Sub-sub Masalah wajib diisi.',
        ]);

        $kodePokok = strtoupper(trim($validated['kode_pokok'], " .\t\n\r"));
        $pokokMasalah = trim($validated['pokok_masalah']);
        $kodeSub = trim($validated['kode_sub'], " .\t\n\r");
        $subMasalah = trim($validated['sub_masalah']);
        $kodeSubSub = KodeKlasifikasi::normalizeSubSubKode($kodeSub, $validated['kode_sub_sub']);
        $subSubMasalah = trim($validated['sub_sub_masalah']);
        $fullKode = KodeKlasifikasi::composeFullKode($kodePokok, $kodeSub, $kodeSubSub);

        $exists = KodeKlasifikasi::where('kode', $fullKode)
            ->where('id', '!=', $kodeKlasifikasi->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'kode_sub_sub' => "Kode klasifikasi {$fullKode} sudah digunakan oleh data lain.",
            ]);
        }

        $kodeKlasifikasi->update([
            'kode' => $fullKode,
            'kode_pokok' => $kodePokok,
            'pokok_masalah' => $pokokMasalah,
            'kode_sub' => $kodeSub,
            'sub_masalah' => $subMasalah,
            'kode_sub_sub' => $kodeSubSub,
            'sub_sub_masalah' => $subSubMasalah,
            'deskripsi' => $subSubMasalah,
        ]);

        return redirect()->route('kode-klasifikasi.index')->with('success', "Kode klasifikasi {$fullKode} berhasil diperbarui.");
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
