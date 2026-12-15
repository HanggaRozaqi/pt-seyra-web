@use('App\Support\LocalizedRoute')

@php
    $trustItems = __('home.trust.items');
    $trustItems = is_array($trustItems) ? $trustItems : [];

    $productItems = __('pages.products.items');
    $productItems = is_array($productItems) ? $productItems : [];

    $processSteps = __('home.process.steps');
    $processSteps = is_array($processSteps) ? $processSteps : [];

    $governancePoints = __('home.governance.points');
    $governancePoints = is_array($governancePoints) ? $governancePoints : [];

    $ctaSupport = __('home.cta.support');
    $ctaSupport = is_array($ctaSupport) ? $ctaSupport : [];

    $legalEntity = is_string(config('seyra.legal_entity_name'))
        ? config('seyra.legal_entity_name')
        : config('seyra.brand_name');
    $kbli = is_string(config('seyra.primary_kbli')) ? config('seyra.primary_kbli') : '46319';
    $corridor = is_string(config('seyra.contact.operational_corridor'))
        ? config('seyra.contact.operational_corridor')
        : 'Kerinci (Jambi) – West Sumatra, Indonesia';
@endphp

<x-layouts.app :seo="$seo">
    {{-- Section 1: Visual-first corporate hero --}}
    <section class="relative isolate overflow-hidden bg-seyra-navy text-white">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(100,179,46,0.20),_transparent_46%)]"></div>

        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-24">
            <div class="lg:col-span-6">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-[0.15em] text-seyra-green">
                    <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                    {{ __('home.hero.eyebrow') }}
                </p>

                <h1 class="mt-6 text-balance text-4xl font-semibold leading-[1.12] tracking-tight sm:text-5xl lg:text-[3.25rem]">
                    {{ __('home.hero.title') }}
                </h1>

                <p class="mt-5 max-w-xl text-base leading-7 text-slate-200 sm:text-lg sm:leading-8">
                    {{ __('home.hero.subtitle') }}
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a
                        href="{{ LocalizedRoute::url('rfq.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-seyra-green px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-seyra-navy-dark/30 transition duration-200 hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                    >
                        {{ __('home.hero.primary_cta') }}
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a
                        href="{{ LocalizedRoute::url('products.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition duration-200 hover:border-white/40 hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                    >
                        {{ __('home.hero.secondary_cta') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <figure class="group relative overflow-hidden rounded-2xl border border-white/15 bg-seyra-navy-dark shadow-2xl shadow-seyra-navy-dark/50">
                    <img
                        src="{{ asset('images/content/hero-korintje-cinnamon.jpg') }}"
                        alt="{{ __('home.hero.image_alt') }}"
                        width="1152"
                        height="864"
                        class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-[1.03]"
                    >
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-seyra-navy-dark/90 via-seyra-navy-dark/20 to-transparent"></div>
                    <figcaption class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs font-medium text-slate-100 sm:text-sm">
                            <span class="font-semibold text-seyra-green">{{ __('home.hero.snapshot.species') }}</span>
                            <span class="text-white/30" aria-hidden="true">•</span>
                            <span>{{ __('home.hero.snapshot.moisture') }}</span>
                            <span class="text-white/30" aria-hidden="true">•</span>
                            <span>{{ __('home.hero.snapshot.terms') }}</span>
                        </div>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Section 2: Minimalist trust strip --}}
    <section class="border-b border-slate-200/80 bg-slate-50/70 py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-trust-strip :items="$trustItems" />
        </div>
    </section>

    {{-- Section 3: Product portfolio --}}
    <section class="bg-white py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-header
                    :eyebrow="__('home.products.eyebrow')"
                    :title="__('home.products.title')"
                    :subtitle="__('home.products.subtitle')"
                />
                <a
                    href="{{ LocalizedRoute::url('products.index') }}"
                    class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-seyra-navy transition hover:text-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                >
                    {{ __('home.products.portfolio_cta') }}
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>

            <figure class="group mt-10 overflow-hidden rounded-2xl border border-slate-200/90 bg-slate-50 shadow-sm">
                <div class="overflow-hidden">
                    <img
                        src="{{ asset('images/content/cinnamon-grades-assortment.jpg') }}"
                        alt="{{ __('home.products.image_alt') }}"
                        width="1344"
                        height="756"
                        loading="lazy"
                        class="aspect-[16/9] max-h-[380px] w-full object-cover transition duration-700 group-hover:scale-[1.02]"
                    >
                </div>
                <figcaption class="border-t border-slate-200/80 bg-white px-5 py-3.5 text-center text-xs font-medium tracking-wide text-slate-600 sm:text-sm">
                    {{ __('home.products.image_caption') }}
                </figcaption>
            </figure>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($productItems as $slug => $product)
                    <article class="group flex flex-col rounded-2xl border border-slate-200/90 bg-white p-6 transition duration-200 hover:-translate-y-0.5 hover:border-seyra-green/50 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold tracking-tight text-seyra-navy-dark">
                                    {{ $product['name'] ?? '' }}
                                </h3>
                                <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-seyra-green-dark">
                                    {{ $product['category'] ?? '' }}
                                </p>
                            </div>
                            <span class="inline-flex h-10 min-w-10 shrink-0 items-center justify-center rounded-lg bg-seyra-navy px-2 text-xs font-bold text-white">
                                {{ $product['short_name'] ?? '' }}
                            </span>
                        </div>

                        <p class="mt-3.5 text-sm leading-6 text-slate-600">
                            {{ $product['description'] ?? '' }}
                        </p>

                        <dl class="mt-5 space-y-2 border-t border-slate-100 pt-4 text-sm">
                            <div class="flex items-baseline justify-between gap-3">
                                <dt class="text-xs font-medium text-slate-500">{{ __('common.labels.volatile_oil') }}</dt>
                                <dd class="text-right font-semibold text-seyra-navy-dark">{{ $product['volatile_oil'] ?? '' }}</dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-3">
                                <dt class="text-xs font-medium text-slate-500">{{ __('common.labels.moisture') }}</dt>
                                <dd class="text-right font-semibold text-seyra-navy-dark">{{ $product['moisture'] ?? '' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-auto pt-5">
                            <a
                                href="{{ LocalizedRoute::url('products.show', ['slug' => $slug]) }}"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-seyra-navy transition hover:text-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                            >
                                {{ __('home.products.cta') }}
                                <svg class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 4: Origin & quality discipline (editorial photo + timeline) --}}
    <section class="border-t border-slate-200/80 bg-white py-16 sm:py-20 lg:py-24">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
            <div class="lg:col-span-6">
                <figure class="group relative overflow-hidden rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/60">
                    <img
                        src="{{ asset('images/content/kerinci-highland-origin.jpg') }}"
                        alt="{{ __('home.process.image_alt') }}"
                        width="1344"
                        height="756"
                        loading="lazy"
                        class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.03]"
                    >
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-seyra-navy-dark/75 via-transparent to-transparent"></div>
                    <figcaption class="absolute inset-x-0 bottom-0 p-5 text-sm font-medium text-white">
                        {{ __('home.process.image_badge') }}
                    </figcaption>
                </figure>
            </div>

            <div class="lg:col-span-6">
                <x-section-header
                    :eyebrow="__('home.process.eyebrow')"
                    :title="__('home.process.title')"
                    :subtitle="__('home.process.subtitle')"
                />

                <ol class="mt-8 space-y-6 border-l border-slate-200 pl-6">
                    @foreach ($processSteps as $step)
                        <li class="relative">
                            <span class="absolute -left-[33px] top-0.5 flex h-4 w-4 items-center justify-center rounded-full border-2 border-seyra-green bg-white">
                                <span class="h-1.5 w-1.5 rounded-full bg-seyra-green"></span>
                            </span>
                            <h3 class="text-base font-semibold text-seyra-navy-dark">
                                {{ $step['title'] ?? '' }}
                            </h3>
                            <p class="mt-1 text-sm leading-6 text-slate-600">
                                {{ $step['description'] ?? '' }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Section 5: Corporate governance and KYC readiness --}}
    <section class="border-y border-slate-200/80 bg-slate-50 py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
            <div class="lg:col-span-7">
                <x-section-header
                    :eyebrow="__('home.governance.eyebrow')"
                    :title="__('home.governance.title')"
                    :subtitle="__('home.governance.subtitle')"
                />

                <ul class="mt-7 space-y-3">
                    @foreach ($governancePoints as $point)
                        <li class="flex items-start gap-3 text-sm leading-6 text-slate-700">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-seyra-green-dark" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.704 5.29a.75.75 0 0 1 .006 1.06l-7.5 7.56a.75.75 0 0 1-1.066.005l-3.5-3.5a.75.75 0 1 1 1.061-1.06l2.966 2.966 6.973-7.028a.75.75 0 0 1 1.06-.003Z" clip-rule="evenodd" />
                            </svg>
                            <span>
                                {{ str_replace([':brand', ':kbli'], [(string) $legalEntity, $kbli], $point) }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <a
                    href="{{ LocalizedRoute::url('about') }}"
                    class="mt-8 inline-flex items-center gap-2 rounded-lg bg-seyra-navy px-5 py-3 text-sm font-semibold text-white transition hover:bg-seyra-navy-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                >
                    {{ __('home.governance.cta') }}
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm sm:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green-dark">
                        {{ __('home.governance.card.title') }}
                    </p>
                    <h3 class="mt-2 text-2xl font-semibold tracking-tight text-seyra-navy-dark">
                        {{ $legalEntity }}
                    </h3>
                    <p class="mt-0.5 text-sm text-slate-500">
                        {{ __('common.brand.tagline') }}
                    </p>

                    <dl class="mt-6 divide-y divide-slate-100 border-t border-slate-100 text-sm">
                        <div class="py-3.5">
                            <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">
                                {{ __('home.governance.card.kbli_label') }}
                            </dt>
                            <dd class="mt-1 font-medium text-seyra-navy-dark">
                                {{ $kbli }} — {{ __('common.kbli.official_title') }}
                            </dd>
                        </div>
                        <div class="py-3.5">
                            <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">
                                {{ __('home.governance.card.corridor_label') }}
                            </dt>
                            <dd class="mt-1 font-medium text-seyra-navy-dark">{{ $corridor }}</dd>
                        </div>
                        <div class="pt-3.5">
                            <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">
                                {{ __('home.governance.card.document_label') }}
                            </dt>
                            <dd class="mt-1 font-medium text-seyra-navy-dark">
                                {{ __('home.governance.card.document_value') }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 6: Direct B2B RFQ card banner --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative isolate overflow-hidden rounded-3xl bg-seyra-navy px-6 py-12 text-white shadow-xl sm:px-12 sm:py-14 lg:flex lg:items-center lg:justify-between lg:gap-12">
                <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(100,179,46,0.26),_transparent_45%)]"></div>

                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green">
                        {{ __('home.cta.eyebrow') }}
                    </p>
                    <h2 class="mt-3 text-balance text-2xl font-semibold tracking-tight sm:text-3xl">
                        {{ __('home.cta.title') }}
                    </h2>
                    <p class="mt-3 text-sm leading-7 text-slate-200 sm:text-base">
                        {{ __('home.cta.description') }}
                    </p>

                    <ul class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-xs font-medium text-slate-200 sm:text-sm">
                        @foreach ($ctaSupport as $support)
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                                {{ $support }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-8 flex shrink-0 flex-col gap-3 sm:flex-row lg:mt-0 lg:flex-col">
                    <a
                        href="{{ LocalizedRoute::url('rfq.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-seyra-green px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-seyra-navy-dark/30 transition hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                    >
                        {{ __('home.cta.primary') }}
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a
                        href="{{ LocalizedRoute::url('quality') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-white/25 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                    >
                        {{ __('home.cta.secondary') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
