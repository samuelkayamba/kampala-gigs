<?php

namespace App\Http\Controllers;

use App\Models\listing;
use App\Models\Payment;
use App\Services\FlutterwaveApiService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{

        // Displays the checkout page for a listing.
public function checkout($listingId)
{
    $listing = listing::findOrFail($listingId);

    if (
    Auth::user()->role !== 'employer' ||
    (int) $listing->user_id !== (int) Auth::id()
) {
    abort(403);
}

if ($listing->status !== 'approved') {
    abort(403, 'Only approved listings can be featured.');
}

    return view('payments.checkout', compact('listing'));
}


// Creates a pending payment after validating checkout details.
public function initiate(
    Request $request,
    $listingId,
    PaymentService $payments,
    FlutterwaveApiService $flutterwave
) {
    $listing = listing::findOrFail($listingId);

    // Only the owner can pay to feature this listing.
    if (
    Auth::user()->role !== 'employer' ||
    (int) $listing->user_id !== (int) Auth::id()
) {
    abort(403);
}

if ($listing->status !== 'approved') {
    abort(403, 'Only approved listings can be featured.');
}

    // Validate the submitted checkout information.
    $validated = $request->validate([
        'payment_method' => 'required|in:mtn,airtel',
        'mobile_number' => [
            'required',
            'regex:/^(?:\+256|256|0)?7\d{8}$/',
        ],
    ]);

    // Create the local pending payment record.
    $payment = $payments->createPendingPayment(
        Auth::user(),
        $listing,
        $validated['payment_method'],
        $validated['mobile_number']
    );

    try {
        // Initiate the payment with Flutterwave.
        $payment = $payments->initiateFlutterwavePayment(
            $payment,
            $flutterwave
        );
    } catch (\Exception $e) {
        report($e);

        return redirect()
            ->back()
            ->with('error', 'We could not initiate your mobile money payment. Please try again.');
    }

    return redirect()->route('payments.pending', $payment->id);
}

// Displays a specific payment's pending status.
public function pending($paymentId)
{
    $payment = Payment::with('listing')
        ->where('id', $paymentId)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    return view('payments.pending', compact('payment'));
}

    // Verifies an existing Flutterwave payment.
public function verify(
    $payment,
    PaymentService $payments,
    FlutterwaveApiService $flutterwave
) {
    $payment = Payment::where('id', $payment)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    try {
        $payment = $payments->verifyAndCompletePayment(
            $payment,
            $flutterwave
        );
    } catch (\Exception $e) {
        report($e);

        return redirect()
            ->route('payments.pending', $payment->id)
            ->with('error', 'We could not verify your payment. Please try again.');
    }

    if ($payment->status === 'paid') {
    return redirect()
        ->route('payments.success', $payment->listing_id)
        ->with('success', 'Payment verified successfully. Your listing is now featured.');
}

if ($payment->status === 'failed') {
    return redirect()
        ->route('payments.failed', $payment->listing_id)
        ->with('error', 'The payment was unsuccessful.');
}

return redirect()
    ->route('payments.pending', $payment->id)
    ->with('warning', 'Your payment is still pending. Please complete the authorisation on your phone.');
}


    //retrieves the authenticated employer's payment history.
    public function history()
{
    $payments = Payment::with('listing')
        ->where('user_id', Auth::id())
        ->latest()
        ->paginate(10);

    return view('payments.history', compact('payments'));
}
 // Displays a successful payment for the authenticated user.
public function success($listingId)
{
    $payment = Payment::with('listing')
        ->where('user_id', Auth::id())
        ->where('listing_id', $listingId)
        ->where('status', 'paid')
        ->latest()
        ->firstOrFail();

    return view('payments.success', compact('payment'));
}

// Displays a failed payment for the authenticated user.
public function failed($listingId)
{
    $payment = Payment::with('listing')
        ->where('user_id', Auth::id())
        ->where('listing_id', $listingId)
        ->where('status', 'failed')
        ->latest()
        ->firstOrFail();

    return view('payments.failed', compact('payment'));
}

}
