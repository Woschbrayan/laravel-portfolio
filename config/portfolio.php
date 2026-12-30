<?php

$github = 'https://github.com/Woschbrayan';

return [
    'locales' => ['en' => 'en', 'pt' => 'pt_BR'],

    'links' => [
        'GitHub' => $github,
        'LinkedIn' => 'https://www.linkedin.com/in/brayan-wosch-22533a231/',
    ],

    'paper' => 'https://portaldeperiodicos.unibrasil.com.br/index.php/anaisevinci/article/view/7531',

    // Texts are in lang/{locale}/projects.php, under the same keys.
    'projects' => [
        'inventory-manager' => [
            'stack' => ['Laravel', 'React', 'TypeScript', 'Inertia', 'SQLite / MySQL'],
            'image' => 'inventory.jpg',
            'source' => "$github/GestaoDeEstoque",
        ],
        'whatsapp-dashboard' => [
            'stack' => ['Laravel', 'Blade', 'Tailwind CSS', 'REST API'],
            'image' => 'whatsapp.jpg',
            'source' => "$github/painel-wpp",
        ],
        'fleet-app' => [
            'stack' => ['React Native', 'Expo', 'JavaScript'],
            'image' => 'fleet.jpg',
            'source' => "$github/FleetManagementApp",
        ],
        'fiscal-os' => [
            'stack' => ['React', 'TypeScript', 'Python'],
            'image' => 'fiscal.jpg',
            'source' => "$github/Contabilidade-Service",
        ],
        'video-library' => [
            'stack' => ['Vue', 'Node.js', 'Fastify', 'Prisma', 'MySQL'],
            'image' => 'videos.jpg',
            'source' => "$github/fullstack-project",
        ],
        'domain-manager' => [
            'stack' => ['Laravel', 'Blade', 'Tailwind CSS', 'SQLite'],
            'image' => 'domains.jpg',
            'source' => "$github/GestaoDominios",
        ],
    ],
];
