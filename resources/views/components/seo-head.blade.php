<title>{{ $meta->title }}</title>
<meta name="description" content="{{ $meta->description }}">
<meta name="robots" content="index, follow">

<link rel="canonical" href="{{ $meta->canonicalUrl }}">

@foreach ($meta->alternates as $hreflang => $href)
    <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
@endforeach

<meta property="og:title" content="{{ $meta->title }}">
<meta property="og:description" content="{{ $meta->description }}">
<meta property="og:url" content="{{ $meta->canonicalUrl }}">
<meta property="og:type" content="{{ $meta->ogType }}">
<meta property="og:locale" content="{{ $meta->locale === 'id' ? 'id_ID' : 'en_US' }}">

@if ($meta->ogImage !== null)
    <meta property="og:image" content="{{ $meta->ogImage }}">
    <meta property="og:image:alt" content="{{ __('common.brand.logo_alt') }}">
@endif

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $meta->title }}">
<meta name="twitter:description" content="{{ $meta->description }}">

@if ($meta->ogImage !== null)
    <meta name="twitter:image" content="{{ $meta->ogImage }}">
@endif

@if ($meta->jsonLd !== [])
    <script type="application/ld+json">{!! json_encode($meta->jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
