<?php

return [
    'enabled' => env('PAYFLO_ENABLED', false),
    'base_url' => env('PAYFLO_API_URL', 'https://payflo.eu/api/v1'),
    'api_key' => env('PAYFLO_API_KEY'),
    'currency_id' => env('PAYFLO_CURRENCY_ID', 1),
    'country_id' => env('PAYFLO_COUNTRY_ID', 150),
];
