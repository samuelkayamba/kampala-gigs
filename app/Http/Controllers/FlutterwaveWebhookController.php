<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\FlutterwaveWebhookService;
use App\Services\PaymentService;
use App\Services\FlutterwaveApiService;
use Illuminate\Http\Request;

class FlutterwaveWebhookController extends Controller
{
    public function handle(
        Request $request,
        FlutterwaveWebhookService $webhook,
        PaymentService $payments,
        FlutterwaveApiService $flutterwave
    ) {
        // Validate the exact raw request body before trusting the payload.
        $payload = $request->getContent();
        $signature = $request->header('flutterwave-signature');

        if (!$webhook->isValidSignature($payload, $signature)) {
            return response()->json([
                'message' => 'Invalid webhook signature.',
            ], 401);
        }

        // Decode only after signature validation.
        $event = json_decode($payload, true);

        if (!is_array($event)) {
            return response()->json([
                'message' => 'Invalid webhook payload.',
            ], 400);
        }

        // Ignore event types that are not charge completion notifications.
        if (($event['type'] ?? null) !== 'charge.completed') {
            return response()->json([
                'message' => 'Event ignored.',
            ], 200);
        }

        $data = $event['data'] ?? [];

        $chargeId = $data['id'] ?? null;
        $reference = $data['reference'] ?? null;

        if (!$chargeId || !$reference) {
            return response()->json([
                'message' => 'Missing charge ID or reference.',
            ], 400);
        }

        // Match both the provider charge ID and our local payment reference.
        $payment = Payment::where('provider', 'flutterwave')
            ->where('provider_reference', $chargeId)
            ->where('reference', $reference)
            ->first();

        // A valid notification for an unknown payment must not activate anything.
        if (!$payment) {
            return response()->json([
                'message' => 'No matching payment found.',
            ], 200);
        }

        try {
            // Verify the transaction directly with Flutterwave.
            $payments->verifyAndCompletePayment(
                $payment,
                $flutterwave
            );
        } catch (\Exception $e) {
            report($e);

            // A server-side verification failure should be retried.
            return response()->json([
                'message' => 'Payment verification failed.',
            ], 500);
        }

        return response()->json([
            'message' => 'Webhook processed.',
        ], 200);
    }

}
