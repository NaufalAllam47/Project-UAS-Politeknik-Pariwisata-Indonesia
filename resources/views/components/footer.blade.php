@php
    $settings = $siteSettings;
    $waLink = \App\Support\WhatsApp::link('Halo Humas ' . ($settings['site_name'] ?? 'Politeknik Pariwisata Indonesia') . ', saya ingin menyampaikan pertanyaan.');
    $siakadUrl = \App\Support\Media::externalUrl($settings['link_siakad'] ?? null);
    $socials = [
        ['key' => 'instagram_url', 'icon' => 'instagram', 'label' => 'Instagram'],
        ['key' => 'facebook_url', 'icon' => 'facebook', 'label' => 'Facebook'],
        ['key' => 'youtube_url', 'icon' => 'youtube', 'label' => 'YouTube'],
    ];
    $footerLinks = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Profil Kampus', 'route' => 'profil'],
        ['label' => 'Program Studi', 'route' => 'prodi.index'],
        ['label' => 'PMB', 'route' => 'pmb'],
        ['label' => 'Wisata Edukasi', 'route' => 'wisata-edukasi.index'],
        ['label' => 'Galeri', 'route' => 'galeri.index'],
        ['label' => 'Berita & Agenda', 'route' => 'berita.index'],
        ['label' => 'Karier & Kerja Sama', 'route' => 'karier.index'],
        ['label' => 'Kontak', 'route' => 'kontak.index'],
    ];
@endphp

<footer class="relative overflow-hidden bg-[#0F2A44] text-white">
    <div class="h-1 w-full bg-gradient-to-r from-[#C89B3C] via-[#F0D07E] to-[#C89B3C]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-0 bg-navy-glow" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full border border-white/5" aria-hidden="true"></div>

    <div class="container-page relative py-14 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-4">
                <x-logo class="text-white" />
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/65">
                    {{ \Illuminate\Support\Str::limit((string) ($settings['site_description'] ?? ''), 190) }}
                </p>

                <div class="mt-6 flex items-center gap-2.5">
                    @foreach ($socials as $social)
                        @php $url = \App\Support\Media::externalUrl($settings[$social['key']] ?? null); @endphp
                        @if ($url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }} Politeknik Pariwisata Indonesia"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-white/5 text-white/80 transition-all duration-200 hover:border-[#D4AF37] hover:bg-[#C89B3C] hover:text-[#0F2A44]">
                                <x-icon :name="$social['icon']" class="h-4 w-4" />
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <nav class="lg:col-span-2" aria-label="Tautan cepat">
                <h3 class="font-sans text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Tautan Cepat</h3>
                <ul class="mt-5 space-y-3 text-sm text-white/70">
                    @foreach ($footerLinks as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="inline-flex items-center gap-2 transition-colors hover:text-[#E8C878]">
                                <span class="h-1 w-1 rounded-full bg-[#C89B3C]" aria-hidden="true"></span>
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <nav class="lg:col-span-3" aria-label="Program studi">
                <h3 class="font-sans text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Program Studi</h3>
                <ul class="mt-5 space-y-3 text-sm text-white/70">
                    @forelse ($navProdis as $prodi)
                        <li>
                            <a href="{{ route('prodi.show', $prodi) }}" class="group flex items-start justify-between gap-3 transition-colors hover:text-[#E8C878]">
                                <span>{{ $prodi->nama }}</span>
                                <span class="mt-0.5 shrink-0 rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white/60">{{ $prodi->jenjang }}</span>
                            </a>
                        </li>
                    @empty
                        <li class="text-white/50">Belum ada program studi aktif.</li>
                    @endforelse
                </ul>
            </nav>

            <div class="lg:col-span-3">
                <h3 class="font-sans text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C878]">Hubungi Kami</h3>
                <ul class="mt-5 space-y-4 text-sm text-white/70">
                    <li class="flex items-start gap-3">
                        <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                        <address class="not-italic leading-relaxed">{{ $settings['alamat_kampus'] ?? 'Jl. Pariwisata Raya No. 45, Nusa Dua, Badung, Bali' }}</address>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="whatsapp" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="leading-relaxed transition-colors hover:text-[#E8C878]">
                            {{ \App\Support\WhatsApp::displayNumber($settings['nomor_wa_humas'] ?? null) }}<span class="block text-xs text-white/45">WhatsApp Humas</span>
                        </a>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                        <a href="mailto:{{ $settings['email_resmi'] ?? 'humas@poltekpar.ac.id' }}" class="break-all leading-relaxed transition-colors hover:text-[#E8C878]">{{ $settings['email_resmi'] ?? 'humas@poltekpar.ac.id' }}</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                        <span class="leading-relaxed">{{ $settings['jam_layanan'] ?? 'Senin – Jumat, 08.00 – 16.00 WITA' }}</span>
                    </li>
                    @if ($siakadUrl)
                        <li class="flex items-start gap-3">
                            <x-icon name="external-link" class="mt-0.5 h-4 w-4 shrink-0 text-[#C89B3C]" />
                            <a href="{{ $siakadUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-semibold text-white transition-colors hover:text-[#E8C878]">
                                Portal SIAKAD
                                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-6 text-center text-xs text-white/50 sm:flex-row sm:text-left">
            <p>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Politeknik Pariwisata Indonesia' }}. Seluruh hak cipta dilindungi.</p>
            <p class="inline-flex items-center gap-2">
                <span class="h-1.5 w-1.5 rounded-full bg-[#C89B3C]" aria-hidden="true"></span>
                Kampus Vokasi Pariwisata Berstandar Global
            </p>
        </div>
    </div>
</footer>
