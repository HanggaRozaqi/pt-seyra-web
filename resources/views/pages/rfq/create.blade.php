@php
    $contact = config('seyra.contact');
    $contact = is_array($contact) ? $contact : [];
    $email = is_string($contact['email'] ?? null) ? $contact['email'] : 'export@ptseyra.com';
    $phone = is_string($contact['phone'] ?? null) ? $contact['phone'] : '';

    $prepareItems = __('pages.rfq.create.prepare_items');
    $prepareItems = is_array($prepareItems) ? $prepareItems : [];

    $responseItems = __('pages.rfq.create.response_items');
    $responseItems = is_array($responseItems) ? $responseItems : [];
@endphp

<x-layouts.app :seo="$seo">
    <section class="relative isolate overflow-hidden bg-seyra-navy-dark text-white">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(100,179,46,0.22),_transparent_42%)]"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green">
                <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                {{ __('pages.rfq.create.eyebrow') }}
            </p>
            <h1 class="mt-5 max-w-4xl text-balance text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                {{ __('pages.rfq.create.title') }}
            </h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-slate-200 sm:text-lg">
                {{ __('pages.rfq.create.subtitle') }}
            </p>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.15fr_0.85fr] lg:gap-14 lg:px-8">
            <div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-600/20">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                            {{ __('pages.rfq.create.notice_badge') }}
                        </span>
                        <h2 class="text-lg font-semibold text-amber-950">
                            {{ __('pages.rfq.create.notice_title') }}
                        </h2>
                    </div>
                    <p class="mt-3 text-sm leading-7 text-amber-950/80">
                        {{ __('pages.rfq.create.notice') }}
                    </p>
                </div>

                <div class="mt-10">
                    <h2 class="text-2xl font-semibold tracking-tight text-seyra-navy-dark">
                        {{ __('pages.rfq.create.prepare_title') }}
                    </h2>
                    <ol class="mt-5 space-y-3">
                        @foreach ($prepareItems as $item)
                            <li class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 text-sm leading-6 text-slate-700 shadow-sm">
                                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-seyra-green/10 text-xs font-bold text-seyra-green-dark">
                                    {{ $loop->iteration }}
                                </span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="mt-10">
                    <h2 class="text-2xl font-semibold tracking-tight text-seyra-navy-dark">
                        {{ __('pages.rfq.create.response_title') }}
                    </h2>
                    <ol class="mt-5 space-y-3">
                        @foreach ($responseItems as $item)
                            <li class="flex items-start gap-3 text-sm leading-7 text-slate-600">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-seyra-green" aria-hidden="true"></span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            <aside class="h-fit rounded-2xl border border-slate-200 bg-slate-50 p-6 shadow-sm sm:p-7 lg:sticky lg:top-32">
                <h2 class="text-xl font-semibold text-seyra-navy-dark">
                    {{ __('pages.rfq.create.desk_title') }}
                </h2>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    {{ __('pages.rfq.create.desk_text') }}
                </p>

                <dl class="mt-6 space-y-4 border-t border-slate-200 pt-5">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                            {{ __('pages.rfq.create.email_label') }}
                        </dt>
                        <dd class="mt-1.5">
                            <a
                                href="mailto:{{ $email }}"
                                class="break-all text-sm font-semibold text-seyra-navy underline decoration-seyra-green/60 underline-offset-4 transition hover:text-seyra-green-dark"
                            >
                                {{ $email }}
                            </a>
                        </dd>
                    </div>
                    @if ($phone !== '')
                        <div class="border-t border-slate-200 pt-4">
                            <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                {{ __('pages.rfq.create.phone_label') }}
                            </dt>
                            <dd class="mt-1.5">
                                <a
                                    href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"
                                    class="text-sm font-semibold text-seyra-navy transition hover:text-seyra-green-dark"
                                >
                                    {{ $phone }}
                                </a>
                            </dd>
                        </div>
                    @endif
                </dl>

                <a
                    href="mailto:{{ $email }}"
                    class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-seyra-green px-5 py-3 text-sm font-semibold text-white transition hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                >
                    {{ __('pages.rfq.create.cta') }}
                </a>

                <p class="mt-4 text-xs leading-6 text-slate-500">
                    {{ __('pages.rfq.create.scope_note') }}
                </p>
            </aside>
        </div>
    </section>
</x-layouts.app>
