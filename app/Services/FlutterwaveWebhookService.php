<?php

namespace App\Services;

class FlutterwaveWebhookService
{

    //This is the security gate that prevents unauthenticated requests from pretending to be Flutterwave notifications
    public function isValidSignature($payload, $signature)
    {
        $secretHash = config('flutterwave.webhook_secret_hash');

        if (empty($secretHash) || empty($signature)) {
            return false;
        }

        // Generate the expected v4 webhook signature.
        $expectedSignature = base64_encode(
            hash_hmac('sha256', $payload, $secretHash, true)
        );

        // Compare signatures safely.
        return hash_equals($expectedSignature, $signature);
    }
}