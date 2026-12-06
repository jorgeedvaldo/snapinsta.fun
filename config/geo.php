<?php

return [
    // Request headers (set by CDNs / reverse proxies) that carry the visitor's ISO country code.
    'country_headers' => [
        'CF-IPCountry',
        'CloudFront-Viewer-Country',
        'X-Vercel-IP-Country',
        'X-AppEngine-Country',
        'X-Country-Code',
    ],

    // Country (ISO 3166-1 alpha-2) => locale slug from config/locales.php.
    'country_locale' => [
        'pt' => ['PT', 'BR', 'AO', 'MZ', 'CV', 'GW', 'ST', 'TL'],
        'en' => ['US', 'GB', 'CA', 'AU', 'NZ', 'IE', 'ZA', 'SG', 'PH', 'NG', 'KE', 'GH', 'PK', 'JM'],
        'es' => ['ES', 'MX', 'AR', 'CO', 'CL', 'PE', 'VE', 'EC', 'GT', 'CU', 'BO', 'DO', 'HN', 'PY', 'SV', 'NI', 'CR', 'PA', 'UY', 'PR', 'GQ'],
        'fr' => ['FR', 'BE', 'LU', 'MC', 'SN', 'CI', 'CM', 'CD', 'MG', 'ML', 'BF', 'NE', 'TD', 'GN', 'HT', 'GA', 'CG', 'BJ', 'TG'],
        'de' => ['DE', 'AT', 'CH', 'LI'],
        'it' => ['IT', 'SM', 'VA'],
        'ar' => ['SA', 'AE', 'EG', 'DZ', 'MA', 'TN', 'IQ', 'JO', 'KW', 'LB', 'LY', 'OM', 'QA', 'SY', 'YE', 'BH', 'SD', 'PS'],
        'hi' => ['IN'],
        'id' => ['ID'],
        'vi' => ['VN'],
        'th' => ['TH'],
        'ja' => ['JP'],
        'ko' => ['KR', 'KP'],
        'zh-cn' => ['CN'],
        'zh-tw' => ['TW', 'HK', 'MO'],
        'ru' => ['RU', 'BY', 'KZ', 'KG'],
        'uk' => ['UA'],
        'pl' => ['PL'],
        'cs' => ['CZ'],
        'ro' => ['RO', 'MD'],
        'tr' => ['TR'],
    ],
];
