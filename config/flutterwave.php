<?php

return [
    'client_id' => env('FLW_CLIENT_ID'),
    'client_secret' => env('FLW_CLIENT_SECRET'),
    'webhook_secret_hash' => env('FLW_WEBHOOK_SECRET_HASH'),

    'token_url' => env(
        'FLUTTERWAVE_TOKEN_URL',
        'https://idp.flutterwave.com/realms/flutterwave/protocol/openid-connect/token'
    ),

    'api_base_url' => env(
        'FLUTTERWAVE_API_BASE_URL',
        'https://developersandbox-api.flutterwave.com'
    ),
];