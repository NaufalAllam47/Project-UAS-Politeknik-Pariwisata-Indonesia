@props(['name' => null])

@if ($name)
    @error($name)
        <p class="mt-1.5 flex items-start gap-1.5 text-xs font-medium text-red-600">
            <x-icon name="info" class="mt-px h-3.5 w-3.5 shrink-0" />
            <span>{{ $message }}</span>
        </p>
    @enderror
@else
    @if (isset($errors) && $errors->any())
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800" role="alert">
            <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-red-500" />
            <div>
                <p class="font-semibold text-red-900">Periksa kembali isian Anda.</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs leading-relaxed text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
@endif
