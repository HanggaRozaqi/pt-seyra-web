@use('App\Support\LocalizedRoute')

@php
    $badges = __('pages.quality.hero.badges');
    $badges = is_array($badges) ? $badges : [];

    $standardHeaders = __('pages.quality.standards.headers');
    $standardHeaders = is_array($standardHeaders) ? $standardHeaders : [];

    $standardRows = __('pages.quality.standards.rows');
    $standardRows = is_array($standardRows) ? $standardRows : [];

    $originParagraphs = __('pages.quality.origin.paragraphs');
    $originParagraphs = is_array($originParagraphs) ? $originParagraphs : [];

    $originPoints = __('pages.quality.origin.points');
    $originPoints = is_array($originPoints) ? $originPoints : [];

    $testingItems = __('pages.quality.testing.items');
    $testingItems = is_array($testingItems) ? $testingItems : [];

    $logisticsPoints = __('pages.quality.documents.logistics_points');
    $logisticsPoints = is_array($logisticsPoints) ? $logisticsPoints : [];

    $documentList = __('pages.quality.documents.documents_list');
    $documentList = is_array($documentList) ? $documentList : [];
@endphp

<x-layouts.app :seo="$seo">
    <section class="relative isolate overflow-hidden bg-seyra-navy-dark text-white">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(100,179,46,0.22),_transparent_42%)]"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green">
                <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                {{ __('pages.quality.hero.eyebrow') }}
            </p>
            <h1 class="mt-5 max-w-4xl text-balance text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                {{ __('pages.quality.hero.title') }}
            </h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-200 sm:text-lg">
                {{ __('pages.quality.hero.subtitle') }}
            </p>
            <ul class="mt-7 flex flex-wrap gap-2.5">
                @foreach ($badges as $badge)
                    <li class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-slate-200">
                        {{ $badge }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-header
                :eyebrow="__('pages.quality.standards.eyebrow')"
                :title="__('pages.quality.standards.title')"
                :subtitle="__('pages.quality.standards.subtitle')"
            />

            <div class="mt-10 overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach ($standardHeaders as $header)
                                    <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-[0.12em] text-slate-600">
                                        {{ $header }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($standardRows as $row)
                                <tr>
                                    <th scope="row" class="px-5 py-4 align-top font-semibold text-seyra-navy-dark">
                                        {{ $row['parameter'] ?? '' }}
                                    </th>
                                    <td class="px-5 py-4 align-top leading-6 text-slate-600">{{ $row['sni'] ?? '' }}</td>
                                    <td class="px-5 py-4 align-top leading-6 text-slate-600">{{ $row['iso'] ?? '' }}</td>
                                    <td class="px-5 py-4 align-top font-medium leading-6 text-seyra-green-dark">{{ $row['target'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="mt-5 max-w-4xl text-xs leading-6 text-slate-500">
                {{ __('pages.quality.standards.note') }}
            </p>
        </div>
    </section>

    <section class="border-y border-slate-200 bg-slate-50 py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.15fr_0.85fr] lg:gap-16 lg:px-8">
            <div>
                <x-section-header
                    :eyebrow="__('pages.quality.origin.eyebrow')"
                    :title="__('pages.quality.origin.title')"
                />

                <div class="mt-6 space-y-4 text-base leading-8 text-slate-600">
                    @foreach ($originParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <ul class="mt-6 grid gap-2.5">
                    @foreach ($originPoints as $point)
                        <li class="flex items-start gap-2.5 text-sm leading-6 text-slate-700">
                            <svg class="mt-1 h-4 w-4 shrink-0 text-seyra-green-dark" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.704 5.29a.75.75 0 0 1 .006 1.06l-7.5 7.56a.75.75 0 0 1-1.066.005l-3.5-3.5a.75.75 0 1 1 1.061-1.06l2.966 2.966 6.973-7.028a.75.75 0 0 1 1.06-.003Z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <aside class="h-fit rounded-2xl border border-amber-200 bg-amber-50 p-6 sm:p-7">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M12 3 4.5 6.5v5.2c0 4.5 3 7.8 7.5 10.3 4.5-2.5 7.5-5.8 7.5-10.3V6.5L12 3Z" stroke-linejoin="round" />
                        <path d="M12 8v4" stroke-linecap="round" />
                        <circle cx="12" cy="15.5" r=".8" fill="currentColor" stroke="none" />
                    </svg>
                </div>
                <h2 class="mt-5 text-xl font-semibold text-amber-950">
                    {{ __('pages.quality.origin.species_note_title') }}
                </h2>
                <p class="mt-3 text-sm leading-7 text-amber-950/80">
                    {{ __('pages.quality.origin.species_note') }}
                </p>
            </aside>
        </div>
    </section>

    <section class="relative isolate overflow-hidden bg-seyra-navy-dark py-16 sm:py-20 lg:py-24">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_bottom_left,_rgba(100,179,46,0.18),_transparent_38%)]"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-header
                :eyebrow="__('pages.quality.testing.eyebrow')"
                :title="__('pages.quality.testing.title')"
                :subtitle="__('pages.quality.testing.subtitle')"
                theme="dark"
            />

            <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($testingItems as $item)
                    <article class="rounded-2xl border border-white/10 bg-white/5 p-6">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-seyra-green/15 text-seyra-green">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.704 5.29a.75.75 0 0 1 .006 1.06l-7.5 7.56a.75.75 0 0 1-1.066.005l-3.5-3.5a.75.75 0 1 1 1.061-1.06l2.966 2.966 6.973-7.028a.75.75 0 0 1 1.06-.003Z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-semibold text-white">
                            {{ $item['title'] ?? '' }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-7 text-slate-300">
                            {{ $item['description'] ?? '' }}
                        </p>
                    </article>
                @endforeach
            </div>

            <p class="mt-8 rounded-xl border border-white/10 bg-white/5 p-5 text-xs leading-6 text-slate-300">
                {{ __('pages.quality.testing.lab_note') }}
            </p>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-header
                :eyebrow="__('pages.quality.documents.eyebrow')"
                :title="__('pages.quality.documents.title')"
                :subtitle="__('pages.quality.documents.subtitle')"
            />

            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-seyra-navy-dark">
                        {{ __('pages.quality.documents.logistics_title') }}
                    </h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($logisticsPoints as $point)
                            <li class="flex items-start gap-2.5 text-sm leading-6 text-slate-600">
                                <svg class="mt-1 h-4 w-4 shrink-0 text-seyra-green-dark" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.704 5.29a.75.75 0 0 1 .006 1.06l-7.5 7.56a.75.75 0 0 1-1.066.005l-3.5-3.5a.75.75 0 1 1 1.061-1.06l2.966 2.966 6.973-7.028a.75.75 0 0 1 1.06-.003Z" clip-rule="evenodd" />
                                </svg>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-seyra-navy-dark">
                        {{ __('pages.quality.documents.documents_title') }}
                    </h2>
                    <ul class="mt-4 grid gap-2.5">
                        @foreach ($documentList as $document)
                            <li class="flex items-start gap-2.5 text-sm leading-6 text-slate-600">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-seyra-green" aria-hidden="true"></span>
                                <span>{{ $document }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>

                <article class="rounded-2xl border border-seyra-navy/10 bg-seyra-navy p-6 text-white">
                    <h2 class="text-lg font-semibold">
                        {{ __('pages.quality.documents.banking_title') }}
                    </h2>
                    <p class="mt-3 text-sm leading-7 text-slate-200">
                        {{ __('pages.quality.documents.banking_text') }}
                    </p>
                </article>
            </div>

            <div class="mt-10 flex flex-col items-start gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-7">
                <div>
                    <p class="text-lg font-semibold text-seyra-navy-dark">
                        {{ __('pages.quality.documents.cta_title') }}
                    </p>
                    <p class="mt-1 text-sm leading-6 text-slate-600">
                        {{ __('pages.quality.documents.cta_text') }}
                    </p>
                </div>
                <a
                    href="{{ LocalizedRoute::url('rfq.create') }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-lg bg-seyra-green px-5 py-3 text-sm font-semibold text-white transition hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                >
                    {{ __('pages.quality.documents.cta_button') }}
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
