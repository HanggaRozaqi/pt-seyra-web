@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'center' => false,
    'theme' => 'light',
])

<div class="{{ $center ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl' }}">
    @if ($eyebrow)
        <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-semibold uppercase tracking-[0.14em] {{ $theme === 'dark' ? 'border-white/15 bg-white/10 text-seyra-green' : 'border-seyra-green/20 bg-seyra-green/10 text-seyra-green-dark' }}">
            <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
            {{ $eyebrow }}
        </span>
    @endif

    <h2 class="mt-4 text-3xl font-semibold tracking-tight {{ $theme === 'dark' ? 'text-white' : 'text-seyra-navy-dark' }} sm:text-4xl">
        {{ $title }}
    </h2>

    @if ($subtitle)
        <p class="mt-4 text-base leading-7 {{ $theme === 'dark' ? 'text-slate-300' : 'text-slate-600' }} sm:text-lg">
            {{ $subtitle }}
        </p>
    @endif
</div>
