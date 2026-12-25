<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = trim((string) $request->query('role', ''));

        if (! in_array($role, config('portal.roles', ['admin', 'editor']), true)) {
            $role = '';
        }

        $users = User::query()
            ->withCount('beritas')
            ->when($q !== '', function (Builder $query) use ($q) {
                $like = '%' . mb_strtolower($q) . '%';

                $query->where(function (Builder $sub) use ($like) {
                    $sub->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$like]);
                });
            })
            ->when($role !== '', fn (Builder $query) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role'));
    }

    public function create(): View
    {
        $user = new User(['role' => 'editor']);

        return view('admin.users.create', compact('user'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::query()->create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        if ($user->isAdmin() && ($data['role'] ?? $user->role) !== 'admin') {
            $otherAdminExists = User::query()
                ->where('role', 'admin')
                ->whereKeyNot($user->getKey())
                ->exists();

            if (! $otherAdminExists) {
                return back()
                    ->withInput()
                    ->with('error', 'Tidak dapat menurunkan peran Super Admin terakhir.');
            }
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->isAdmin()) {
            $otherAdminExists = User::query()
                ->where('role', 'admin')
                ->whereKeyNot($user->getKey())
                ->exists();

            if (! $otherAdminExists) {
                return back()->with('error', 'Tidak dapat menghapus Super Admin terakhir.');
            }
        }

        if ($user->beritas()->exists()) {
            return back()->with('error', 'Pengguna masih memiliki berita. Pindahkan atau hapus beritanya terlebih dahulu.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
