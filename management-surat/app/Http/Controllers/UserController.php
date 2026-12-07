<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderByRaw("CASE role WHEN 'admin' THEN 0 WHEN 'operator' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
            'total' => User::count(),
            'filteredTotal' => $users->total(),
            'adminCount' => User::where('role', 'admin')->count(),
            'operatorCount' => User::where('role', 'operator')->count(),
            'viewerCount' => User::where('role', 'viewer')->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizeAdmin($request);

        return view('users.create', [
            'user' => new User(['role' => 'operator']),
            'roles' => User::ROLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $user = User::create($this->validated($request));

        ActivityLog::record('user_create', "Menambahkan pengguna {$user->name} ({$user->email})", $user);

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Request $request, User $user): View
    {
        $this->authorizeAdmin($request);

        return view('users.edit', [
            'user' => $user,
            'roles' => User::ROLES,
            'isSelf' => $request->user()->is($user),
            'isLastAdmin' => $this->isLastAdmin($user),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $this->validated($request, $user);

        if ($request->user()->is($user) && $data['role'] !== 'admin') {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat menurunkan peran akun sendiri.',
            ]);
        }

        if ($data['role'] !== 'admin' && $this->isLastAdmin($user)) {
            throw ValidationException::withMessages([
                'role' => 'Minimal harus ada satu akun Administrator.',
            ]);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        ActivityLog::record('user_update', "Memperbarui pengguna {$user->name} ({$user->email})", $user);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'password' => 'kata sandi baru',
        ]);

        $user->update(['password' => $data['password']]);

        ActivityLog::record('password_reset', "Reset kata sandi pengguna {$user->name}", $user);

        return redirect()
            ->route('users.edit', $user)
            ->with('success', 'Kata sandi '.$user->name.' berhasil direset.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAdmin($request);

        if ($request->user()->is($user)) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($this->isLastAdmin($user)) {
            return back()->with('error', 'Administrator terakhir tidak dapat dihapus.');
        }

        ActivityLog::record('user_delete', "Menghapus pengguna {$user->name} ({$user->email})", $user);

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => [
                $user ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(User::PERMISSIONS))],
        ], [], [
            'name' => 'nama',
            'email' => 'email',
            'role' => 'peran',
            'password' => 'kata sandi',
        ]);
    }

    private function isLastAdmin(User $user): bool
    {
        return $user->isAdmin() && User::where('role', 'admin')->count() <= 1;
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->canManageUsers(), 403, 'Hanya pengguna dengan izin kelola pengguna yang dapat mengelola pengguna.');
    }
}
