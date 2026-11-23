<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Defense-in-Depth: rute user sudah dilindungi middleware `role:admin,super_admin`,
     * namun pengecekan ini sengaja dipertahankan agar controller tetap aman
     * bila suatu saat dipanggil dari rute yang lupa diberi middleware.
     */
    private function ensureAdmin(): void
    {
        if (! Auth::user()?->hasAdminAccess()) {
            abort(403, 'Akses ditolak. Hanya Administrator yang dapat mengelola data user.');
        }
    }

    /** Admin tidak boleh menyentuh akun super_admin (anti IDOR/privilege escalation). */
    private function ensureCanManage(User $target): void
    {
        if (! Auth::user()->canManageUser($target)) {
            abort(403, 'Akses ditolak: Anda tidak berwenang mengelola akun ini.');
        }
    }

    public function index()
    {
        $this->ensureAdmin();

        $users = User::query()
            // Akun super_admin tidak terlihat oleh admin biasa.
            ->when(! Auth::user()->isSuperAdmin(), fn ($q) => $q->where('role', '!=', User::ROLE_SUPER_ADMIN))
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('user.index', compact('users'));
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('user.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'nullable|email|max:255|unique:users,email',
            'password' => 'required|string|min:4',
            'role' => ['required', Rule::in(Auth::user()->assignableRoles())],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // 'role' tidak mass-assignable: assign secara eksplisit.
        $user = new User(collect($validated)->except('role')->all());
        $user->role = $validated['role'];
        $user->save();

        // Audit Trail: Catat penambahan user baru
        AuditLogger::log('CREATE', 'User', $user->id, [], [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->ensureAdmin();
        $this->ensureCanManage($user);

        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->ensureAdmin();
        $this->ensureCanManage($user);

        if ($user->is(Auth::user()) && $request->input('role') !== $user->role) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username,'.$user->id,
            'email' => 'nullable|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:4',
            'role' => ['required', Rule::in(Auth::user()->assignableRoles())],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->fill(collect($validated)->except('role')->all());
        // 'role' tidak mass-assignable: assign secara eksplisit.
        $user->role = $validated['role'];
        $user->save();

        // Audit Trail: Deteksi kolom yang berubah
        $changes = $user->getChanges();
        unset($changes['updated_at'], $changes['password'], $changes['remember_token']);

        if (! empty($changes)) {
            $old = array_intersect_key($user->getOriginal(), $changes);
            AuditLogger::log('UPDATE', 'User', $user->id, $old, $changes);
        }

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->ensureAdmin();
        $this->ensureCanManage($user);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Akun Super Admin tidak dapat dihapus.');
        }

        if (! Auth::user()->canDeleteUser($user)) {
            return back()->with('error', 'Akun Administrator hanya dapat dihapus oleh Super Admin.');
        }

        // Audit Trail: Buat snapshot sebelum entitas dihapus
        $userData = [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        ];
        $userId = $user->id;

        $user->delete();

        AuditLogger::log('DELETE', 'User', $userId, $userData, []);

        return redirect()->route('user.index')->with('success', 'User petugas berhasil dihapus.');
    }
}
