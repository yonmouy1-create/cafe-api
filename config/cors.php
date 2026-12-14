<?php

// Allows the Flutter web build (Chrome/Edge on a random localhost port) to call the API.
// Tokens are sent in the Authorization header, so cookies/credentials are not needed.
return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
