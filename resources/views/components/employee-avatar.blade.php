@props([
    'employee',
    'size' => 44
])

@php
    $words = preg_split(
        '/\s+/u',
        trim($employee->name),
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    $initials = '';

    foreach (array_slice($words, 0, 2) as $word) {
        $initials .= mb_strtoupper(
            mb_substr($word, 0, 1)
        );
    }

    $colors = [
        ['#eef2ff', '#4f46e5'],
        ['#fce7f3', '#be185d'],
        ['#dcfce7', '#15803d'],
        ['#ffedd5', '#c2410c'],
        ['#e0f2fe', '#0369a1'],
        ['#f3e8ff', '#9333ea'],
    ];

    $color = $colors[$employee->id % count($colors)];
@endphp

<div style="
    width: {{ $size }}px;
    height: {{ $size }}px;
    min-width: {{ $size }}px;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: {{ $color[0] }};
    color: {{ $color[1] }};
    font-weight: 600;
    font-size: {{ max(12, $size / 3) }}px;
">

    @if ($employee->profile_image_url)

        <img
            src="{{ $employee->profile_image_url }}"
            alt="{{ $employee->name }}"
            style="
                width: 100%;
                height: 100%;
                object-fit: cover;
            "
            loading="lazy"
        >

    @else

        {{ $initials ?: 'E' }}

    @endif

</div>