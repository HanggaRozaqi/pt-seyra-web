@php
    $contact = config('seyra.contact');
    $contact = is_array($contact) ? $contact : [];
    $email = is_string($contact['email'] ?? null) ? $contact['email'] : 'export@ptseyra.com';
    $rawPhone = is_string($contact['phone'] ?? null) ? trim($contact['phone']) : '';
    $phoneDigits = (string) preg_replace('/[^0-9]/', '', $rawPhone);
    $hasOfficialPhone = $rawPhone !== '' && $rawPhone !== '+62 812-0000-0000' && $phoneDigits !== '';
    $corridor = is_string($contact['operational_corridor'] ?? null)
        ? $contact['operational_corridor']
        : 'Kerinci (Jambi) – West Sumatra, Indonesia';

    $tabs = __('pages.rfq.create.tabs');
    $tabs = is_array($tabs) ? $tabs : [];

    $steps = __('pages.rfq.create.steps');
    $steps = is_array($steps) ? $steps : [];

    $composerConfig = [
        'email' => $email,
        'whatsappDigits' => $hasOfficialPhone ? $phoneDigits : '',
        'tabs' => $tabs,
    ];
@endphp

<x-layouts.app :seo="$seo">
    {{-- Section 1: Compact editorial hero --}}
    <section class="relative isolate overflow-hidden bg-seyra-navy-dark text-white">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,_rgba(100,179,46,0.22),_transparent_46%)]"></div>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green">
                <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                {{ __('pages.rfq.create.eyebrow') }}
            </p>
            <h1 class="mt-4 max-w-3xl text-balance text-3xl font-semibold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                {{ __('pages.rfq.create.title') }}
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-200 sm:text-base">
                {{ __('pages.rfq.create.subtitle') }}
            </p>
        </div>
    </section>

    {{-- Section 2: Interactive 2-tab inquiry composer + minimalist sidebar --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
            <div
                class="lg:col-span-7"
                x-data="{
                    config: @js($composerConfig),
                    activeTab: 'buyer',
                    name: '',
                    location: '',
                    topic: '',
                    volume: '',
                    message: '',
                    copied: false,
                    init() {
                        this.resetTopic();
                    },
                    get current() {
                        return this.config.tabs[this.activeTab] || this.config.tabs.buyer;
                    },
                    switchTab(tabKey) {
                        if (this.activeTab === tabKey) return;
                        this.activeTab = tabKey;
                        this.name = '';
                        this.location = '';
                        this.volume = '';
                        this.message = '';
                        this.copied = false;
                        this.resetTopic();
                    },
                    resetTopic() {
                        const topics = this.current.topics || [];
                        this.topic = topics.length > 0 ? topics[0] : '';
                    },
                    get formattedSubject() {
                        return (this.current.subject_prefix || '') + (this.topic || '');
                    },
                    get formattedBody() {
                        const labels = this.current.output_labels || ['Name', 'Location', 'Topic', 'Volume', 'Notes'];
                        return [
                            labels[0] + ': ' + (this.name.trim() || '-'),
                            labels[1] + ': ' + (this.location.trim() || '-'),
                            labels[2] + ': ' + (this.topic || '-'),
                            labels[3] + ': ' + (this.volume.trim() || '-'),
                            labels[4] + ': ' + (this.message.trim() || '-'),
                        ].join('\n');
                    },
                    get mailtoUrl() {
                        return 'mailto:' + this.config.email
                            + '?subject=' + encodeURIComponent(this.formattedSubject)
                            + '&body=' + encodeURIComponent(this.formattedBody);
                    },
                    get whatsappUrl() {
                        if (!this.config.whatsappDigits) return '#';
                        return 'https://wa.me/' + this.config.whatsappDigits
                            + '?text=' + encodeURIComponent(this.formattedSubject + '\n\n' + this.formattedBody);
                    },
                    copyMessage() {
                        const fullText = this.formattedSubject + '\n\n' + this.formattedBody;
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(fullText).catch(() => {});
                        }
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2000);
                    }
                }"
            >
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    {{ __('pages.rfq.create.tab_heading') }}
                </p>

                <div class="mt-2.5 grid grid-cols-1 gap-3 sm:grid-cols-2" role="tablist" aria-label="{{ __('pages.rfq.create.tab_heading') }}">
                    @foreach ($tabs as $tabKey => $tab)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeTab === '{{ $tabKey }}').toString()"
                            @click="switchTab('{{ $tabKey }}')"
                            :class="activeTab === '{{ $tabKey }}'
                                ? 'border-seyra-navy bg-seyra-navy text-white shadow-sm'
                                : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-50'"
                            class="flex flex-col items-start rounded-xl border px-4 py-3 text-left transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            <span class="text-sm font-semibold">{{ $tab['title'] ?? '' }}</span>
                            <span
                                :class="activeTab === '{{ $tabKey }}' ? 'text-slate-200' : 'text-slate-500'"
                                class="mt-0.5 text-xs"
                            >
                                {{ $tab['description'] ?? '' }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="mt-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <p
                        class="mb-5 rounded-lg border border-slate-200/80 bg-slate-50 px-3.5 py-2.5 text-xs leading-5 text-slate-600"
                        x-text="current.note"
                    ></p>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="inquiry-name" class="block text-xs font-semibold text-slate-700" x-text="current.name_label"></label>
                            <input
                                id="inquiry-name"
                                type="text"
                                x-model="name"
                                :placeholder="current.name_placeholder"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-seyra-green focus:ring-2 focus:ring-seyra-green/20"
                            >
                        </div>
                        <div>
                            <label for="inquiry-location" class="block text-xs font-semibold text-slate-700" x-text="current.location_label"></label>
                            <input
                                id="inquiry-location"
                                type="text"
                                x-model="location"
                                :placeholder="current.location_placeholder"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-seyra-green focus:ring-2 focus:ring-seyra-green/20"
                            >
                        </div>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="inquiry-topic" class="block text-xs font-semibold text-slate-700" x-text="current.topic_label"></label>
                            <select
                                id="inquiry-topic"
                                x-model="topic"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-seyra-green focus:ring-2 focus:ring-seyra-green/20"
                            >
                                <template x-for="item in (current.topics || [])" :key="item">
                                    <option :value="item" x-text="item"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label for="inquiry-volume" class="block text-xs font-semibold text-slate-700" x-text="current.volume_label"></label>
                            <input
                                id="inquiry-volume"
                                type="text"
                                x-model="volume"
                                :placeholder="current.volume_placeholder"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-seyra-green focus:ring-2 focus:ring-seyra-green/20"
                            >
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="inquiry-message" class="block text-xs font-semibold text-slate-700" x-text="current.message_label"></label>
                        <textarea
                            id="inquiry-message"
                            rows="3"
                            x-model="message"
                            :placeholder="current.message_placeholder"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-seyra-green focus:ring-2 focus:ring-seyra-green/20"
                        ></textarea>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a
                            :href="mailtoUrl"
                            href="mailto:{{ $email }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-seyra-green px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M3 4a2 2 0 0 0-2 2v1.161l8.441 4.221a1.25 1.25 0 0 0 1.118 0L19 7.162V6a2 2 0 0 0-2-2H3Z" />
                                <path d="m19 8.839-7.77 3.885a2.75 2.75 0 0 1-2.46 0L1 8.839V14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.839Z" />
                            </svg>
                            <span>{{ __('pages.rfq.create.actions.email') }}</span>
                        </a>

                        @if ($hasOfficialPhone)
                            <a
                                :href="whatsappUrl"
                                href="https://wa.me/{{ $phoneDigits }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 rounded-lg border border-emerald-600/30 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                            >
                                <span>{{ __('pages.rfq.create.actions.whatsapp') }}</span>
                            </a>
                        @endif

                        <button
                            type="button"
                            @click="copyMessage()"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-seyra-navy transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                        >
                            <span x-show="!copied">{{ __('pages.rfq.create.actions.copy') }}</span>
                            <span x-show="copied" x-cloak class="text-seyra-green-dark">{{ __('pages.rfq.create.actions.copied') }}</span>
                        </button>
                    </div>

                    <details class="mt-5 rounded-xl border border-slate-200 bg-slate-50/80 p-3.5 text-xs">
                        <summary class="cursor-pointer select-none font-semibold text-seyra-navy-dark">
                            {{ __('pages.rfq.create.preview_toggle') }}
                        </summary>
                        <div class="mt-3 space-y-2 border-t border-slate-200 pt-3 font-mono text-xs text-slate-700">
                            <p>
                                <span class="font-semibold text-slate-500">{{ __('pages.rfq.create.preview_subject_label') }}:</span>
                                <span class="text-seyra-navy-dark" x-text="formattedSubject"></span>
                            </p>
                            <pre class="whitespace-pre-wrap rounded-lg bg-white p-3 text-xs leading-5 text-slate-700 ring-1 ring-slate-200" x-text="formattedBody"></pre>
                        </div>
                    </details>
                </div>
            </div>

            <aside class="lg:col-span-5">
                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-6 sm:p-7 lg:sticky lg:top-28">
                    <h2 class="text-lg font-semibold text-seyra-navy-dark">
                        {{ __('pages.rfq.create.desk_title') }}
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        {{ __('pages.rfq.create.desk_text') }}
                    </p>

                    <dl class="mt-6 space-y-4 border-t border-slate-200 pt-5 text-sm">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                {{ __('pages.rfq.create.email_label') }}
                            </dt>
                            <dd class="mt-1">
                                <a
                                    href="mailto:{{ $email }}"
                                    class="break-all font-semibold text-seyra-navy underline decoration-seyra-green/60 underline-offset-4 transition hover:text-seyra-green-dark"
                                >
                                    {{ $email }}
                                </a>
                            </dd>
                        </div>

                        @if ($hasOfficialPhone)
                            <div class="border-t border-slate-200 pt-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                    {{ __('pages.rfq.create.whatsapp_label') }}
                                </dt>
                                <dd class="mt-1">
                                    <a
                                        href="https://wa.me/{{ $phoneDigits }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="font-semibold text-seyra-navy transition hover:text-seyra-green-dark"
                                    >
                                        {{ $rawPhone }}
                                    </a>
                                </dd>
                            </div>
                        @endif

                        <div class="border-t border-slate-200 pt-4">
                            <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                {{ __('pages.rfq.create.corridor_label') }}
                            </dt>
                            <dd class="mt-1 text-slate-700">{{ $corridor }}</dd>
                        </div>

                        <div class="border-t border-slate-200 pt-4">
                            <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                                {{ __('pages.rfq.create.response_time_label') }}
                            </dt>
                            <dd class="mt-1 text-slate-700">{{ __('pages.rfq.create.response_time_value') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-4 text-xs leading-5 text-slate-500">
                        <p class="font-semibold text-seyra-navy-dark">{{ __('pages.rfq.create.privacy_title') }}</p>
                        <p class="mt-1">{{ __('pages.rfq.create.scope_note') }}</p>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    {{-- Section 3: Minimalist 3-step horizontal response strip --}}
    <section class="border-t border-slate-200/80 bg-slate-50/70 py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-seyra-green-dark">
                {{ __('pages.rfq.create.steps_eyebrow') }}
            </p>
            <div class="mt-5 grid gap-6 sm:grid-cols-3">
                @foreach ($steps as $step)
                    <div class="border-t-2 border-seyra-green/50 pt-3.5">
                        <p class="text-xs font-bold text-slate-400">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </p>
                        <h3 class="mt-1 text-sm font-semibold text-seyra-navy-dark">
                            {{ $step['title'] ?? '' }}
                        </h3>
                        <p class="mt-1 text-xs leading-5 text-slate-600">
                            {{ $step['description'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
