@use('App\Enums\LegalStatus')
@use('App\Support\LocalizedRoute')

@php
    $legalEntity = is_string(config('seyra.legal_entity_name'))
        ? config('seyra.legal_entity_name')
        : config('seyra.brand_name');
    $kbli = is_string(config('seyra.primary_kbli')) ? config('seyra.primary_kbli') : '46319';

    $contact = config('seyra.contact');
    $contact = is_array($contact) ? $contact : [];
    $email = is_string($contact['email'] ?? null) ? $contact['email'] : 'export@ptseyra.com';
    $phone = is_string($contact['phone'] ?? null) ? $contact['phone'] : '';
    $domicileCity = is_string($contact['domicile_city'] ?? null)
        ? $contact['domicile_city']
        : 'Indonesia';
    $domicileAddress = is_string($contact['domicile_address'] ?? null)
        ? $contact['domicile_address']
        : 'Indonesia';
    $corridor = is_string($contact['operational_corridor'] ?? null)
        ? $contact['operational_corridor']
        : 'Kerinci (Jambi) – West Sumatra, Indonesia';

    $legalGovernance = config('seyra.legal_governance');
    $legalGovernance = is_array($legalGovernance) ? $legalGovernance : [];

    $overviewParagraphs = __('about.overview.paragraphs');
    $overviewParagraphs = is_array($overviewParagraphs) ? $overviewParagraphs : [];

    $values = __('about.principles.values');
    $values = is_array($values) ? $values : [];

    $metrics = __('about.hero.metrics');
    $metrics = is_array($metrics) ? $metrics : [];

    $complianceItems = __('about.compliance.items');
    $complianceItems = is_array($complianceItems) ? $complianceItems : [];
@endphp

