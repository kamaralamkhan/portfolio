<?php

return [
    'inertia' => env('SEOTOOLS_INERTIA', false),
    'meta' => [
        'defaults' => [
            'title'       => false,
            'titleBefore' => false,
            'description' => 'NeuraCraft Digital Agency — high-converting websites, Laravel & Next.js SaaS platforms, Python & AI automation, and technical SEO.',
            'separator'   => ' | ',
            'keywords'    => [],
            'canonical'   => 'current',
            'robots'      => 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
        ],
        'webmaster_tags' => [
            'google'    => null,
            'bing'      => null,
            'alexa'     => null,
            'pinterest' => null,
            'yandex'    => null,
            'norton'    => null,
        ],
        'add_notranslate_class' => false,
    ],
    'opengraph' => [
        'defaults' => [
            'title'       => 'NeuraCraft Digital Agency',
            'description' => 'High-converting websites, SaaS platforms, Python/AI automation & technical SEO.',
            'url'         => null,
            'type'        => 'website',
            'site_name'   => 'NeuraCraft',
            'images'      => [],
        ],
    ],
    'twitter' => [
        'defaults' => [
            'card' => 'summary_large_image',
        ],
    ],
    'json-ld' => [
        'defaults' => [
            'title'       => 'NeuraCraft',
            'description' => 'Digital Agency & Full-Stack Engineering Studio',
            'url'         => null,
            'type'        => 'Organization',
            'images'      => [],
        ],
    ],
];
