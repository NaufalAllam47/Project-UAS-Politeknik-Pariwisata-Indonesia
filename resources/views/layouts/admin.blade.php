@php
    $adminUser = auth()->user();
    $navBase = 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors';
    $navActive = 'bg-white/10 text-white ring-1 ring-white/10';
    $navIdle = 'text-slate-300/80 hover:bg-white/5 hover:text-white';
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') | Panel Admin Politeknik Pariwisata Indonesia</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-[#F8FAFC] font-sans text-slate-800 antialiased">
    <a href="#admin-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-[#C89B3C] focus:px-5 focus:py-3 focus:text-sm focus:font-bold focus:text-[#0F2A44]">
        Lewati ke konten utama
    </a>

    {{-- Overlay sidebar mobile --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    {{-- Sidebar --}}
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col overflow-y-auto bg-[#0F2A44] text-white transition-transform duration-200 ease-out lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        aria-label="Navigasi panel admin"
    >
        {{-- Brand --}}
        <div class="flex items-center justify-between gap-3 px-5 py-5">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#E8C878] to-[#C89B3C] shadow-sm ring-1 ring-black/5">
                    <svg viewBox="0 0 48 48" class="h-7 w-7" fill="none" aria-hidden="true">
                        <path d="M24 5 39 13v13c0 8.2-6.2 13.9-15 16.5C15.2 39.9 9 34.2 9 26V13L24 5Z" fill="#0F2A44" />
                        <path d="M18 31V19l6-4 6 4v12h-4v-8h-4v8h-4Z" fill="#F5D48A" />
                        <path d="M16 34h16" stroke="#F5D48A" stroke-width="2.2" stroke-linecap="round" />
                    </svg>
                </span>
                <span class="flex min-w-0 flex-col leading-none">
                    <span class="truncate text-sm font-bold tracking-tight text-white">Politeknik Pariwisata</span>
                    <span class="mt-1 text-[0.6rem] font-bold uppercase tracking-[0.22em] text-[#E8C878]">Panel Admin</span>
                </span>
            </a>
            <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1.5 text-slate-300 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup menu">
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>

        <nav class="flex-1 space-y-6 px-3 pb-4" aria-label="Menu utama admin">
            <div class="space-y-1">
                <p class="px-3 pb-1 text-[0.65rem] font-bold uppercase tracking-[0.18em] text-slate-400">Utama</p>
                <a href="{{ route('admin.dashboard') }}" class="{{ $navBase }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
                    <x-icon name="home" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-[#D4AF37]' : '' }}" />
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="space-y-1">
                <p class="px-3 pb-1 text-[0.65rem] font-bold uppercase tracking-[0.18em] text-slate-400">Konten Situs</p>
                <a href="{{ route('admin.berita.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.berita.*') ? $navActive : $navIdle }}">
                    <x-icon name="megaphone" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.berita.*') ? 'text-[#D4AF37]' : '' }}" />
                    <span>Berita &amp; Agenda</span>
                </a>
                <a href="{{ route('admin.tour-packages.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.tour-packages.*') ? $navActive : $navIdle }}">
                    <x-icon name="compass" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.tour-packages.*') ? 'text-[#D4AF37]' : '' }}" />
                    <span>Paket Wisata Edukasi</span>
                </a>
                <a href="{{ route('admin.galeri.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.galeri.*') ? $navActive : $navIdle }}">
                    <x-icon name="photo" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.galeri.*') ? 'text-[#D4AF37]' : '' }}" />
                    <span>Galeri</span>
                </a>
                <a href="{{ route('admin.pesan.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.pesan.*') ? $navActive : $navIdle }}">
                    <x-icon name="inbox" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.pesan.*') ? 'text-[#D4AF37]' : '' }}" />
                    <span>Pesan Kontak</span>
                </a>
            </div>

            @if ($adminUser?->isAdmin())
                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[0.65rem] font-bold uppercase tracking-[0.18em] text-slate-400">Penerimaan Mahasiswa Baru</p>
                    <a href="{{ route('admin.pendaftar.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.pendaftar.*') ? $navActive : $navIdle }}">
                        <x-icon name="clipboard-check" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.pendaftar.*') ? 'text-[#D4AF37]' : '' }}" />
                        <span>Pendaftaran PMB</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[0.65rem] font-bold uppercase tracking-[0.18em] text-slate-400">Master Data</p>
                    <a href="{{ route('admin.prodi.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.prodi.*') ? $navActive : $navIdle }}">
                        <x-icon name="graduation-cap" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.prodi.*') ? 'text-[#D4AF37]' : '' }}" />
                        <span>Program Studi</span>
                    </a>
                    <a href="{{ route('admin.fasilitas.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.fasilitas.*') ? $navActive : $navIdle }}">
                        <x-icon name="building" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.fasilitas.*') ? 'text-[#D4AF37]' : '' }}" />
                        <span>Fasilitas</span>
                    </a>
                    <a href="{{ route('admin.jadwal-pmb.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.jadwal-pmb.*') ? $navActive : $navIdle }}">
                        <x-icon name="calendar" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.jadwal-pmb.*') ? 'text-[#D4AF37]' : '' }}" />
                        <span>Jadwal PMB</span>
                    </a>
                    <a href="{{ route('admin.mitra.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.mitra.*') ? $navActive : $navIdle }}">
                        <x-icon name="handshake" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.mitra.*') ? 'text-[#D4AF37]' : '' }}" />
                        <span>Mitra Industri</span>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[0.65rem] font-bold uppercase tracking-[0.18em] text-slate-400">Sistem</p>
                    <a href="{{ route('admin.users.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.users.*') ? $navActive : $navIdle }}">
                        <x-icon name="users" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-[#D4AF37]' : '' }}" />
                        <span>Pengguna Admin</span>
                    </a>
                    <a href="{{ route('admin.pengaturan.index') }}" class="{{ $navBase }} {{ request()->routeIs('admin.pengaturan.*') ? $navActive : $navIdle }}">
                        <x-icon name="shield-check" class="h-[18px] w-[18px] shrink-0 {{ request()->routeIs('admin.pengaturan.*') ? 'text-[#D4AF37]' : '' }}" />
                        <span>Pengaturan Situs</span>
                    </a>
                </div>
            @endif
        </nav>

        {{-- Footer sidebar --}}
        <div class="mt-auto space-y-3 border-t border-white/10 px-4 py-4">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center justify-between rounded-xl bg-white/5 px-3 py-2.5 text-xs font-semibold text-slate-200 transition-colors hover:bg-white/10 hover:text-white">
                <span class="flex items-center gap-2">
                    <x-icon name="globe" class="h-4 w-4" />
                    Lihat Situs Publik
                </span>
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5 text-slate-400" />
            </a>

            @if ($adminUser)
                <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#C89B3C] text-xs font-bold text-[#0F2A44]">
                        {{ \App\Support\Media::initials($adminUser->name) }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-xs font-semibold text-white">{{ $adminUser->name }}</span>
                        <span class="block truncate text-[0.68rem] text-slate-300">{{ $adminUser->roleLabel() }}</span>
                    </span>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full border border-white/15 px-4 py-2.5 text-xs font-semibold text-slate-200 transition-colors hover:border-[#D4AF37]/60 hover:bg-[#D4AF37]/10 hover:text-white">
                        <x-icon name="logout" class="h-4 w-4" />
                        Keluar dari Panel
                    </button>
                </form>
            @endif
        </div>
    </aside>

    {{-- Area konten --}}
    <div class="flex min-h-screen flex-col lg:pl-64">
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur">
            <div class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-[#0F2A44] transition-colors hover:bg-slate-50 lg:hidden" aria-label="Buka menu navigasi">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-[#C89B3C]">Panel Admin CMS</p>
                        <p class="truncate text-sm font-bold text-[#0F2A44]">@yield('title', 'Dashboard')</p>
                    </div>
                </div>

                @if ($adminUser)
                    <div class="flex items-center gap-2.5">
                        <span class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 sm:inline-flex">
                            <x-icon name="shield-check" class="h-3.5 w-3.5 text-[#C89B3C]" />
                            {{ $adminUser->roleLabel() }}
                        </span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#0F2A44] text-xs font-bold text-white" title="{{ $adminUser->name }}">
                            {{ \App\Support\Media::initials($adminUser->name) }}
                        </span>
                    </div>
                @endif
            </div>
        </header>

        <main id="admin-content" class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <div class="mx-auto w-full max-w-[1400px]">
                @if (session('success'))
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800" role="status">
                        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" />
                        <p class="leading-relaxed">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800" role="alert">
                        <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-red-500" />
                        <p class="leading-relaxed">{{ session('error') }}</p>
                    </div>
                @endif

                <x-admin.form-errors />

                @if (config('app.env') === 'production' && \App\Support\MediaStorage::disk() === 'public')
                    @php
                        $storageDiagnostics = [
                            'S3_ACCESS_KEY_ID / AWS_ACCESS_KEY_ID' => filled(config('filesystems.disks.s3.key')) ? 'terbaca' : 'KOSONG',
                            'S3_SECRET_ACCESS_KEY / AWS_SECRET_ACCESS_KEY' => filled(config('filesystems.disks.s3.secret')) ? 'terbaca' : 'KOSONG',
                            'S3_BUCKET / AWS_BUCKET' => config('filesystems.disks.s3.bucket') ?: 'KOSONG',
                            'S3_URL / AWS_URL' => config('filesystems.disks.s3.url') ? 'terbaca' : 'KOSONG',
                            'S3_ENDPOINT / AWS_ENDPOINT' => config('filesystems.disks.s3.endpoint') ? 'terbaca' : 'KOSONG',
                            'Disk efektif' => config('portal.upload.disk') ?: 'otomatis',
                            'APP_ENV' => config('app.env'),
                            'Config cache' => app()->configurationIsCached() ? 'AKTIF' : 'tidak',
                        ];
                    @endphp
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3.5 text-sm text-amber-900" role="alert">
                        <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" />
                        <div class="leading-relaxed">
                            <p>
                                <strong>Penyimpanan media masih lokal.</strong>
                                Jika situs berjalan di Vercel/serverless, unggahan foto/file akan hilang setelah redeploy.
                                Atur environment variable S3 di Vercel (lingkungan <strong>Production</strong>), lalu redeploy.
                            </p>
                            <ul class="mt-2 grid gap-x-6 gap-y-1 text-xs sm:grid-cols-2">
                                @foreach ($storageDiagnostics as $key => $value)
                                    <li><code class="font-semibold">{{ $key }}</code>: {{ $value }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <footer class="border-t border-slate-200/80 bg-white/60 px-4 py-4 text-center text-[0.7rem] text-slate-400 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} Politeknik Pariwisata Indonesia &middot; Panel Manajemen Konten
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
