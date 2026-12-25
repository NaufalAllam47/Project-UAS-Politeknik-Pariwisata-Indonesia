<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Panel Admin | Politeknik Pariwisata Indonesia</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0F2A44] font-sans text-slate-800 antialiased">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
        <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 bg-grid-pattern opacity-50" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full border border-[#D4AF37]/25" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-[#C89B3C]/10 blur-3xl" aria-hidden="true"></div>

        <div class="relative grid w-full max-w-4xl overflow-hidden rounded-3xl bg-white shadow-2xl md:grid-cols-[1.05fr_1fr]">
            {{-- Panel brand --}}
            <section class="relative hidden flex-col justify-between overflow-hidden bg-[#0B1F35] p-10 text-white md:flex" aria-label="Informasi portal">
                <div class="pointer-events-none absolute inset-0 bg-dots-pattern opacity-40" style="background-image: radial-gradient(rgba(212, 175, 55, 0.28) 1.2px, transparent 1.2px); background-size: 20px 20px;" aria-hidden="true"></div>

                <div class="relative">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#E8C878] to-[#C89B3C] shadow-sm ring-1 ring-black/5">
                            <svg viewBox="0 0 48 48" class="h-8 w-8" fill="none" aria-hidden="true">
                                <path d="M24 5 39 13v13c0 8.2-6.2 13.9-15 16.5C15.2 39.9 9 34.2 9 26V13L24 5Z" fill="#0F2A44" />
                                <path d="M18 31V19l6-4 6 4v12h-4v-8h-4v8h-4Z" fill="#F5D48A" />
                                <path d="M16 34h16" stroke="#F5D48A" stroke-width="2.2" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="flex flex-col leading-none">
                            <span class="text-base font-bold tracking-tight text-white">Politeknik Pariwisata</span>
                            <span class="mt-1 text-[0.62rem] font-bold uppercase tracking-[0.24em] text-[#E8C878]">Indonesia</span>
                        </span>
                    </div>

                    <h1 class="mt-10 text-3xl font-bold leading-tight tracking-tight text-white">
                        Portal Manajemen<br>Konten Kampus
                    </h1>
                    <p class="mt-4 max-w-xs text-sm leading-relaxed text-slate-300/90">
                        Kelola berita, agenda, paket wisata edukasi, galeri, dan informasi akademik portal resmi Politeknik Pariwisata Indonesia dalam satu panel.
                    </p>
                </div>

                <ul class="relative mt-10 space-y-3 text-sm text-slate-200/90">
                    <li class="flex items-start gap-2.5">
                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-[#D4AF37]" />
                        <span>Publikasi berita, pengumuman, dan agenda kampus</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-[#D4AF37]" />
                        <span>Pengelolaan paket wisata edukasi &amp; galeri media</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-[#D4AF37]" />
                        <span>Akses berbasis peran Super Admin &amp; Editor</span>
                    </li>
                </ul>
            </section>

            {{-- Form login --}}
            <section class="p-7 sm:p-10">
                <div class="mb-8">
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-[#C89B3C]">Panel Admin</p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-[#0F2A44]">Masuk ke Panel</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">Gunakan akun admin atau editor yang telah terdaftar.</p>
                </div>

                @if (session('success'))
                    <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-xs leading-relaxed text-emerald-800" role="status">
                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-red-200 bg-red-50 px-3.5 py-3 text-xs leading-relaxed text-red-800" role="alert">
                        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-red-500" />
                        <div class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="field-label">Alamat Email</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="mail" class="h-4 w-4" />
                            </span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                placeholder="nama@poltekpar.ac.id"
                                @class([
                                    'field-input pl-10',
                                    'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('email'),
                                ])>
                        </div>
                        <x-admin.form-errors name="email" />
                    </div>

                    <div>
                        <label for="password" class="field-label">Kata Sandi</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="shield-check" class="h-4 w-4" />
                            </span>
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                @class([
                                    'field-input pl-10',
                                    'border-red-400 focus:border-red-500 focus:ring-red-500/15' => $errors->has('password'),
                                ])>
                        </div>
                        <x-admin.form-errors name="password" />
                    </div>

                    <label for="remember" class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))
                            class="h-4 w-4 rounded border-slate-300 text-[#0F2A44] accent-[#0F2A44] focus:ring-[#0F2A44]/20">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-5 py-3.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#163A5C] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C89B3C] focus-visible:ring-offset-2">
                        <x-icon name="logout" class="h-4 w-4 rotate-180" />
                        Masuk ke Panel Admin
                    </button>
                </form>

                <div class="mt-8 border-t border-slate-100 pt-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition-colors hover:text-[#0F2A44]">
                        <x-icon name="chevron-left" class="h-3.5 w-3.5" />
                        Kembali ke situs publik
                    </a>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
