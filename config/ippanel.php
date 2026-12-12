<?php

// Fallbacks if the admin hasn't filled the SMS settings page yet.
return [
    'base_url' => env('IPPANEL_BASE_URL', 'https://edge.ippanel.com/v1'),
    'api_key' => env('IPPANEL_API_KEY'),
    'sender' => env('IPPANEL_SENDER'), // e.g. +983000505
];
