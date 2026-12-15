@use('App\Support\LocalizedRoute')

@php
    $product = __('pages.products.items.'.$slug);

    if (! is_array($product)) {
        abort(404);
    }

    $allProducts = __('pages.products.items');
    $allProducts = is_array($allProducts) ? $allProducts : [];

    $qualityPoints = __('pages.products.show.quality_points');
    $qualityPoints = is_array($qualityPoints) ? $qualityPoints : [];

    $specifications = $product['specifications'] ?? [];
    $specifications = is_array($specifications) ? $specifications : [];

    $applications = $product['applications'] ?? [];
    $applications = is_array($applications) ? $applications : [];
@endphp

<x-layouts.app :seo="$seo">
    <section class="relative isolate overflow-hidden bg-seyra-navy-dark text-white">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(100,179,46,0.22),_transparent_42%)]"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <a
                href="{{ LocalizedRoute::url('products.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-300 transition hover:text-seyra-green focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
            >
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                </svg>
                {{ __('pages.products.show.back') }}
            </a>

            <p class="mt-8 text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green">
                {{ $product['eyebrow'] ?? '' }} · {{ __('pages.products.show.eyebrow') }}
            </p>
            <h1 class="mt-4 text-balance text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                {{ $product['name'] ?? '' }}
            </h1>
            <p class="mt-3 text-lg font-medium text-seyra-green">
                {{ $product['category'] ?? '' }}
            </p>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-200">
                {{ $product['description'] ?? '' }}
            </p>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.2fr_0.8fr] lg:gap-14 lg:px-8">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-seyra-navy-dark">
                    {{ __('pages.products.show.overview_title') }}
                </h2>
                <p class="mt-4 text-base leading-8 text-slate-600">
                    {{ $product['overview'] ?? '' }}
                </p>

                <div class="mt-10 overflow-hidden rounded-2xl border border-slate-200">
                    <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
                        <h2 class="text-lg font-semibold text-seyra-navy-dark">
                            {{ __('pages.products.show.specifications_title') }}
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($specifications as $specification)
                                    <tr>
                                        <th scope="row" class="w-1/3 bg-slate-50/70 px-5 py-3.5 align-top font-medium text-slate-600">
                                            {{ $specification['label'] ?? '' }}
                                        </th>
                                        <td class="px-5 py-3.5 leading-6 text-slate-800">
                                            {{ $specification['value'] ?? '' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-10 grid gap-8 sm:grid-cols-2">
                    <div>
                        <h2 class="text-lg font-semibold text-seyra-navy-dark">
                            {{ __('pages.products.show.applications_title') }}
                        </h2>
                        <ul class="mt-4 space-y-2.5">
                            @foreach ($applications as $application)
                                <li class="flex items-start gap-2.5 text-sm leading-6 text-slate-600">
                                    <svg class="mt-1 h-4 w-4 shrink-0 text-seyra-green-dark" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 5.29a.75.75 0 0 1 .006 1.06l-7.5 7.56a.75.75 0 0 1-1.066.005l-3.5-3.5a.75.75 0 1 1 1.061-1.06l2.966 2.966 6.973-7.028a.75.75 0 0 1 1.06-.003Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $application }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-seyra-navy-dark">
                            {{ __('pages.products.show.packaging_title') }}
                        </h2>
                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            {{ $product['packaging'] ?? '' }}
                        </p>
                    </div>
                </div>

                <div class="mt-10 rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-7">
                    <h2 class="text-lg font-semibold text-seyra-navy-dark">
                        {{ __('pages.products.show.quality_title') }}
                    </h2>
                    <ul class="mt-4 space-y-3">
                        @foreach ($qualityPoints as $point)
                            <li class="flex items-start gap-2.5 text-sm leading-6 text-slate-600">
                                <svg class="mt-1 h-4 w-4 shrink-0 text-seyra-green-dark" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.704 5.29a.75.75 0 0 1 .006 1.06l-7.5 7.56a.75.75 0 0 1-1.066.005l-3.5-3.5a.75.75 0 1 1 1.061-1.06l2.966 2.966 6.973-7.028a.75.75 0 0 1 1.06-.003Z" clip-rule="evenodd" />
                                </svg>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <p class="mt-6 text-xs leading-6 text-slate-500">
                    {{ __('pages.products.show.disclaimer') }}
                </p>
            </div>

            <aside class="lg:sticky lg:top-32 lg:self-start">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green-dark">
                        {{ __('common.labels.grade') }}
                    </p>
                    <p class="mt-2 text-2xl font-semibold text-seyra-navy-dark">
                        {{ $product['name'] ?? '' }}
                    </p>

                    <dl class="mt-6 space-y-4 border-t border-slate-100 pt-5 text-sm">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">{{ __('common.labels.harvest') }}</dt>
                            <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['harvest'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">{{ __('common.labels.form') }}</dt>
                            <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['form'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">{{ __('common.labels.volatile_oil') }}</dt>
                            <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['volatile_oil'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">{{ __('common.labels.moisture') }}</dt>
                            <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['moisture'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">{{ __('common.labels.hs_code') }}</dt>
                            <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['hs_code'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">{{ __('common.labels.moq') }}</dt>
                            <dd class="mt-1 font-medium leading-6 text-slate-800">{{ $product['moq'] ?? '' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 border-t border-slate-100 pt-6">
                        <a
                            href="{{ LocalizedRoute::url('rfq.create') }}"
                            class="inline-flex w-full items-center justify-center rounded-lg bg-seyra-green px-5 py-3 text-sm font-semibold text-white transition hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            {{ __('pages.products.show.cta_button') }}
                        </a>
                        <p class="mt-3 text-xs leading-5 text-slate-500">
                            {{ __('pages.products.show.cta_text') }}
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-slate-50 py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-lg font-semibold text-seyra-navy-dark">
                        {{ __('pages.products.show.other_grades') }}
                    </p>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ __('pages.products.show.other_grades_text') }}
                    </p>
                </div>
                <a
                    href="{{ LocalizedRoute::url('products.index') }}"
                    class="text-sm font-semibold text-seyra-navy transition hover:text-seyra-green-dark"
                >
                    {{ __('common.actions.view_all_products') }}
                </a>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                @foreach ($allProducts as $otherSlug => $otherProduct)
                    @continue($otherSlug === $slug)
                    <a
                        href="{{ LocalizedRoute::url('products.show', ['slug' => $otherSlug]) }}"
                        class="rounded-xl border border-slate-200 bg-white p-4 transition hover:border-seyra-green/40 hover:shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                    >
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-seyra-green-dark">
                            {{ $otherProduct['eyebrow'] ?? '' }}
                        </p>
                        <p class="mt-1.5 font-semibold text-seyra-navy-dark">
                            {{ $otherProduct['name'] ?? '' }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $otherProduct['category'] ?? '' }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
