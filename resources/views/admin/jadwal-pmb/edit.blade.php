@extends('layouts.admin')

@section('title', 'Edit Jadwal PMB')

@section('content')
    <x-admin.page-header
        title="Edit Jadwal PMB"
        description="Perbarui jadwal {{ $jadwalPmb->gelombang }} - {{ $jadwalPmb->jalur_masuk }}."
        :back="route('admin.jadwal-pmb.index')"
    />

    <form action="{{ route('admin.jadwal-pmb.update', $jadwalPmb) }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
        @csrf
        @method('PUT')
        @include('admin.jadwal-pmb._form', ['jadwalPmb' => $jadwalPmb])

        <div class="mt-7 flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.jadwal-pmb.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition-colors hover:border-slate-300 hover:bg-slate-50">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F2A44] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#163A5C]">
                <x-icon name="check" class="h-4 w-4" />
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