<x-layouts.app :seo="$seo">
    {{-- Section 1: Editorial corporate hero --}}
    <section class="relative isolate overflow-hidden bg-seyra-navy-dark text-white">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(100,179,46,0.20),_transparent_44%)]"></div>

        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="max-w-3xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green">
                    <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                    {{ __('about.hero.eyebrow') }}
                </p>

                <h1 class="mt-5 text-balance text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                    {{ __('about.hero.title') }}
                </h1>

                <p class="mt-5 text-base leading-8 text-slate-200 sm:text-lg">
                    {{ __('about.hero.subtitle') }}
                </p>
            </div>

            <div class="mt-10 grid gap-6 border-t border-white/10 pt-8 sm:grid-cols-3">
                @foreach ($metrics as $metric)
                    <div>
                        <p class="text-lg font-semibold tracking-tight text-white">
                            {{ $metric['value'] ?? '' }}
                        </p>
                        <p class="mt-1 text-sm text-slate-300">
                            {{ $metric['label'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 1b: Company overview + origin visual --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
            <div class="lg:col-span-6">
                <x-section-header
                    :eyebrow="__('about.overview.eyebrow')"
                    :title="__('about.overview.title')"
                />

                <div class="mt-6 space-y-4 text-base leading-8 text-slate-600">
                    @foreach ($overviewParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                <figure class="group overflow-hidden rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/60">
                    <img
                        src="{{ asset('images/content/kerinci-highland-origin.jpg') }}"
                        alt="{{ __('about.overview.image_alt') }}"
                        width="1344"
                        height="756"
                        loading="lazy"
                        class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.03]"
                    >
                    <figcaption class="border-t border-slate-200/80 bg-slate-50 px-5 py-3 text-xs font-medium text-slate-600">
                        {{ __('about.overview.image_caption') }}
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Section 2: Vision, mission and borderless operating values --}}
    <section class="border-y border-slate-200/80 bg-slate-50 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-header
                :eyebrow="__('about.principles.eyebrow')"
                :title="__('about.principles.title')"
            />

            <div class="mt-10 grid gap-6 md:grid-cols-2">
                <article class="rounded-2xl border border-slate-200 bg-white p-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-seyra-navy">
                        {{ __('about.principles.vision_title') }}
                    </p>
                    <p class="mt-3 text-base leading-7 text-slate-700">
                        {{ __('about.principles.vision') }}
                    </p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green-dark">
                        {{ __('about.principles.mission_title') }}
                    </p>
                    <p class="mt-3 text-base leading-7 text-slate-700">
                        {{ __('about.principles.mission') }}
                    </p>
                </article>
            </div>

            <div class="mt-10 grid gap-8 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($values as $value)
                    <div class="border-t-2 border-seyra-green/50 pt-4">
                        <h3 class="text-base font-semibold text-seyra-navy-dark">
                            {{ $value['title'] ?? '' }}
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            {{ $value['description'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 3: Corporate and legal governance matrix (KYC) --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-header
                :eyebrow="__('about.governance.eyebrow')"
                :title="__('about.governance.title')"
                :subtitle="__('about.governance.subtitle')"
            />

            <div class="mt-10 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="grid lg:grid-cols-[0.9fr_1.1fr]">
                    <div class="border-b border-slate-200 bg-slate-50 p-6 sm:p-8 lg:border-b-0 lg:border-r">
                        <h3 class="text-lg font-semibold text-seyra-navy-dark">
                            {{ __('about.governance.profile_title') }}
                        </h3>

                        <dl class="mt-6 space-y-5">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                    {{ __('about.governance.entity_label') }}
                                </dt>
                                <dd class="mt-1.5 text-base font-semibold text-seyra-navy-dark">{{ $legalEntity }}</dd>
                            </div>
                            <div class="border-t border-slate-200 pt-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                    {{ __('about.governance.kbli_label') }}
                                </dt>
                                <dd class="mt-1.5 text-sm font-semibold text-seyra-navy-dark">
                                    {{ __('about.governance.kbli_code_label') }} {{ $kbli }}
                                </dd>
                                <dd class="mt-2.5 text-sm leading-6 text-slate-700">
                                    <span class="font-medium text-slate-500">{{ __('about.governance.kbli_official_label') }}:</span>
                                    {{ __('common.kbli.official_title') }}
                                </dd>
                                <dd class="mt-1 text-sm leading-6 text-slate-700">
                                    <span class="font-medium text-slate-500">{{ __('about.governance.kbli_english_label') }}:</span>
                                    {{ __('common.kbli.english_title') }}
                                </dd>
                            </div>
                            <div class="border-t border-slate-200 pt-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                    {{ __('about.governance.domicile_label') }}
                                </dt>
                                @if ($domicileAddress !== $domicileCity)
                                    <dd class="mt-1.5 text-sm leading-6 text-slate-700">{{ $domicileAddress }}</dd>
                                @endif
                                <dd class="{{ $domicileAddress === $domicileCity ? 'mt-1.5' : '' }} text-sm leading-6 text-slate-700">{{ $domicileCity }}</dd>
                            </div>
                            <div class="border-t border-slate-200 pt-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                    {{ __('about.governance.corridor_label') }}
                                </dt>
                                <dd class="mt-1.5 text-sm leading-6 text-slate-700">{{ $corridor }}</dd>
                            </div>
                            <div class="border-t border-slate-200 pt-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                    {{ __('about.governance.contact_label') }}
                                </dt>
                                <dd class="mt-2 text-sm leading-6">
                                    <span class="text-slate-500">{{ __('about.governance.email_label') }}:</span>
                                    <a
                                        href="mailto:{{ $email }}"
                                        class="break-all font-medium text-seyra-navy underline decoration-seyra-green/60 underline-offset-4 transition hover:text-seyra-green-dark"
                                    >
                                        {{ $email }}
                                    </a>
                                </dd>
                                @if ($phone !== '')
                                    <dd class="mt-1 text-sm leading-6">
                                        <span class="text-slate-500">{{ __('about.governance.phone_label') }}:</span>
                                        <a
                                            href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"
                                            class="font-medium text-seyra-navy transition hover:text-seyra-green-dark"
                                        >
                                            {{ $phone }}
                                        </a>
                                    </dd>
                                @endif
                            </div>
                        </dl>
                    </div>

                    <div class="p-6 sm:p-8">
                        <h3 class="text-lg font-semibold text-seyra-navy-dark">
                            {{ __('about.governance.documents_title') }}
                        </h3>

                        <div class="mt-5 overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-left">
                                <thead>
                                    <tr>
                                        <th scope="col" class="pb-3 pr-4 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                            {{ __('common.labels.document') }}
                                        </th>
                                        <th scope="col" class="pb-3 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                            {{ __('common.labels.status') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($legalGovernance as $documentKey => $document)
                                        @php
                                            $documentKey = is_string($documentKey) ? $documentKey : (string) $documentKey;
                                            $statusValue = is_array($document) && is_string($document['status'] ?? null)
                                                ? $document['status']
                                                : 'in_progress';
                                            $status = LegalStatus::tryFrom($statusValue) ?? LegalStatus::InProgress;
                                            $documentLabel = __('common.legal_documents.'.$documentKey);
                                        @endphp
                                        <tr>
                                            <td class="py-3.5 pr-4 text-sm leading-6 text-slate-700">
                                                {{ is_string($documentLabel) ? $documentLabel : $documentKey }}
                                            </td>
                                            <td class="py-3.5 align-top">
                                                <x-legal-status-badge :status="$status" />
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <p class="mt-4 text-xs leading-6 text-slate-500">
                            {{ __('about.governance.documents_note') }}
                        </p>

                        <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                            <p class="text-sm font-semibold text-amber-900">
                                {{ __('about.governance.note_title') }}
                            </p>
                            <p class="mt-1 text-sm leading-6 text-amber-900/85">
                                {{ __('about.governance.note') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 4: Trade, customs & banking compliance + inspection photo --}}
    <section class="border-t border-slate-200/80 bg-slate-50 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-6">
                    <x-section-header
                        :eyebrow="__('about.compliance.eyebrow')"
                        :title="__('about.compliance.title')"
                        :subtitle="__('about.compliance.subtitle')"
                    />

                    <dl class="mt-8 divide-y divide-slate-200 border-t border-slate-200">
                        @foreach ($complianceItems as $item)
                            <div class="py-4">
                                <dt class="text-sm font-semibold text-seyra-navy-dark">
                                    {{ $item['title'] ?? '' }}
                                </dt>
                                <dd class="mt-1 text-sm leading-6 text-slate-600">
                                    {{ $item['description'] ?? '' }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="lg:col-span-6">
                    <figure class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg shadow-slate-200/60">
                        <img
                            src="{{ asset('images/content/export-quality-inspection.jpg') }}"
                            alt="{{ __('about.compliance.image_alt') }}"
                            width="1344"
                            height="756"
                            loading="lazy"
                            class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.03]"
                        >
                    </figure>

                    <p class="mt-4 text-xs leading-6 text-slate-500">
                        {{ __('about.compliance.note') }}
                    </p>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <a
                            href="{{ LocalizedRoute::url('rfq.create') }}"
                            class="inline-flex items-center justify-center rounded-lg bg-seyra-green px-5 py-3 text-sm font-semibold text-white transition hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            {{ __('common.actions.request_quotation') }}
                        </a>
                        <a
                            href="{{ LocalizedRoute::url('legal.terms') }}"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-seyra-navy transition hover:border-seyra-green/50 hover:text-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            {{ __('common.actions.read_terms') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
