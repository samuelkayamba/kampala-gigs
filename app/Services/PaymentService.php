<?php

namespace App\Services;

use App\Models\Payment;
use App\Services\FlutterwaveApiService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use RuntimeException;


class PaymentService
{
    public function createPendingPayment(
        $user,
        $listing,
        $paymentMethod,
        $mobileNumber
    ) {
        return Payment::create([
            'user_id' => $user->id,
            'listing_id' => $listing->id,
            'reference' => (string) Str::uuid(),
            'amount' => config('featured.price'),
            'currency' => config('featured.currency'),
            'status' => 'pending',
            'payment_method' => $paymentMethod,
            'mobile_number' => $mobileNumber,
        ]);
    }

    public function initiateFlutterwavePayment(
    Payment $payment,
    FlutterwaveApiService $flutterwave
) {
    // Identify this payment as a Flutterwave payment.
    $payment->provider = 'flutterwave';
    $payment->save();

    // Reuse an existing Flutterwave customer ID if available.
    if (empty($payment->provider_customer_id)) {
        $previousPayment = Payment::where('user_id', $payment->user_id)
            ->where('provider', 'flutterwave')
            ->whereNotNull('provider_customer_id')
            ->latest()
            ->first();

        if ($previousPayment) {
            $payment->provider_customer_id =
                $previousPayment->provider_customer_id;
        } else {
            $customer = $flutterwave->createCustomer(
                $payment->user,
                $payment->reference
            );

            $payment->provider_customer_id = $customer['id'];
        }

        $payment->save();
    }

    // Create a mobile money payment method if needed.
    if (empty($payment->provider_payment_method_id)) {
        $paymentMethod = $flutterwave->createMobileMoneyPaymentMethod(
            $payment
        );

        $payment->provider_payment_method_id = $paymentMethod['id'];
        $payment->save();
    }

    // Create the charge if one has not already been created.
   if (empty($payment->provider_reference)) {
    $charge = $flutterwave->createCharge($payment);

    $payment->provider_reference = $charge['id'];

    $payment->payment_instruction = data_get(
        $charge,
        'next_action.payment_instruction.note'
    );

    $payment->save();
}

    return $payment->fresh();
}


//checks the charge ID, local reference, amount, currency, customer ID and payment-method ID.
//It also only activates the listing when Flutterwave reports succeeded
public function verifyAndCompletePayment(
    Payment $payment,
    FlutterwaveApiService $flutterwave
) {
    // A payment already completed must not be processed again.
    if ($payment->status === 'paid') {
        return $payment;
    }

    // Retrieve the latest charge directly from Flutterwave.
    $charge = $flutterwave->verifyCharge($payment);

    // Verify that the returned charge belongs to this local payment.
    $matchesPayment =
        isset($charge['id']) &&
        $charge['id'] === $payment->provider_reference &&

        isset($charge['reference']) &&
        $charge['reference'] === $payment->reference &&

        isset($charge['amount']) &&
        (float) $charge['amount'] === (float) $payment->amount &&

        isset($charge['currency']) &&
        $charge['currency'] === $payment->currency &&

        isset($charge['customer_id']) &&
        $charge['customer_id'] === $payment->provider_customer_id &&

        isset($charge['payment_method_details']['id']) &&
        $charge['payment_method_details']['id']
            === $payment->provider_payment_method_id;

    if (!$matchesPayment) {
        throw new RuntimeException(
            'Flutterwave charge details do not match the local payment.'
        );
    }

    // A pending charge must remain pending.
if ($charge['status'] === 'pending') {
    return $payment->fresh();
}

    // Record a verified unsuccessful charge.
    // Record a verified unsuccessful charge safely.
if (in_array($charge['status'], ['failed', 'voided'])) {
    return DB::transaction(function () use ($payment) {

        $lockedPayment = Payment::where('id', $payment->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Never downgrade a payment that has already been completed.
        if ($lockedPayment->status === 'paid') {
            return $lockedPayment;
        }

        $lockedPayment->status = 'failed';
        $lockedPayment->save();

        return $lockedPayment->fresh();
    });
}

    // Do not accept any unrecognised provider status.
    if ($charge['status'] !== 'succeeded') {
        throw new RuntimeException(
            'Flutterwave returned an unrecognised payment status.'
        );
    }

    // Complete the payment and feature the listing atomically.
    return DB::transaction(function () use ($payment) {

        $lockedPayment = Payment::where('id', $payment->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Another verification request may already have completed it.
        if ($lockedPayment->status === 'paid') {
            return $lockedPayment;
        }

        $listing = $lockedPayment->listing()
            ->lockForUpdate()
            ->firstOrFail();

        $lockedPayment->status = 'paid';
        $lockedPayment->paid_at = now();
        $lockedPayment->save();

        // Extend an existing active promotion instead of shortening it.
        $startDate = $listing->featured_until &&
            $listing->featured_until->isFuture()
                ? $listing->featured_until
                : now();

        $listing->featured_until = $startDate->copy()->addDays(
            config('featured.duration_days')
        );

        $listing->save();

        return $lockedPayment->fresh();
    });
}

}