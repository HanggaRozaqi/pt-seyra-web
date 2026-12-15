@use('App\Support\LocalizedRoute')

@php
    $currentLocale = app()->getLocale();
    $currentLogical = LocalizedRoute::logicalNameFromRoute(request()->route()?->getName());

    $navItems = [
        [
            'label' => __('nav.links.home'),
            'logical' => 'home',
        ],
        [
            'label' => __('nav.links.about'),
            'logical' => 'about',
        ],
        [
            'label' => __('nav.links.products'),
            'logical' => 'products.index',
        ],
        [
            'label' => __('nav.links.quality'),
            'logical' => 'quality',
        ],
    ];

    $isActive = static function (string $logical) use ($currentLogical): bool {
        if ($logical === 'products.index') {
            return in_array($currentLogical, ['products.index', 'products.show'], true);
        }

        return $logical === $currentLogical;
    };
@endphp

<header
    x-data="{ mobileMenuOpen: false }"
    @keydown.escape.window="mobileMenuOpen = false"
    class="sticky top-0 z-50"
>
    <div class="bg-seyra-navy-dark text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-1 text-[11px] font-medium tracking-wide sm:px-6 lg:px-8">
            <p class="truncate text-white/75">
                {{ __('nav.compliance.kbli', ['kbli' => config('seyra.primary_kbli')]) }}
            </p>
            <p class="hidden shrink-0 items-center gap-2 text-white/75 lg:flex">
                <span class="h-1.5 w-1.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                {{ __('nav.compliance.species') }}
            </p>
        </div>
    </div>

    <div class="border-b border-slate-200/80 bg-white/95 shadow-xs backdrop-blur-md">
        <div class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <a
                href="{{ LocalizedRoute::url('home') }}"
                class="flex shrink-0 items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-seyra-green"
                aria-label="{{ __('nav.brand.home_aria') }}"
            >
                <img
                    src="{{ asset('images/brand/pt-seyra-logo.jpg') }}"
                    alt="{{ __('common.brand.logo_alt') }}"
                    width="1024"
                    height="510"
                    class="h-10 w-auto sm:h-12"
                >
            </a>

            <nav class="hidden items-center gap-0.5 lg:flex" aria-label="{{ __('nav.primary_navigation') }}">
                @foreach ($navItems as $item)
                    @php($active = $isActive($item['logical']))
                    <a
                        href="{{ LocalizedRoute::url($item['logical']) }}"
                        @if ($active) aria-current="page" @endif
                        class="relative rounded-md px-3 py-2 text-sm font-semibold transition {{ $active ? 'text-seyra-navy' : 'text-slate-600 hover:bg-slate-50 hover:text-seyra-navy' }} focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                    >
                        {{ $item['label'] }}
                        @if ($active)
                            <span class="absolute inset-x-3 -bottom-0.5 h-0.5 rounded-full bg-seyra-green" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <div class="flex items-center rounded-full border border-slate-200 bg-slate-50 p-0.5 text-xs font-bold" aria-label="{{ __('nav.language.label') }}">
                    <a
                        href="{{ LocalizedRoute::switchUrl(request(), 'id') }}"
                        lang="id"
                        hreflang="id"
                        @if ($currentLocale === 'id') aria-current="true" @endif
                        title="{{ __('nav.language.id') }}"
                        class="rounded-full px-2.5 py-1.5 transition {{ $currentLocale === 'id' ? 'bg-seyra-navy text-white shadow-sm' : 'text-slate-600 hover:text-seyra-navy' }}"
                    >
                        {{ __('nav.language.short_id') }}
                    </a>
                    <a
                        href="{{ LocalizedRoute::switchUrl(request(), 'en') }}"
                        lang="en"
                        hreflang="en"
                        @if ($currentLocale === 'en') aria-current="true" @endif
                        title="{{ __('nav.language.en') }}"
                        class="rounded-full px-2.5 py-1.5 transition {{ $currentLocale === 'en' ? 'bg-seyra-navy text-white shadow-sm' : 'text-slate-600 hover:text-seyra-navy' }}"
                    >
                        {{ __('nav.language.short_en') }}
                    </a>
                </div>

                <a
                    href="{{ LocalizedRoute::url('rfq.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-seyra-green px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-seyra-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                >
                    {{ __('nav.actions.request_quotation') }}
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>

            <div class="flex items-center gap-2 lg:hidden">
                <div class="flex items-center rounded-full border border-slate-200 bg-slate-50 p-0.5 text-[11px] font-bold" aria-label="{{ __('nav.language.label') }}">
                    <a
                        href="{{ LocalizedRoute::switchUrl(request(), 'id') }}"
                        lang="id"
                        hreflang="id"
                        @if ($currentLocale === 'id') aria-current="true" @endif
                        class="rounded-full px-2 py-1 {{ $currentLocale === 'id' ? 'bg-seyra-navy text-white' : 'text-slate-600' }}"
                    >
                        {{ __('nav.language.short_id') }}
                    </a>
                    <a
                        href="{{ LocalizedRoute::switchUrl(request(), 'en') }}"
                        lang="en"
                        hreflang="en"
                        @if ($currentLocale === 'en') aria-current="true" @endif
                        class="rounded-full px-2 py-1 {{ $currentLocale === 'en' ? 'bg-seyra-navy text-white' : 'text-slate-600' }}"
                    >
                        {{ __('nav.language.short_en') }}
                    </a>
                </div>

                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-seyra-navy transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-seyra-green"
                    @click="mobileMenuOpen = ! mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="mobile-navigation"
                    aria-label="{{ __('nav.actions.open_menu') }}"
                >
                    <svg x-show="! mobileMenuOpen" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M2 4.75A.75.75 0 0 1 2.75 4h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 4.75Zm0 5A.75.75 0 0 1 2.75 9h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 9.75Zm0 5a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                </button>
            </div>
        </div>

        <div
            id="mobile-navigation"
            x-show="mobileMenuOpen"
            x-cloak
            x-transition.origin.top
            class="border-t border-slate-200 bg-white lg:hidden"
        >
            <nav class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6" aria-label="{{ __('nav.primary_navigation') }}">
                @foreach ($navItems as $item)
                    @php($active = $isActive($item['logical']))
                    <a
                        href="{{ LocalizedRoute::url($item['logical']) }}"
                        @click="mobileMenuOpen = false"
                        @if ($active) aria-current="page" @endif
                        class="flex items-center justify-between rounded-lg px-3 py-3 text-base font-semibold transition {{ $active ? 'bg-seyra-green/10 text-seyra-navy' : 'text-slate-700 hover:bg-slate-50 hover:text-seyra-navy' }}"
                    >
                        {{ $item['label'] }}
                        <svg class="h-4 w-4 {{ $active ? 'text-seyra-green-dark' : 'text-slate-400' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
                        </svg>
                    </a>
                @endforeach

                <div class="pt-3">
                    <a
                        href="{{ LocalizedRoute::url('rfq.create') }}"
                        @click="mobileMenuOpen = false"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-seyra-green px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-seyra-green-dark"
                    >
                        {{ __('nav.actions.request_quotation') }}
                    </a>
                </div>
            </nav>
        </div>
    </div>
</header>
