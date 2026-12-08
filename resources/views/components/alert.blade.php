{{-- Komponen notifikasi flash session maupun ringkasan error validasi --}}
@props([
    'session' => null,
    'type' => 'success',
    'prefix' => '',
    'showValidationErrors' => false,
])

@if ($showValidationErrors && $errors->any())
    <div {{ $attributes->merge(['class' => 'mb-6 rounded-xl border border-[#E5C7C3] bg-[#FBF2F1] px-4 py-3 text-[13px] text-[#8E3A32]']) }}>
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($session && session($session))
    @php
        $alertClasses = $type === 'danger'
            ? 'border-[#E5C7C3] bg-[#FBF2F1] text-[#8E3A32]'
            : 'border-[#CBDAD3] bg-[#E6EFEB] text-[#2E5244]';
    @endphp

    <div {{ $attributes->merge(['class' => "rounded-xl border px-4 py-3 text-[13px] {$alertClasses}"]) }}>
        {{ $prefix }}{{ session($session) }}
    </div>
@endif
