{{-- JSON-LD for a rich page. Expects $page, $canonical, $breadcrumbs (list of [name, url]). --}}
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => collect($breadcrumbs)->values()->map(fn ($crumb, $index) => [
                    '@type' => 'ListItem', 'position' => $index + 1, 'name' => $crumb[0], 'item' => $crumb[1],
                ])->all(),
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => collect($page['faq'])->map(fn ($faq) => [
                    '@type' => 'Question', 'name' => $faq[0],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
                ])->all(),
            ],
            [
                '@type' => 'HowTo',
                'name' => $page['h1'],
                'step' => collect($page['steps'])->map(fn ($step, $index) => ['@type' => 'HowToStep', 'position' => $index + 1, 'text' => $step])->all(),
            ],
            [
                '@type' => 'WebApplication',
                'name' => $page['h1'],
                'url' => $canonical,
                'applicationCategory' => 'MultimediaApplication',
                'operatingSystem' => 'Any',
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
            ],
        ],
    ];
    // Pages without the tool are guides, not web applications.
    if ($plainPage ?? false) {
        array_pop($schema['@graph']);
    }
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
