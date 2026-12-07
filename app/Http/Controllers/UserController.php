<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use App\Models\WilayahKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    protected function checkAdminAccess()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Menu Pegawai & Pengguna hanya dapat diakses oleh Administrator.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $query = User::with(['pegawai' => function ($q) {
            $q->with('wilayahKerja')->withCount('surats');
        }]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('pegawai', function ($pq) use ($search) {
                      $pq->where('nama', 'like', "%{$search}%")
                         ->orWhere('nip', 'like', "%{$search}%")
                         ->orWhere('jabatan', 'like', "%{$search}%")
                         ->orWhereHas('wilayahKerja', fn ($wq) => $wq->where('nama', 'like', "%{$search}%"));
                  });
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('wilayah_kerja_id')) {
            $wilkerId = $request->wilayah_kerja_id;
            $query->whereHas('pegawai', fn ($pq) => $pq->where('wilayah_kerja_id', $wilkerId));
        }

        $users = $query->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'petugas_arsip' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();

        // Pegawai lama yang belum memiliki akun login agar tetap terkelola dalam 1 halaman
        $unlinkedQuery = Pegawai::doesntHave('users')->with('wilayahKerja')->withCount('surats');
        if ($request->filled('search')) {
            $search = trim($request->search);
            $unlinkedQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }
        if ($request->filled('wilayah_kerja_id')) {
            $unlinkedQuery->where('wilayah_kerja_id', $request->wilayah_kerja_id);
        }
        $unlinkedPegawais = $request->filled('role') ? collect() : $unlinkedQuery->orderBy('nama')->get();

        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'petugas_arsip' => User::where('role', 'petugas_arsip')->count(),
            'pegawai' => User::where('role', 'pegawai')->count(),
            'unlinked' => Pegawai::doesntHave('users')->count(),
        ];

        return view('users.index', compact('users', 'stats', 'wilayahKerjas', 'unlinkedPegawais'));
    }

    public function create(Request $request)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();
        $unlinkedPegawais = Pegawai::doesntHave('users')->with('wilayahKerja')->orderBy('nama')->get();
        $prefillPegawai = $request->filled('pegawai_id')
            ? Pegawai::with('wilayahKerja')->find($request->pegawai_id)
            : null;

        return view('users.create', compact('wilayahKerjas', 'unlinkedPegawais', 'prefillPegawai'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,petugas_arsip,pegawai',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'nip' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:255',
            'wilayah_kerja_id' => 'nullable|exists:wilayah_kerjas,id',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $pegawaiId = $validated['pegawai_id'] ?? null;
            $hasPegawaiFields = $request->filled('nip') || $request->filled('jabatan') || $request->filled('wilayah_kerja_id');

            if ($pegawaiId) {
                if ($request->boolean('sync_pegawai') || $hasPegawaiFields) {
                    $pegawai = Pegawai::find($pegawaiId);
                    if ($pegawai) {
                        $pegawai->update([
                            'nama' => $validated['name'],
                            'nip' => $validated['nip'] ?? $pegawai->nip,
                            'jabatan' => $validated['jabatan'] ?? $pegawai->jabatan,
                            'wilayah_kerja_id' => $validated['wilayah_kerja_id'] ?? $pegawai->wilayah_kerja_id,
                        ]);
                    }
                }
            } elseif ($hasPegawaiFields || ($request->boolean('sync_pegawai') && $validated['role'] === 'pegawai')) {
                $pegawai = Pegawai::create([
                    'nama' => $validated['name'],
                    'nip' => $validated['nip'] ?? null,
                    'jabatan' => $validated['jabatan'] ?? null,
                    'wilayah_kerja_id' => $validated['wilayah_kerja_id'] ?? null,
                ]);
                $pegawaiId = $pegawai->id;
            }

            User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
                'pegawai_id' => $pegawaiId,
            ]);
        });

        return redirect()->route('users.index')->with('success', "Data pegawai & akun pengguna {$validated['name']} berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $user->load('pegawai.wilayahKerja');
        $wilayahKerjas = WilayahKerja::orderBy('nama')->get();

        return view('users.edit', compact('user', 'wilayahKerjas'));
    }

    public function update(Request $request, User $user)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:admin,petugas_arsip,pegawai',
            'pegawai_id' => 'nullable|exists:pegawais,id',
            'nip' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:255',
            'wilayah_kerja_id' => 'nullable|exists:wilayah_kerjas,id',
        ]);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Anda tidak dapat menurunkan role akun Administrator Anda sendiri.');
        }

        DB::transaction(function () use ($validated, $request, $user) {
            $hasPegawaiFields = $request->hasAny(['nip', 'jabatan', 'wilayah_kerja_id']) || $request->boolean('sync_pegawai');
            $pegawaiId = array_key_exists('pegawai_id', $validated) ? $validated['pegawai_id'] : $user->pegawai_id;

            if ($hasPegawaiFields) {
                $anyProfileValue = $request->filled('nip') || $request->filled('jabatan') || $request->filled('wilayah_kerja_id');

                if ($user->pegawai) {
                    $user->pegawai->update([
                        'nama' => $validated['name'],
                        'nip' => $validated['nip'] ?? null,
                        'jabatan' => $validated['jabatan'] ?? null,
                        'wilayah_kerja_id' => $validated['wilayah_kerja_id'] ?? null,
                    ]);
                    $pegawaiId = $user->pegawai->id;
                } elseif ($anyProfileValue || $validated['role'] === 'pegawai') {
                    $pegawai = Pegawai::create([
                        'nama' => $validated['name'],
                        'nip' => $validated['nip'] ?? null,
                        'jabatan' => $validated['jabatan'] ?? null,
                        'wilayah_kerja_id' => $validated['wilayah_kerja_id'] ?? null,
                    ]);
                    $pegawaiId = $pegawai->id;
                }
            }

            $userData = [
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'pegawai_id' => $pegawaiId,
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }

            $user->update($userData);
        });

        return redirect()->route('users.index')->with('success', "Data pegawai & akun pengguna {$user->fresh()->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang digunakan.');
        }

        $nama = $user->name;
        $pegawai = $user->pegawai;
        $user->delete();

        // Hapus data pegawai terkait jika tidak digunakan oleh akun lain maupun arsip surat
        if ($pegawai && !$pegawai->users()->exists() && !$pegawai->surats()->exists()) {
            $pegawai->delete();
        }

        return redirect()->route('users.index')->with('success', "Akun pengguna {$nama} berhasil dihapus.");
    }
}
