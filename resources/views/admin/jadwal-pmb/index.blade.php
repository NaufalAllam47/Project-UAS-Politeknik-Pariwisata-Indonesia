@extends('layouts.admin')

@section('title', 'Jadwal PMB')

@section('content')
    <x-admin.page-header
        title="Jadwal PMB"
        description="Kelola gelombang penerimaan mahasiswa baru, jalur masuk, periode pendaftaran, biaya, dan brosur."
    >
        <x-button :href="route('admin.jadwal-pmb.create')" variant="gold" size="sm" icon="plus">Tambah Jadwal</x-button>
    </x-admin.page-header>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[940px] text-left text-sm">
                <thead class="bg-slate-50/80 text-[0.68rem] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Gelombang &amp; Jalur</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Periode Pendaftaran</th>
                        <th scope="col" class="px-4 py-3 text-right font-semibold">Biaya Daftar</th>
                        <th scope="col" class="px-4 py-3 text-center font-semibold">Brosur</th>
                        <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($jadwals as $jadwal)
                        @php $status = $jadwal->status(); @endphp
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#0F2A44]">{{ $jadwal->gelombang }}</p>
                                <p class="mt-0.5 text-[0.7rem] text-[#A87B22]">{{ $jadwal->jalur_masuk }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600 tabular-nums">
                                {{ \App\Support\Format::tanggal($jadwal->tanggal_buka, 'short') }}
                                <span class="mx-1 text-slate-300">&ndash;</span>
                                {{ \App\Support\Format::tanggal($jadwal->tanggal_tutup, 'short') }}
                            </td>
                            <td class="px-4 py-3.5 text-right text-sm font-semibold whitespace-nowrap text-[#0F2A44] tabular-nums">{{ \App\Support\Format::rupiah($jadwal->biaya_daftar) }}</td>
                            <td class="px-4 py-3.5 text-center">
                                @if ($jadwal->brosur_url)
                                    <a href="{{ \App\Support\Media::url($jadwal->brosur_url) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="download" class="h-3.5 w-3.5" />
                                        Unduh
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <x-badge :variant="$status['variant']">{{ $status['label'] }}</x-badge>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.jadwal-pmb.edit', $jadwal) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#0F2A44] transition-colors hover:border-[#0F2A44] hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    <x-admin.delete-button
                                        :action="route('admin.jadwal-pmb.destroy', $jadwal)"
                                        label="Hapus"
                                        :confirm="'Hapus jadwal ' . $jadwal->gelombang . '? Tindakan ini tidak dapat dibatalkan.'"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200/80">
                                    <x-icon name="calendar" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-600">Belum ada jadwal PMB</p>
                                <p class="mt-1 text-xs text-slate-400">Tambahkan gelombang dan jalur penerimaan mahasiswa baru pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $jadwals->links('pagination.tailwind') }}
@endsection
