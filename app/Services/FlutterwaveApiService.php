<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class FlutterwaveApiService
{
    protected $auth;

    public function __construct(FlutterwaveAuthService $auth)
    {
        $this->auth = $auth;
    }

    public function getMobileNetworks($country)
    {
        $token = $this->auth->getAccessToken();

        // Add the Bearer authorization header.
        $response = Http::withToken($token)
            ->acceptJson()
            ->get(
                config('flutterwave.api_base_url') . '/mobile-networks',
                [
                    'country' => $country,
                ]
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Could not retrieve mobile networks. HTTP status: '
                . $response->status()
            );
        }

        return $response->json('data');
    }

    public function createCustomer($user, $idempotencyKey)
    {
        $token = $this->auth->getAccessToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->withHeaders([
                'X-Trace-Id' => (string) Str::uuid(),
                'X-Idempotency-Key' => $idempotencyKey,
            ])
            ->post(
                config('flutterwave.api_base_url') . '/customers',
                [
                    'email' => $user->email,
                ]
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Flutterwave customer creation failed. HTTP status: '
                . $response->status()
            );
        }

        $customer = $response->json('data');

        if (empty($customer['id'])) {
            throw new RuntimeException(
                'Flutterwave did not return a customer ID.'
            );
        }

        return $customer;
    }


public function createMobileMoneyPaymentMethod($payment)
{
    $token = $this->auth->getAccessToken();

    // Convert the stored number to digits only.
    $phoneNumber = preg_replace('/\D/', '', $payment->mobile_number);

    // Remove Uganda's country code if it is already present.
    if (substr($phoneNumber, 0, 3) === '256') {
        $phoneNumber = substr($phoneNumber, 3);
    }

    // Remove the leading zero if the number uses local format.
    if (substr($phoneNumber, 0, 1) === '0') {
        $phoneNumber = substr($phoneNumber, 1);
    }

    // Convert the locally stored network to Flutterwave's network name.
   if (!in_array($payment->payment_method, ['airtel', 'mtn'])) {
    throw new RuntimeException('Unsupported mobile money network.');
}

$network = $payment->payment_method === 'airtel'
    ? 'Airtel'
    : 'MTN';

if (!preg_match('/^7\d{8}$/', $phoneNumber)) {
    throw new RuntimeException('Invalid Uganda mobile number.');
}

    $response = Http::withToken($token)
        ->acceptJson()
        ->withHeaders([
            'X-Trace-Id' => (string) Str::uuid(),
            'X-Idempotency-Key' => $payment->reference . '-payment-method',
        ])

        //sending the data to Flutterwave's /payment-methods endpoint
        ->post(
            config('flutterwave.api_base_url') . '/payment-methods',
            [
                'type' => 'mobile_money',
                'mobile_money' => [
                    'country_code' => '256',
                    'network' => $network,
                    'phone_number' => $phoneNumber,
                ],
            ]
        );

    if (!$response->successful()) {
        throw new RuntimeException(
            'Flutterwave payment method creation failed. HTTP status: '
            . $response->status()
        );
    }

    $paymentMethod = $response->json('data');

    if (empty($paymentMethod['id'])) {
        throw new RuntimeException(
            'Flutterwave did not return a payment method ID.'
        );
    }

    return $paymentMethod;
}


public function createCharge($payment)
{
    // Make sure the required local records exist.
    if (
        empty($payment->provider_customer_id) ||
        empty($payment->provider_payment_method_id)
    ) {
        throw new RuntimeException(
            'Payment is missing its Flutterwave customer or payment method ID.'
        );
    }

    $token = $this->auth->getAccessToken();

    $response = Http::withToken($token)
        ->acceptJson()
        ->withHeaders([
            'X-Trace-Id' => (string) Str::uuid(),
            'X-Idempotency-Key' => $payment->reference . '-charge',
        ])
        ->post(
            config('flutterwave.api_base_url') . '/charges',
            [
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'reference' => $payment->reference,
                'customer_id' => $payment->provider_customer_id,
                'payment_method_id' => $payment->provider_payment_method_id,
            ]
        );

    if (!$response->successful()) {
        throw new RuntimeException(
    'Flutterwave charge creation failed. HTTP status: '
    . $response->status()
);
    }

    $charge = $response->json('data');

    if (empty($charge['id'])) {
        throw new RuntimeException(
            'Flutterwave did not return a charge ID.'
        );
    }

    return $charge;
}



public function verifyCharge($payment)
{
    if (empty($payment->provider_reference)) {
        throw new RuntimeException(
            'Payment does not have a Flutterwave charge ID.'
        );
    }

    $token = $this->auth->getAccessToken();

    $response = Http::withToken($token)
        ->acceptJson()
        ->withHeaders([
            'X-Trace-Id' => (string) Str::uuid(),
        ])
        ->get(
            config('flutterwave.api_base_url')
            . '/charges/'
            . $payment->provider_reference
        );

    if (!$response->successful()) {
        throw new RuntimeException(
            'Flutterwave charge retrieval failed. HTTP status: '
            . $response->status()
        );
    }

    $charge = $response->json('data');

    if (empty($charge['id'])) {
        throw new RuntimeException(
            'Flutterwave did not return charge data.'
        );
    }

    return $charge;
}


}
