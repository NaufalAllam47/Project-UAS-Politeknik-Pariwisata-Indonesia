@extends('layouts.admin')

@section('title', 'Pengguna Admin')

@section('content')
    <x-admin.page-header
        title="Pengguna Panel Admin"
        description="Kelola akun admin dan editor yang dapat mengakses panel manajemen konten."
    >
        <x-button :href="route('admin.users.create')" variant="gold" size="sm" icon="plus">Tambah Pengguna</x-button>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-5 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email pengguna..." class="field-input pl-10" aria-label="Cari pengguna">
        </div>
        <select name="role" class="field-input sm:w-48" aria-label="Filter peran">
            <option value="">Semua Peran</option>
            <option value="admin" @selected($role === 'admin')>Super Admin</option>
            <option value="editor" @selected($role === 'editor')>Editor / Humas</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="filter" class="h-3.5 w-3.5" />
                Terapkan
            </button>
            @if ($q !== '' || $role !== '')
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Pengguna</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Peran</th>
                        <th scope="col" class="px-4 py-3 text-center font-semibold">Berita Ditulis</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Terdaftar</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#0F2A44] text-xs font-bold text-white">
                                        {{ \App\Support\Media::initials($user->name) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="flex items-center gap-2 font-semibold text-[#0F2A44]">
                                            <span class="truncate">{{ $user->name }}</span>
                                            @if ($user->is(auth()->user()))
                                                <x-badge variant="gold">Anda</x-badge>
                                            @endif
                                        </p>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($user->isAdmin())
                                    <x-badge variant="navy">Super Admin</x-badge>
                                @else
                                    <x-badge variant="outline">Editor / Humas</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-600 tabular-nums">{{ $user->beritas_count }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-500 tabular-nums">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    @if (! $user->is(auth()->user()))
                                        <x-admin.delete-button
                                            :action="route('admin.users.destroy', $user)"
                                            label="Hapus"
                                            :confirm="'Hapus pengguna ' . $user->name . '? Tindakan ini tidak dapat dibatalkan.'"
                                        />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="users" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">{{ $q !== '' || $role !== '' ? 'Tidak ada pengguna yang cocok' : 'Belum ada pengguna' }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $q !== '' || $role !== '' ? 'Coba ubah kata kunci atau filter peran.' : 'Tambahkan akun admin atau editor baru.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links('pagination.tailwind') }}
@endsection
