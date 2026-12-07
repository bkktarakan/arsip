<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    protected function checkAdminAccess()
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Menu Akun Pengguna hanya dapat diakses oleh Administrator.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $query = User::with('pegawai.wilayahKerja');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('pegawai', function ($pq) use ($search) {
                      $pq->where('nama', 'like', "%{$search}%")
                         ->orWhere('nip', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'petugas_arsip' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'petugas_arsip' => User::where('role', 'petugas_arsip')->count(),
            'pegawai' => User::where('role', 'pegawai')->count(),
        ];

        return view('users.index', compact('users', 'stats'));
    }

    public function create()
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $pegawais = Pegawai::with('wilayahKerja')->orderBy('nama')->get();

        return view('users.create', compact('pegawais'));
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
        ]);

        User::create($validated);

        return redirect()->route('users.index')->with('success', "Akun pengguna {$validated['name']} berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        if ($redirect = $this->checkAdminAccess()) {
            return $redirect;
        }

        $pegawais = Pegawai::with('wilayahKerja')->orderBy('nama')->get();

        return view('users.edit', compact('user', 'pegawais'));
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
        ]);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Anda tidak dapat menurunkan role akun Administrator Anda sendiri.');
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', "Akun pengguna {$user->name} berhasil diperbarui.");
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
        $user->delete();

        return redirect()->route('users.index')->with('success', "Akun pengguna {$nama} berhasil dihapus.");
    }
}
