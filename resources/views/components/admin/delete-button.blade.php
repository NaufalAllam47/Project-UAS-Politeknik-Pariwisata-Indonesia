@props([
    'action',
    'label' => 'Hapus',
    'confirm' => 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
    'icon' => true,
])

<form action="{{ $action }}" method="POST" class="inline" onsubmit="return confirm(@js($confirm));">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 transition-colors hover:border-red-300 hover:bg-red-50" title="{{ $label }}">
        @if ($icon)
            <x-icon name="trash" class="h-3.5 w-3.5" />
        @endif
        <span>{{ $label }}</span>
    </button>
</form>
