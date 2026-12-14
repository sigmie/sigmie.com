@php
    $defaultTitle = 'Sigmie — Elasticsearch and OpenSearch for PHP and Rust';
    $defaultDescription = 'Build keyword, vector, and hybrid search with Sigmie for PHP and Rust. Fluent Elasticsearch and OpenSearch APIs with no boilerplate.';
    $props = $page['props'] ?? [];
    $component = $page['component'] ?? '';
    $title = $props['title'] ?? null;
    $description = $props['description'] ?? $defaultDescription;
    $baseUrl = rtrim((string) config('app.url'), '/');
    $cardStem = $props['card'] ?? 'cards/home';
    if (! is_file(public_path("{$cardStem}.png"))) {
        $cardStem = 'cards/home';
    }

    $cardImages = [];
    foreach ([630 => '', 1200 => '-square', 1500 => '-portrait'] as $height => $suffix) {
        $path = "{$cardStem}{$suffix}.png";
        if (is_file(public_path($path))) {
            $revision = substr(sha1_file(public_path($path)), 0, 10);
            $cardImages[$height] = "{$baseUrl}/{$path}?v={$revision}";
        }
    }
    $cardUrls = array_values($cardImages);
    $href = $props['href'] ?? ($baseUrl . ($page['url'] ?? '/'));
    $publishedAt = $props['publishedAt'] ?? null;
    $updatedAt = $props['updatedAt'] ?? null;
    $proficiency = $props['proficiency'] ?? 'Beginner';
    $ogType = in_array($component, ['Post', 'Document']) ? 'article' : 'website';
    $headline = match (true) {
        ! $title => $defaultTitle,
        str_contains($title, 'Sigmie') => $title,
        default => "{$title} — Sigmie",
    };
    $cardAlt = $cardStem === 'cards/home' ? $defaultTitle : $headline;

    $orgId = $baseUrl . '/#organization';
    $graph = [
        [
            '@type' => 'Organization',
            '@id' => $orgId,
            'name' => 'Sigmie',
            'url' => $baseUrl . '/',
            'logo' => $baseUrl . '/logo.png',
            'sameAs' => [
                'https://github.com/sigmie',
                'https://packagist.org/packages/sigmie/sigmie',
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $baseUrl . '/#website',
            'url' => $baseUrl . '/',
            'name' => 'Sigmie',
            'publisher' => ['@id' => $orgId],
        ],
    ];

    $breadcrumbHub = match ($component) {
        'Document' => ['name' => 'Docs', 'item' => $baseUrl . '/docs'],
        default => null,
    };

    if ($component === 'Welcome') {
        $graph[] = [
            '@type' => 'SoftwareApplication',
            'name' => 'Sigmie',
            'applicationCategory' => 'DeveloperApplication',
            'operatingSystem' => 'Cross-platform',
            'url' => $baseUrl . '/',
            'description' => $description,
            'image' => $cardUrls,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
            'publisher' => ['@id' => $orgId],
        ];
    } elseif ($component === 'Document') {
        $graph[] = array_filter([
            '@type' => 'TechArticle',
            'headline' => $title,
            'description' => $description,
            'image' => $cardUrls,
            'url' => $href,
            'mainEntityOfPage' => $href,
            'datePublished' => $publishedAt,
            'dateModified' => $updatedAt ?? $publishedAt,
            'proficiencyLevel' => $proficiency,
            'author' => ['@id' => $orgId],
            'publisher' => ['@id' => $orgId],
        ]);
    }

    if ($breadcrumbHub) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $breadcrumbHub['name'], 'item' => $breadcrumbHub['item']],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $title ?? $headline, 'item' => $href],
            ],
        ];
    }

    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ $headline }}</title>

    <meta name="description" content="{{ $description }}">
    <meta name="author" content="Sigmie Team">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <link rel="canonical" href="{{ $href }}">

    {{-- llms.txt discovery (llmstxt.org spec) --}}
    <link rel="alternate" type="text/markdown" title="llms.txt" href="{{ config('app.url') }}/llms.txt">
    <link rel="alternate" type="text/markdown" title="llms-full.txt" href="{{ config('app.url') }}/llms-full.txt">
    @if (request()->is('docs/*/*'))
    <link rel="alternate" type="text/markdown" title="This page as markdown" href="{{ $href }}.md">
    @endif

    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ $href }}">
    <meta property="og:title" content="{{ $headline }}">
    <meta property="og:description" content="{{ $description }}">
    @foreach ($cardImages as $height => $image)
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="{{ $height }}">
    <meta property="og:image:alt" content="{{ $cardAlt }}">
    @endforeach
    <meta property="og:site_name" content="Sigmie">
    <meta property="og:locale" content="en_US">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $href }}">
    <meta name="twitter:title" content="{{ $headline }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $cardUrls[0] }}">
    <meta name="twitter:image:alt" content="{{ $cardAlt }}">

    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#000000" media="(prefers-color-scheme: dark)">

    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('/site.webmanifest') }}">
    <link rel="mask-icon" href="{{ asset('/safari-pinned-tab.svg') }}" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">

    <script type="application/ld+json">{!! $jsonLd !!}</script>

    <script src="https://analytics.sigmie.com/script.js" data-site="KZAGYEMG" defer></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @routes
    @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="antialiased">
    @inertia
</body>

</html>
