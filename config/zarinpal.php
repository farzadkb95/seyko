<?php

// Own config file (instead of env() in code) so `php artisan config:cache` works.
return [
    'merchant_id' => env('ZARINPAL_MERCHANT_ID', '00000000-0000-0000-0000-000000000000'),
    'sandbox' => (bool) env('ZARINPAL_SANDBOX', true),
];
