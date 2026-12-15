@use('App\Support\LocalizedRoute')

@php
    $productItems = __('pages.products.items');
    $productItems = is_array($productItems) ? $productItems : [];
@endphp

<x-layouts.app :seo="$seo">
    <section class="relative isolate overflow-hidden bg-seyra-navy-dark text-white">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(100,179,46,0.22),_transparent_42%)]"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green">
                <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                {{ __('pages.products.index.eyebrow') }}
            </p>
            <h1 class="mt-5 max-w-4xl text-balance text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                {{ __('pages.products.index.title') }}
            </h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-200 sm:text-lg">
                {{ __('pages.products.index.subtitle') }}
            </p>
            <p class="mt-4 max-w-3xl text-sm leading-7 text-slate-300">
                {{ __('pages.products.index.intro') }}
            </p>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <figure class="mb-10 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 shadow-sm">
                <img
                    src="{{ asset('images/content/cinnamon-grades-assortment.jpg') }}"
                    alt="{{ __('home.products.image_alt') }}"
                    width="1344"
                    height="756"
                    loading="lazy"
                    class="aspect-[16/9] max-h-[340px] w-full object-cover"
                >
                <figcaption class="border-t border-slate-200/80 bg-white px-5 py-3 text-center text-xs font-medium tracking-wide text-slate-600 sm:text-sm">
                    {{ __('home.products.image_caption') }}
                </figcaption>
            </figure>

            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($productItems as $slug => $product)
                    <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-seyra-green/40 hover:shadow-md sm:p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-seyra-green-dark">
                                    {{ $product['eyebrow'] ?? '' }}
                                </p>
                                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-seyra-navy-dark">
                                    {{ $product['name'] ?? '' }}
                                </h2>
                                <p class="mt-1.5 text-sm font-medium text-slate-500">
                                    {{ $product['category'] ?? '' }}
                                </p>
                            </div>
                            <span class="inline-flex h-12 min-w-12 shrink-0 items-center justify-center rounded-xl bg-seyra-navy px-2 text-sm font-bold text-white">
                                {{ $product['short_name'] ?? '' }}
                            </span>
                        </div>

                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            {{ $product['description'] ?? '' }}
                        </p>

                        <dl class="mt-5 grid gap-x-6 gap-y-3 border-t border-slate-100 pt-5 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">
                                    {{ __('common.labels.harvest') }}
                                </dt>
                                <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['harvest'] ?? '' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">
                                    {{ __('common.labels.form') }}
                                </dt>
                                <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['form'] ?? '' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">
                                    {{ __('common.labels.volatile_oil') }}
                                </dt>
                                <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['volatile_oil'] ?? '' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">
                                    {{ __('common.labels.moisture') }}
                                </dt>
                                <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['moisture'] ?? '' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-auto pt-6">
                            <a
                                href="{{ LocalizedRoute::url('products.show', ['slug' => $slug]) }}"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-seyra-navy transition hover:text-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                            >
                                {{ __('pages.products.index.card_cta') }}
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-slate-50 py-14">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:px-8">
            <div>
                <p class="text-sm font-semibold text-seyra-navy-dark">
                    {{ __('pages.products.index.note_title') }}
                </p>
                <p class="mt-2 text-sm leading-7 text-slate-600">
                    {{ __('pages.products.index.note') }}
                </p>
            </div>
            <div class="lg:text-right">
                <p class="text-lg font-semibold text-seyra-navy-dark">
                    {{ __('pages.products.index.cta_title') }}
                </p>
                <p class="mt-1.5 text-sm leading-6 text-slate-600">
                    {{ __('pages.products.index.cta_text') }}
                </p>
                <a
                    href="{{ LocalizedRoute::url('rfq.create') }}"
                    class="mt-4 inline-flex items-center justify-center rounded-lg bg-seyra-green px-5 py-3 text-sm font-semibold text-white transition hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                >
                    {{ __('pages.products.index.cta_button') }}
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
