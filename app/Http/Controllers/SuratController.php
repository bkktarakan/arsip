<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\KodeKlasifikasi;
use App\Models\Pegawai;
use App\Models\Surat;
use App\Models\WilayahKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    protected function authorizeSuratAccess(Surat $surat)
    {
        if (!auth()->check() || !auth()->user()->canAccessSurat($surat)) {
            return redirect()->route('surats.index')->with('error', 'Akses ditolak. Anda hanya dapat mengakses data surat milik Anda sendiri.');
        }

        return null;
    }

    protected function buildFilteredIndexQuery(Request $request)
    {
        $query = Surat::visibleTo(auth()->user())->with(['wilayahKerja', 'kodeKlasifikasi', 'pegawai', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('indeks_berkas', 'like', "%{$search}%")
                  ->orWhere('isi_ringkas', 'like', "%{$search}%")
                  ->orWhere('no_filing_cabinet', 'like', "%{$search}%")
                  ->orWhere('no_folder', 'like', "%{$search}%")
                  ->orWhere(function ($nq) use ($search) {
                      $nq->whereNomorSuratLike($search);
                  })
                  ->orWhere(function ($tq) use ($search) {
                      $tq->whereTanggalLike($search);
                  })
                  ->orWhereHas('pegawai', function ($pq) use ($search) {
                      $pq->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('kodeKlasifikasi', function ($kq) use ($search) {
                      $kq->where('deskripsi', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('wilayah_kerja_id')) {
            $query->where('wilayah_kerja_id', $request->wilayah_kerja_id);
        }

        if ($request->filled('jenis_surat')) {
            $query->where('jenis_surat', $request->jenis_surat);
        }

        if ($request->filled('sifat_surat')) {
            $query->where('sifat_surat', $request->sifat_surat);
        }

        if ($request->filled('kode_klasifikasi_id')) {
            $query->where('kode_klasifikasi_id', $request->kode_klasifikasi_id);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_surat', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_surat', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('tanggal_surat')) {
            $query->whereDate('tanggal_surat', $request->tanggal_surat);
        }

        if ($request->filled('no_berkas')) {
            $query->whereNomorSuratLike($request->no_berkas);
        }

        if ($request->filled('hal')) {
            $hal = $request->hal;
            $query->where(function ($q) use ($hal) {
                $q->where('indeks_berkas', 'like', "%{$hal}%")
                  ->orWhere('isi_ringkas', 'like', "%{$hal}%");
            });
        }

        if ($request->filled('asal_naskah')) {
            $asal = $request->asal_naskah;
            $query->where(function ($q) use ($asal) {
                $q->whereHas('pegawai', function ($pq) use ($asal) {
                    $pq->where('nama', 'like', "%{$asal}%")
                       ->orWhere('jabatan', 'like', "%{$asal}%");
                })->orWhereHas('wilayahKerja', function ($wq) use ($asal) {
                    $wq->where('nama', 'like', "%{$asal}%");
                });
            });
        }

        if ($request->filled('status_kirim')) {
            $query->where('jenis_surat', $request->status_kirim);
        }

        if ($request->filled('status_berkas')) {
            if ($request->status_berkas === 'ada') {
                $query->whereNotNull('no_filing_cabinet')->where('no_filing_cabinet', '!=', '');
            } elseif ($request->status_berkas === 'tidak_ada') {
                $query->where(function ($q) {
                    $q->whereNull('no_filing_cabinet')->orWhere('no_filing_cabinet', '');
                });
            } else {
                $query->where('sifat_surat', $request->status_berkas);
            }
        }

        if ($request->filled('lampiran_status')) {
            if ($request->lampiran_status === 'belum') {
                $query->where(function ($q) {
                    $q->whereNull('file_path')->orWhere('file_path', '');
                });
            } elseif ($request->lampiran_status === 'ada') {
                $query->whereNotNull('file_path')->where('file_path', '!=', '');
            }
        }

        return $query;
    }

    public function index(Request $request)
    {
        $query = $this->buildFilteredIndexQuery($request);

        // Build stats without jenis_surat filter so toggle counts stay accurate across tabs
        $statsRequest = clone $request;
        $statsRequest->query->remove('jenis_surat');
        $statsBaseQuery = $this->buildFilteredIndexQuery($statsRequest);
        $stats = [
            'total' => (clone $statsBaseQuery)->count(),
            'masuk' => (clone $statsBaseQuery)->where('jenis_surat', 'Masuk')->count(),
            'keluar' => (clone $statsBaseQuery)->where('jenis_surat', 'Keluar')->count(),
            'total_halaman' => (clone $query)->sum('jumlah_hal') ?: 0,
        ];

        $perPage = in_array((int)$request->input('per_page'), [10, 15, 25, 50, 100]) ? (int)$request->input('per_page') : 10;
        $surats = $query->orderBy('no_berkas', 'asc')->orderBy('id', 'asc')->paginate($perPage)->withQueryString();
        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();
        $kodeKlasifikasis = KodeKlasifikasi::orderBy('kode')->get();

        return view('surats.index', compact('surats', 'wilayahKerjas', 'kodeKlasifikasis', 'stats', 'perPage'));
    }

    public function export(Request $request)
    {
        $surats = $this->buildFilteredIndexQuery($request)
            ->orderBy('tanggal_surat', 'desc')
            ->orderBy('no_berkas', 'desc')
            ->get();

        $filename = 'agenda-surat-' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($surats) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter Indonesia dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nomor Surat',
                'Tanggal Surat',
                'Tanggal Diterima',
                'Jenis Naskah',
                'Sifat Surat',
                'Kode Klasifikasi',
                'Uraian Klasifikasi',
                'Indeks Berkas / Perihal',
                'Isi Ringkas',
                'Pencipta / Pengirim',
                'Wilayah Kerja',
                'Tingkat Perkembangan',
                'Jumlah Lembar',
                'Filing Cabinet',
                'No Laci',
                'No Folder',
                'Keterangan',
                'Dicatat Oleh',
            ]);

            foreach ($surats as $idx => $s) {
                fputcsv($handle, [
                    $idx + 1,
                    $s->nomor_surat,
                    $s->tanggal_surat?->format('Y-m-d') ?? '',
                    $s->tanggal_surat_diterima?->format('Y-m-d') ?? '',
                    $s->jenis_surat,
                    $s->sifat_surat,
                    $s->kodeKlasifikasi?->kode ?? '',
                    $s->kodeKlasifikasi?->deskripsi ?? '',
                    $s->indeks_berkas,
                    $s->isi_ringkas ?? '',
                    $s->pegawai?->nama ?? 'Instansi Eksternal',
                    $s->wilayahKerja?->nama ?? '',
                    $s->tingkat_perkembangan,
                    $s->jumlah_hal,
                    $s->no_filing_cabinet ?? '',
                    $s->no_laci ?? '',
                    $s->no_folder ?? '',
                    $s->keterangan ?? '',
                    $s->creator?->name ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function create(Request $request)
    {
        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();
        $kodeKlasifikasis = KodeKlasifikasi::orderBy('kode')->get();
        $pegawais = Pegawai::with('wilayahKerja')->orderBy('nama')->get();
        $jenisSurat = $request->query('jenis_surat', 'Masuk');

        return view('surats.create', compact('wilayahKerjas', 'kodeKlasifikasis', 'pegawais', 'jenisSurat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_surat' => 'required|date',
            'wilayah_kerja_id' => 'required|exists:wilayah_kerjas,id',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'kode_klasifikasi_id' => 'required|exists:kode_klasifikasis,id',
            'indeks_berkas' => 'required|string',
            'isi_ringkas' => 'nullable|string',
            'tanggal_surat_diterima' => 'nullable|date',
            'tingkat_perkembangan' => 'required|in:Asli,Copy,Salinan',
            'jumlah_hal' => 'required|integer|min:1',
            'no_filing_cabinet' => 'nullable|string|max:255',
            'no_laci' => 'nullable|string|max:255',
            'no_folder' => 'nullable|string|max:255',
            'sifat_surat' => 'required|in:Biasa,Terbatas,Rahasia,Sangat Rahasia',
            'jenis_surat' => 'required|in:Masuk,Keluar',
            'keterangan' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        unset($validated['lampiran']);

        if ($validated['jenis_surat'] === 'Keluar') {
            $validated['tanggal_surat_diterima'] = null;
        }

        // If logged in as Pegawai, physical location is managed by Petugas Arsip
        if (auth()->check() && !auth()->user()->canManageLokasiFisik()) {
            $validated['no_filing_cabinet'] = null;
            $validated['no_laci'] = null;
            $validated['no_folder'] = null;
            $validated['keterangan'] = null;
        }

        // Petugas selain Admin & Petugas Arsip otomatis mencatat surat atas nama dirinya sendiri
        if (auth()->check() && !auth()->user()->canViewAllSurats()) {
            $validated['pegawai_id'] = auth()->user()->pegawai_id;
        }

        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $validated['file_path'] = Storage::disk('local')->putFile('surats', $file);
            $validated['file_original_name'] = $file->getClientOriginalName();
        }

        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();

        $surat = DB::transaction(function () use ($validated) {
            $tahun = Carbon::parse($validated['tanggal_surat'])->year;
            $noTerakhir = Surat::whereYear('tanggal_surat', $tahun)->lockForUpdate()->max('no_berkas');
            $validated['no_berkas'] = ($noTerakhir ?? 0) + 1;

            $kode = KodeKlasifikasi::find($validated['kode_klasifikasi_id'])?->kode ?? '-';
            $validated['nomor_surat'] = AppSetting::formatNomorSurat(
                $kode,
                $validated['no_berkas'],
                $validated['tanggal_surat']
            );

            return Surat::create($validated);
        });

        $surat->load('kodeKlasifikasi');
        $nomorSurat = $surat->nomor_surat;

        return redirect()
            ->route('surats.show', $surat)
            ->with('success', "Data agenda surat berhasil disimpan. Nomor Surat : {$nomorSurat}")
            ->with('created_nomor_surat', $nomorSurat);
    }

    public function show(Surat $surat)
    {
        if ($redirect = $this->authorizeSuratAccess($surat)) {
            return $redirect;
        }

        $surat->load(['wilayahKerja', 'kodeKlasifikasi', 'pegawai', 'creator', 'updater']);

        // Adjacent items for convenient next/previous navigation
        $prevSurat = Surat::visibleTo(auth()->user())->where('id', '<', $surat->id)->orderBy('id', 'desc')->first();
        $nextSurat = Surat::visibleTo(auth()->user())->where('id', '>', $surat->id)->orderBy('id', 'asc')->first();

        return view('surats.show', compact('surat', 'prevSurat', 'nextSurat'));
    }

    public function lampiran(Request $request, Surat $surat)
    {
        if ($redirect = $this->authorizeSuratAccess($surat)) {
            return $redirect;
        }

        if (!$surat->file_path || !Storage::disk('local')->exists($surat->file_path)) {
            abort(404, 'File lampiran tidak ditemukan.');
        }

        $downloadName = $surat->file_original_name ?: basename($surat->file_path);

        if ($request->boolean('download')) {
            return Storage::disk('local')->download($surat->file_path, $downloadName);
        }

        return Storage::disk('local')->response($surat->file_path, $downloadName);
    }

    public function edit(Surat $surat)
    {
        if ($redirect = $this->authorizeSuratAccess($surat)) {
            return $redirect;
        }

        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();
        $kodeKlasifikasis = KodeKlasifikasi::orderBy('kode')->get();
        $pegawais = Pegawai::with('wilayahKerja')->orderBy('nama')->get();

        return view('surats.edit', compact('surat', 'wilayahKerjas', 'kodeKlasifikasis', 'pegawais'));
    }

    public function update(Request $request, Surat $surat)
    {
        if ($redirect = $this->authorizeSuratAccess($surat)) {
            return $redirect;
        }

        $validated = $request->validate([
            'tanggal_surat' => 'required|date',
            'wilayah_kerja_id' => 'required|exists:wilayah_kerjas,id',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'kode_klasifikasi_id' => 'required|exists:kode_klasifikasis,id',
            'indeks_berkas' => 'required|string',
            'isi_ringkas' => 'nullable|string',
            'tanggal_surat_diterima' => 'nullable|date',
            'tingkat_perkembangan' => 'required|in:Asli,Copy,Salinan',
            'jumlah_hal' => 'required|integer|min:1',
            'no_filing_cabinet' => 'nullable|string|max:255',
            'no_laci' => 'nullable|string|max:255',
            'no_folder' => 'nullable|string|max:255',
            'sifat_surat' => 'required|in:Biasa,Terbatas,Rahasia,Sangat Rahasia',
            'jenis_surat' => 'required|in:Masuk,Keluar',
            'keterangan' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'hapus_lampiran' => 'nullable|boolean',
        ]);

        unset($validated['lampiran'], $validated['hapus_lampiran']);

        if ($validated['jenis_surat'] === 'Keluar') {
            $validated['tanggal_surat_diterima'] = null;
        }

        // If logged in as Pegawai, preserve existing physical archive locations managed by Petugas Arsip
        if (auth()->check() && !auth()->user()->canManageLokasiFisik()) {
            $validated['no_filing_cabinet'] = $surat->no_filing_cabinet;
            $validated['no_laci'] = $surat->no_laci;
            $validated['no_folder'] = $surat->no_folder;
            $validated['keterangan'] = $surat->keterangan;
        }

        if (auth()->check() && !auth()->user()->canViewAllSurats()) {
            $validated['pegawai_id'] = auth()->user()->pegawai_id;
        }

        if ($request->boolean('hapus_lampiran') && $surat->file_path) {
            Storage::disk('local')->delete($surat->file_path);
            $validated['file_path'] = null;
            $validated['file_original_name'] = null;
        }

        if ($request->hasFile('lampiran')) {
            if ($surat->file_path) {
                Storage::disk('local')->delete($surat->file_path);
            }
            $file = $request->file('lampiran');
            $validated['file_path'] = Storage::disk('local')->putFile('surats', $file);
            $validated['file_original_name'] = $file->getClientOriginalName();
        }

        $validated['updated_by'] = auth()->id();

        $surat->update($validated);

        return redirect()->route('surats.show', $surat)->with('success', 'Data surat berhasil diperbarui.');
    }

    public function destroy(Surat $surat)
    {
        if (!auth()->check() || !auth()->user()->canManageLokasiFisik()) {
            return redirect()->route('surats.index')->with('error', 'Akses ditolak. Hanya Administrator dan Petugas Arsip yang dapat menghapus data surat.');
        }

        if ($surat->file_path) {
            Storage::disk('local')->delete($surat->file_path);
        }

        $surat->delete();

        return redirect()->route('surats.index')->with('success', 'Data surat berhasil dihapus.');
    }

    public function cetak(Request $request)
    {
        if (!auth()->check() || !auth()->user()->canViewAllSurats()) {
            return redirect()->route('surats.index')->with('error', 'Akses ditolak. Fitur Cetak Buku Agenda hanya dapat diakses oleh Administrator dan Petugas Arsip.');
        }

        $query = Surat::visibleTo(auth()->user())->with(['wilayahKerja', 'kodeKlasifikasi', 'pegawai']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('indeks_berkas', 'like', "%{$search}%")
                  ->orWhere('isi_ringkas', 'like', "%{$search}%")
                  ->orWhere(function ($nq) use ($search) {
                      $nq->whereNomorSuratLike($search);
                  });
            });
        }

        if ($request->filled('wilayah_kerja_id')) {
            $query->where('wilayah_kerja_id', $request->wilayah_kerja_id);
        }

        if ($request->filled('jenis_surat')) {
            $query->where('jenis_surat', $request->jenis_surat);
        }

        if ($request->filled('sifat_surat')) {
            $query->where('sifat_surat', $request->sifat_surat);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_surat', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_surat', '<=', $request->tanggal_sampai);
        }

        $surats = $query->orderBy('no_berkas', 'asc')->get();
        $selectedWilker = $request->filled('wilayah_kerja_id')
            ? WilayahKerja::find($request->wilayah_kerja_id)
            : null;

        return view('surats.cetak', compact('surats', 'request', 'selectedWilker'));
    }

    public function cetakLembar(Surat $surat)
    {
        if ($redirect = $this->authorizeSuratAccess($surat)) {
            return $redirect;
        }

        $surat->load(['wilayahKerja', 'kodeKlasifikasi', 'pegawai']);

        return view('surats.cetak-lembar', compact('surat'));
    }

    public function liveSearch(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([
                'surats' => [],
                'pegawais' => [],
                'klasifikasis' => [],
            ]);
        }

        $surats = Surat::visibleTo(auth()->user())
            ->with(['wilayahKerja', 'kodeKlasifikasi', 'pegawai'])
            ->where(function ($query) use ($q) {
                $query->where('indeks_berkas', 'like', "%{$q}%")
                      ->orWhere('isi_ringkas', 'like', "%{$q}%")
                      ->orWhere('no_filing_cabinet', 'like', "%{$q}%")
                      ->orWhere('no_folder', 'like', "%{$q}%")
                      ->orWhere(function ($nq) use ($q) {
                          $nq->whereNomorSuratLike($q);
                      })
                      ->orWhere(function ($tq) use ($q) {
                          $tq->whereTanggalLike($q);
                      })
                      ->orWhereHas('pegawai', function ($pq) use ($q) {
                          $pq->where('nama', 'like', "%{$q}%")
                             ->orWhere('nip', 'like', "%{$q}%");
                      })
                      ->orWhereHas('kodeKlasifikasi', function ($kq) use ($q) {
                          $kq->where('deskripsi', 'like', "%{$q}%");
                      });
            })
            ->latest('tanggal_surat')
            ->limit(6)
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'no_berkas' => $s->no_berkas,
                    'nomor_surat' => $s->nomor_surat,
                    'jenis' => $s->jenis_surat,
                    'sifat' => $s->sifat_surat,
                    'tanggal' => $s->tanggal_surat->format('d/m/Y'),
                    'indeks' => $s->indeks_berkas,
                    'wilker' => $s->wilayahKerja->nama ?? '-',
                    'pegawai' => $s->pegawai->nama ?? '-',
                    'kode' => $s->kodeKlasifikasi->kode ?? '-',
                    'url' => route('surats.show', $s),
                ];
            });

        $pegawais = auth()->check() && auth()->user()->isAdmin()
            ? Pegawai::where('nama', 'like', "%{$q}%")
                ->orWhere('nip', 'like', "%{$q}%")
                ->orWhere('jabatan', 'like', "%{$q}%")
                ->limit(4)
                ->get(['id', 'nama', 'nip', 'jabatan'])
            : collect();

        $klasifikasis = KodeKlasifikasi::where('kode', 'like', "%{$q}%")
            ->orWhere('deskripsi', 'like', "%{$q}%")
            ->limit(4)
            ->get(['id', 'kode', 'deskripsi']);

        return response()->json([
            'surats' => $surats,
            'pegawais' => $pegawais,
            'klasifikasis' => $klasifikasis,
        ]);
    }

    public function rekapKlasifikasi(Request $request)
    {
        $data = $this->buildRekapKlasifikasiData($request);

        return view('surats.rekap-klasifikasi', $data);
    }

    public function cetakRekapKlasifikasi(Request $request)
    {
        $data = $this->buildRekapKlasifikasiData($request);

        return view('surats.cetak-rekap-klasifikasi', $data);
    }

    private function buildRekapKlasifikasiData(Request $request): array
    {
        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();

        $query = KodeKlasifikasi::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $user = auth()->user();
        $suratFilter = function ($q) use ($request, $user) {
            $q->visibleTo($user);
            if ($request->filled('wilayah_kerja_id')) {
                $q->where('wilayah_kerja_id', $request->wilayah_kerja_id);
            }
            if ($request->filled('jenis_surat')) {
                $q->where('jenis_surat', $request->jenis_surat);
            }
            if ($request->filled('tanggal_dari')) {
                $q->whereDate('tanggal_surat', '>=', $request->tanggal_dari);
            }
            if ($request->filled('tanggal_sampai')) {
                $q->whereDate('tanggal_surat', '<=', $request->tanggal_sampai);
            }
        };

        $klasifikasis = $query->with(['surats' => function ($q) use ($suratFilter) {
                $suratFilter($q);
                $q->with(['wilayahKerja', 'pegawai'])->orderBy('no_berkas', 'asc');
            }])
            ->orderBy('kode')
            ->get();

        $rekapData = $klasifikasis->map(function ($k) {
            $surats = $k->surats;
            $total = $surats->count();
            $masuk = $surats->where('jenis_surat', 'Masuk')->count();
            $keluar = $surats->where('jenis_surat', 'Keluar')->count();
            $lembar = $surats->sum('jumlah_hal');

            return (object) [
                'id' => $k->id,
                'kode' => $k->kode,
                'deskripsi' => $k->deskripsi,
                'total_surat' => $total,
                'total_masuk' => $masuk,
                'total_keluar' => $keluar,
                'total_lembar' => $lembar,
                'surats' => $surats,
            ];
        });

        $semuaKode = $request->boolean('semua_kode', false);
        if (!$semuaKode) {
            $rekapData = $rekapData->filter(fn ($item) => $item->total_surat > 0)->values();
        }

        $grandTotalSurat = $rekapData->sum('total_surat');
        $grandTotalMasuk = $rekapData->sum('total_masuk');
        $grandTotalKeluar = $rekapData->sum('total_keluar');
        $grandTotalLembar = $rekapData->sum('total_lembar');
        $totalKlasifikasiAktif = $rekapData->where('total_surat', '>', 0)->count();

        $selectedWilker = $request->filled('wilayah_kerja_id')
            ? WilayahKerja::find($request->wilayah_kerja_id)
            : null;

        $kepalaBalai = Pegawai::where('jabatan', 'like', '%Kepala Balai%')->first();
        $petugasPenandatangan = auth()->user()?->pegawai;

        return compact(
            'rekapData',
            'wilayahKerjas',
            'request',
            'grandTotalSurat',
            'grandTotalMasuk',
            'grandTotalKeluar',
            'grandTotalLembar',
            'totalKlasifikasiAktif',
            'selectedWilker',
            'kepalaBalai',
            'petugasPenandatangan'
        );
    }
}
