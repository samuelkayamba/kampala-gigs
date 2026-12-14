<?php

return [
    'client_id' => env('FLW_CLIENT_ID'),
    'client_secret' => env('FLW_CLIENT_SECRET'),
    'encryption_key' => env('FLW_ENCRYPTION_KEY'),
    'webhook_secret_hash' => env('FLW_WEBHOOK_SECRET_HASH'),

    'token_url' => 'https://idp.flutterwave.com/realms/flutterwave/protocol/openid-connect/token',
    'api_base_url' => 'https://developersandbox-api.flutterwave.com',
];