@use('App\Support\LocalizedRoute')

@php
    $contact = config('seyra.contact');
    $contact = is_array($contact) ? $contact : [];

    $email = is_string($contact['email'] ?? null) ? $contact['email'] : 'export@ptseyra.com';
    $phone = is_string($contact['phone'] ?? null) ? $contact['phone'] : '';
    $corridor = is_string($contact['operational_corridor'] ?? null)
        ? $contact['operational_corridor']
        : 'Kerinci (Jambi) – West Sumatra, Indonesia';
    $legalEntity = is_string(config('seyra.legal_entity_name'))
        ? config('seyra.legal_entity_name')
        : config('seyra.brand_name');
@endphp

<footer class="bg-seyra-navy-dark text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <a
                    href="{{ LocalizedRoute::url('home') }}"
                    class="inline-flex rounded-xl bg-white p-3 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-seyra-green"
                    aria-label="{{ __('nav.brand.home_aria') }}"
                >
                    <img
                        src="{{ asset('images/brand/pt-seyra-logo.jpg') }}"
                        alt="{{ __('common.brand.logo_alt') }}"
                        width="1024"
                        height="510"
                        loading="lazy"
                        class="h-12 w-auto"
                    >
                </a>

                <p class="mt-4 text-sm leading-6 text-slate-400">
                    {{ __('nav.footer.description') }}
                </p>

                <p class="mt-4 rounded-lg border border-white/10 bg-white/5 p-3 text-xs leading-5 text-slate-300">
                    {{ __('nav.footer.kbli', ['kbli' => config('seyra.primary_kbli'), 'kbli_title' => __('common.kbli.official_title')]) }}
                </p>
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-white">
                    {{ __('nav.footer.company') }}
                </h2>
                <ul class="mt-4 space-y-3 text-sm">
                    @foreach ([
                        ['label' => __('nav.links.home'), 'logical' => 'home'],
                        ['label' => __('nav.links.about'), 'logical' => 'about'],
                        ['label' => __('nav.links.products'), 'logical' => 'products.index'],
                        ['label' => __('nav.links.quality'), 'logical' => 'quality'],
                    ] as $link)
                        <li>
                            <a
                                href="{{ LocalizedRoute::url($link['logical']) }}"
                                class="text-slate-300 transition hover:text-seyra-green focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                            >
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-white">
                    {{ __('nav.footer.resources') }}
                </h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li>
                        <a
                            href="{{ LocalizedRoute::url('rfq.create') }}"
                            class="text-slate-300 transition hover:text-seyra-green focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            {{ __('nav.footer.rfq') }}
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ LocalizedRoute::url('quality') }}"
                            class="text-slate-300 transition hover:text-seyra-green focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            {{ __('nav.footer.quality') }}
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ LocalizedRoute::url('legal.privacy') }}"
                            class="text-slate-300 transition hover:text-seyra-green focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            {{ __('nav.footer.privacy') }}
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ LocalizedRoute::url('legal.terms') }}"
                            class="text-slate-300 transition hover:text-seyra-green focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            {{ __('nav.footer.terms') }}
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-white">
                    {{ __('nav.footer.export_desk') }}
                </h2>
                <div class="mt-4 space-y-4 text-sm">
                    <div>
                        <p class="text-xs uppercase tracking-[0.14em] text-slate-500">
                            {{ __('nav.footer.email_label') }}
                        </p>
                        <a
                            href="mailto:{{ $email }}"
                            class="mt-1 inline-block break-all font-medium text-white underline decoration-seyra-green/70 underline-offset-4 transition hover:text-seyra-green focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            {{ $email }}
                        </a>
                    </div>
                    @if ($phone !== '')
                        <div>
                            <p class="text-xs uppercase tracking-[0.14em] text-slate-500">
                                {{ __('nav.footer.phone_label') }}
                            </p>
                            <a
                                href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"
                                class="mt-1 inline-block font-medium text-white transition hover:text-seyra-green focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                            >
                                {{ $phone }}
                            </a>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs uppercase tracking-[0.14em] text-slate-500">
                            {{ __('nav.footer.corridor_label') }}
                        </p>
                        <p class="mt-1 leading-6 text-slate-300">
                            {{ $corridor }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-12 border-t border-white/10 pt-6">
            <div class="flex flex-col gap-3 text-xs leading-5 text-slate-500 md:flex-row md:items-center md:justify-between">
                <p>{{ __('nav.footer.copyright', ['year' => now()->year, 'brand' => $legalEntity]) }}</p>
                <p class="max-w-3xl md:text-right">{{ __('nav.footer.disclaimer') }}</p>
            </div>
        </div>
    </div>
</footer>
