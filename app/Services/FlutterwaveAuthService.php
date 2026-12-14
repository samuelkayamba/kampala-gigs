<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FlutterwaveAuthService
{
    public function getAccessToken()
    {

        //reusing the token for 540 seconds. Once that period expires, Laravel requests another token.
        return Cache::remember(
            'flutterwave.access_token',
            540,
            function () {
                $response = Http::asForm()->post(

                    //reading the values from config/flutterwave.php, rather than accessing .env directly in the service.
                    config('flutterwave.token_url'),
                    [
                        'client_id' => config('flutterwave.client_id'),
                        'client_secret' => config('flutterwave.client_secret'),
                        'grant_type' => 'client_credentials',
                    ]
                );

                if (!$response->successful()) {
                    throw new RuntimeException(
                        'Flutterwave authentication failed. Check the API response and credentials.'
                    );
                }

                $data = $response->json();

                if (empty($data['access_token'])) {
                    throw new RuntimeException(
                        'Flutterwave did not return an access token.'
                    );
                }

                return $data['access_token'];
            }
        );
    }
}
