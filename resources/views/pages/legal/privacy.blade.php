@use('App\Support\LocalizedRoute')

@php
    $sections = __('pages.legal.privacy.sections');
    $sections = is_array($sections) ? $sections : [];

    $contact = config('seyra.contact');
    $contact = is_array($contact) ? $contact : [];
    $email = is_string($contact['email'] ?? null) ? $contact['email'] : 'export@ptseyra.com';
@endphp

<x-layouts.app :seo="$seo">
    <section class="border-b border-slate-200 bg-slate-50 py-14 sm:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green-dark">
                {{ __('pages.legal.privacy.eyebrow') }}
            </p>
            <h1 class="mt-4 text-balance text-4xl font-semibold tracking-tight text-seyra-navy-dark sm:text-5xl">
                {{ __('pages.legal.privacy.title') }}
            </h1>
            <p class="mt-4 text-base leading-8 text-slate-600">
                {{ __('pages.legal.privacy.subtitle') }}
            </p>
            <p class="mt-5 text-xs font-medium uppercase tracking-[0.12em] text-slate-500">
                {{ __('pages.legal.privacy.last_updated') }}
            </p>
        </div>
    </section>

    <section class="bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            @foreach ($sections as $section)
                <article class="border-b border-slate-200 pb-8 first:pt-0 [&:not(:first-child)]:pt-8 last:border-b-0 last:pb-0">
                    <h2 class="text-2xl font-semibold tracking-tight text-seyra-navy-dark">
                        {{ $section['title'] ?? '' }}
                    </h2>

                    @foreach ($section['paragraphs'] ?? [] as $paragraph)
                        <p class="mt-4 text-base leading-8 text-slate-600">
                            {{ $paragraph }}
                        </p>
                    @endforeach

                    @if (! empty($section['items']))
                        <ul class="mt-5 space-y-2.5">
                            @foreach ($section['items'] as $item)
                                <li class="flex items-start gap-3 text-sm leading-7 text-slate-600">
                                    <span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-seyra-green" aria-hidden="true"></span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @endforeach

            <div class="mt-10 rounded-2xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold text-seyra-navy-dark">
                    {{ __('common.actions.contact_export_desk') }}
                </p>
                <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm">
                    <a
                        href="mailto:{{ $email }}"
                        class="break-all font-medium text-seyra-navy underline decoration-seyra-green/60 underline-offset-4 transition hover:text-seyra-green-dark"
                    >
                        {{ $email }}
                    </a>
                    <a
                        href="{{ LocalizedRoute::url('legal.terms') }}"
                        class="font-medium text-seyra-navy transition hover:text-seyra-green-dark"
                    >
                        {{ __('common.actions.read_terms') }}
                    </a>
                    <a
                        href="{{ LocalizedRoute::url('rfq.create') }}"
                        class="font-medium text-seyra-navy transition hover:text-seyra-green-dark"
                    >
                        {{ __('common.actions.request_quotation') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
