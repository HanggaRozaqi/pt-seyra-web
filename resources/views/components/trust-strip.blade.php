@props(['items' => []])

<div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-10">
    @foreach ($items as $item)
        <div class="relative border-l-2 border-seyra-green/40 pl-4">
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-seyra-green-dark">
                {{ $item['label'] ?? '' }}
            </p>
            <h2 class="mt-1.5 text-base font-semibold tracking-tight text-seyra-navy-dark">
                {{ $item['title'] ?? '' }}
            </h2>
            <p class="mt-1.5 text-sm leading-6 text-slate-600">
                {{ $item['description'] ?? '' }}
            </p>
        </div>
    @endforeach
</div>
