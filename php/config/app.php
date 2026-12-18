<?php

$debug = filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN);

return [
    'environment' => getenv('APP_ENV') ?: 'production',
    'debug' => $debug,
    'timezone' => getenv('APP_TIMEZONE') ?: 'Africa/Kigali',
    'api_base_url' => rtrim(
        getenv('API_BASE_URL') ?: 'http://localhost/Fitness%20Challenge%20Tracker/php',
        '/'
    ),
];
