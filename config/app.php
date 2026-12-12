<?php

declare(strict_types=1);

return [
    'supabase_url'      => $_ENV['SUPABASE_URL'] ?? '',
    'cors_origins'      => array_filter(explode(',', $_ENV['CORS_ORIGINS'] ?? '')),
    'rate_limit_max'    => $_ENV['RATE_LIMIT_MAX'] ?? 60,
    'rate_limit_window' => $_ENV['RATE_LIMIT_WINDOW'] ?? 60,
];
