<?php

namespace Tests\Feature;

use App\Models\listing;
use App\Models\Payment;
use App\Models\User;
use App\Services\FlutterwaveApiService;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Mockery;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_payment_has_pending_status()
    {
        // create the user and listing
        $user = User::factory()->create();

        $listing = listing::factory()->create([
            'user_id' => $user->id,
        ]);

        // create a payment
        $payment = Payment::create([
            'user_id' => $user->id,
            'listing_id' => $listing->id,
            'reference' => 'TEST-PAYMENT-001',
            'provider' => 'flutterwave',
            'amount' => 10000,
            'currency' => 'UGX',
        ]);

        $payment->refresh();

        // check the default payment status
        $this->assertEquals('pending', $payment->status);
    }

    public function test_new_payment_has_no_paid_at_date()
    {
        $user = User::factory()->create();

        $listing = listing::factory()->create([
            'user_id' => $user->id,
        ]);

        $payment = Payment::create([
            'user_id' => $user->id,
            'listing_id' => $listing->id,
            'reference' => 'TEST-PAYMENT-002',
            'provider' => 'flutterwave',
            'amount' => 10000,
            'currency' => 'UGX',
        ]);

        $this->assertNull($payment->paid_at);
    }


public function test_payment_reference_must_be_unique()
{
    // create a user and listing
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    // Create the first payment
    Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'DUPLICATE-REF-001',
        'provider' => 'flutterwave',
        'amount' => 10000,
        'currency' => 'UGX',
    ]);



    // creating another payment with the same reference fails
    $this->expectException(\Illuminate\Database\QueryException::class);

     //payment with duplicated reference.
    Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'DUPLICATE-REF-001',
        'provider' => 'flutterwave',
        'amount' => 10000,
        'currency' => 'UGX',
    ]);

}

public function test_payment_belongs_to_correct_user_and_listing()
{
    // create two users and two listings
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    // Create a payment connecting this user and listing
    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'RELATIONSHIP-TEST-001',
        'provider' => 'flutterwave',
        'amount' => 10000,
        'currency' => 'UGX',
    ]);

    // retrieve the related record through accessing the relationship property and retrieving the related user model.
    $paymentUser = $payment->user;
    // retrieve the related record through accessing the relationship property and retrieving the related listing model.
    $paymentListing = $payment->listing;

    // verify that the relationships point to the correct records
    $this->assertEquals($user->id, $paymentUser->id);

    $this->assertEquals($listing->id, $paymentListing->id);
}


public function test_listing_can_have_multiple_payment_attempts()
{
    // create a user and listing
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    // Create the first payment attempt
    Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'ATTEMPT-001',
        'provider' => 'flutterwave',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'failed',
    ]);

    // Create the second payment attempt
    Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'ATTEMPT-002',
        'provider' => 'flutterwave',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    // retrieve all payments belonging to this listing
    $payments = $listing->payments;

    // the listing has two payment attempts
    $this->assertCount(2, $payments);
}


public function test_authenticated_listing_owner_can_initiate_payment()
{
    $user = User::factory()->create([
    'role' => 'employer',
]);

    $listing = listing::factory()->create([
    'user_id' => $user->id,
    'status' => 'approved',
]);

    $flutterwave = Mockery::mock(FlutterwaveApiService::class);

    $flutterwave->shouldReceive('createCustomer')
        ->once()
        ->andReturn([
            'id' => 'customer_test_001',
        ]);

    $flutterwave->shouldReceive('createMobileMoneyPaymentMethod')
        ->once()
        ->andReturn([
            'id' => 'method_test_001',
        ]);

    $flutterwave->shouldReceive('createCharge')
        ->once()
        ->andReturn([
            'id' => 'charge_test_001',
        ]);

    $this->app->instance(FlutterwaveApiService::class, $flutterwave);

    $response = $this->actingAs($user)->post(
        route('payments.initiate', ['listingId' => $listing->id]),
        [
            'payment_method' => 'mtn',
            'mobile_number' => '0771234567',
        ]
    );

    $response->assertRedirect(
        route('payments.pending', Payment::first()->id)
    );

    $this->assertDatabaseHas('payments', [
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'payment_method' => 'mtn',
        'mobile_number' => '0771234567',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
        'provider' => 'flutterwave',
        'provider_customer_id' => 'customer_test_001',
        'provider_payment_method_id' => 'method_test_001',
        'provider_reference' => 'charge_test_001',
    ]);

    $this->assertEquals(1, Payment::count());
}
public function test_employer_can_view_own_payment_history()
{
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'PAY-HISTORY-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($user)
        ->get(route('payments.history'));

    $response->assertStatus(200);

    $response->assertSee('PAY-HISTORY-001');

    $response->assertSee($listing->title);
}


public function test_employer_with_no_payments_sees_empty_history()
{
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('payments.history'));

    $response->assertStatus(200);

    $response->assertSee('No Payment History Yet');
}


public function guest_tries_to_initiate_payment_and_fails(){
    $guestpayment = Payment::create([
        'user_id' => 'guest',
        'listing_id' => 'guest',
        'reference' => 'GUEST-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $guestpayment->assertForbidden();
    $this->assertDatabaseCount(0,'payments');
}

public function employer_tries_to_initiate_payment_for_someone_elses_listing(){
    $employer1 = User::factory()->create();
    $listingForEmployer1 = listing::factory()->create([
        'user_id' => $employer1->id,
    ]);
    $employer2 = User::factory()->create();
    $payment = Payment::create([
        'user_id' => $employer2->id,
        'listing_id' => $listingForEmployer1->user_id,
        'reference' => 'GUEST-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $payment->assertForbidden();
    $this->assertDatabaseCount(0,'payments');
}

public function user_or_browser_attempts_to_submit_different_price(){
    $employer = User::factory()->create();
    $listing = listing::factory()->create([
        'user_id' => $employer->id,
    ]);
    $payment = Payment::create([
        'user_id' => $employer->id,
        'listing_id' => $listing->user_id,
        'reference' => 'GUEST-001',
        'amount' => 100,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $payment->assertForbidden();
    $this->assertDatabaseCount(0,'payments');
    $this->assertDatabaseMissing('payments',$payment);
}


public function payment_remains_pending(){
    $employer = User::factory()->create();
    $listing = listing::factory()->create([
        'user_id' => $employer->id,
    ]);
    $payment = Payment::create([
        'user_id' => $employer->id,
        'listing_id' => $listing->user_id,
        'reference' => 'GUEST-001',
        'amount' => 1000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $this->assertDatabaseCount(1,'payments');
    $this->assertDatabaseHas('payments',['status' => 'pending']);
}

public function test_an_employer_cannot_see_another_employers_payments()
{
    $user = User::factory()->create();
    $user2 = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'PAY-HISTORY-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($user2)
        ->get(route('payments.history'));

    $response->assertOk();
    $response->assertDontSee('PAY-HISTORY-001');
}

public function test_successful_payment_features_listing_for_seven_days()
{
    Carbon::setTestNow(Carbon::parse('2026-12-13 10:00:00'));

    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
        'featured_until' => null,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'SUCCESS-TEST-001',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_test_001',
        'provider_customer_id' => 'customer_test_001',
        'provider_payment_method_id' => 'method_test_001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $charge = [
        'id' => 'charge_test_001',
        'reference' => 'SUCCESS-TEST-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'customer_id' => 'customer_test_001',
        'payment_method_details' => [
            'id' => 'method_test_001',
        ],
        'status' => 'succeeded',
    ];

    $flutterwave = $this->mock(FlutterwaveApiService::class);

    $flutterwave->shouldReceive('verifyCharge')
        ->once()
        ->with(\Mockery::on(function ($argument) use ($payment) {
            return $argument->id === $payment->id;
        }))
        ->andReturn($charge);

    $service = app(PaymentService::class);

    $result = $service->verifyAndCompletePayment(
        $payment,
        $flutterwave
    );

    $this->assertEquals('paid', $result->status);

    $this->assertNotNull($result->paid_at);

    $listing->refresh();

    $this->assertTrue($listing->isFeatured());

    $this->assertEquals(
        Carbon::parse('2026-12-20 10:00:00'),
        $listing->featured_until
    );

    Carbon::setTestNow();
}

public function test_duplicate_successful_verification_does_not_extend_feature_twice()
{
    Carbon::setTestNow(Carbon::parse('2026-12-13 10:00:00'));

    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
        'featured_until' => null,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'SUCCESS-TEST-002',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_test_002',
        'provider_customer_id' => 'customer_test_002',
        'provider_payment_method_id' => 'method_test_002',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $charge = [
        'id' => 'charge_test_002',
        'reference' => 'SUCCESS-TEST-002',
        'amount' => 10000,
        'currency' => 'UGX',
        'customer_id' => 'customer_test_002',
        'payment_method_details' => [
            'id' => 'method_test_002',
        ],
        'status' => 'succeeded',
    ];

    $flutterwave = $this->mock(FlutterwaveApiService::class);

    $flutterwave->shouldReceive('verifyCharge')
        ->once()
        ->andReturn($charge);

    $service = app(PaymentService::class);

    // First verification completes the payment.
    $service->verifyAndCompletePayment($payment, $flutterwave);

    $firstExpiry = $listing->fresh()->featured_until;

    // Second verification must not call Flutterwave or extend the date.
    $result = $service->verifyAndCompletePayment(
        $payment->fresh(),
        $flutterwave
    );

    $this->assertEquals('paid', $result->status);

    $this->assertEquals(
        $firstExpiry,
        $listing->fresh()->featured_until
    );

    Carbon::setTestNow();
}

public function test_pending_flutterwave_payment_does_not_feature_listing()
{
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
        'featured_until' => null,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'PENDING-TEST-001',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_pending_001',
        'provider_customer_id' => 'customer_pending_001',
        'provider_payment_method_id' => 'method_pending_001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $charge = [
        'id' => 'charge_pending_001',
        'reference' => 'PENDING-TEST-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'customer_id' => 'customer_pending_001',
        'payment_method_details' => [
            'id' => 'method_pending_001',
        ],
        'status' => 'pending',
    ];

    $flutterwave = $this->mock(FlutterwaveApiService::class);

    $flutterwave->shouldReceive('verifyCharge')
        ->once()
        ->andReturn($charge);

    $service = app(PaymentService::class);

    $result = $service->verifyAndCompletePayment(
        $payment,
        $flutterwave
    );

    $this->assertEquals('pending', $result->status);

    $this->assertNull($result->paid_at);

    $this->assertNull($listing->fresh()->featured_until);

    $this->assertFalse($listing->fresh()->isFeatured());
}

public function test_failed_flutterwave_payment_does_not_feature_listing()
{
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
        'featured_until' => null,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'FAILED-TEST-001',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_failed_001',
        'provider_customer_id' => 'customer_failed_001',
        'provider_payment_method_id' => 'method_failed_001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $charge = [
        'id' => 'charge_failed_001',
        'reference' => 'FAILED-TEST-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'customer_id' => 'customer_failed_001',
        'payment_method_details' => [
            'id' => 'method_failed_001',
        ],
        'status' => 'failed',
    ];

    $flutterwave = $this->mock(FlutterwaveApiService::class);

    $flutterwave->shouldReceive('verifyCharge')
        ->once()
        ->andReturn($charge);

    $service = app(PaymentService::class);

    $result = $service->verifyAndCompletePayment(
        $payment,
        $flutterwave
    );

    $this->assertEquals('failed', $result->status);
    $this->assertNull($result->paid_at);
    $this->assertNull($listing->fresh()->featured_until);
    $this->assertFalse($listing->fresh()->isFeatured());
}

public function test_already_paid_payment_cannot_be_downgraded()
{
    Carbon::setTestNow(Carbon::parse('2026-12-13 10:00:00'));

    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
        'featured_until' => Carbon::parse('2026-12-20 10:00:00'),
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'PAID-PROTECTION-001',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_paid_001',
        'provider_customer_id' => 'customer_paid_001',
        'provider_payment_method_id' => 'method_paid_001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'paid',
        'paid_at' => now(),
    ]);

    $flutterwave = $this->mock(FlutterwaveApiService::class);

    // An already-paid payment must not need another provider request.
    $flutterwave->shouldNotReceive('verifyCharge');

    $service = app(PaymentService::class);

    $result = $service->verifyAndCompletePayment(
        $payment,
        $flutterwave
    );

    $this->assertEquals('paid', $result->status);

    $this->assertEquals(
        Carbon::parse('2026-12-20 10:00:00'),
        $listing->fresh()->featured_until
    );

    Carbon::setTestNow();
}

public function test_employer_can_view_own_successful_payment()
{
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'SUCCESS-PAGE-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'paid',
        'paid_at' => now(),
    ]);

    $response = $this->actingAs($user)->get(
        route('payments.success', ['listingId' => $listing->id])
    );

    $response->assertStatus(200);
    $response->assertSee('SUCCESS-PAGE-001');
    $response->assertSee($listing->title);
}

public function test_employer_can_view_own_failed_payment()
{
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'FAILED-PAGE-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'failed',
    ]);

    $response = $this->actingAs($user)->get(
        route('payments.failed', ['listingId' => $listing->id])
    );

    $response->assertStatus(200);
    $response->assertSee('FAILED-PAGE-001');
    $response->assertSee($listing->title);
    $response->assertSee('Failed');
}

public function test_employer_cannot_view_another_users_successful_payment()
{
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $owner->id,
    ]);

    Payment::create([
        'user_id' => $owner->id,
        'listing_id' => $listing->id,
        'reference' => 'PRIVATE-SUCCESS-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'paid',
        'paid_at' => now(),
    ]);

    $response = $this->actingAs($otherUser)->get(
        route('payments.success', ['listingId' => $listing->id])
    );

    $response->assertStatus(404);
}

public function test_employer_cannot_view_another_users_failed_payment()
{
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $owner->id,
    ]);

    Payment::create([
        'user_id' => $owner->id,
        'listing_id' => $listing->id,
        'reference' => 'PRIVATE-FAILED-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'failed',
    ]);

    $response = $this->actingAs($otherUser)->get(
        route('payments.failed', ['listingId' => $listing->id])
    );

    $response->assertStatus(404);
}

public function test_employer_only_sees_their_own_payment_history()
{
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownerListing = listing::factory()->create([
        'user_id' => $owner->id,
    ]);

    $otherListing = listing::factory()->create([
        'user_id' => $otherUser->id,
    ]);

    Payment::create([
        'user_id' => $owner->id,
        'listing_id' => $ownerListing->id,
        'reference' => 'OWNER-PAYMENT-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'paid',
    ]);

    Payment::create([
        'user_id' => $otherUser->id,
        'listing_id' => $otherListing->id,
        'reference' => 'OTHER-PAYMENT-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'paid',
    ]);

    $response = $this->actingAs($owner)->get(
        route('payments.history')
    );

    $response->assertStatus(200);
    $response->assertSee('OWNER-PAYMENT-001');
    $response->assertDontSee('OTHER-PAYMENT-001');
}

public function test_employer_cannot_view_another_users_pending_payment()
{
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $owner->id,
    ]);

    $payment = Payment::create([
        'user_id' => $owner->id,
        'listing_id' => $listing->id,
        'reference' => 'PRIVATE-PENDING-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($otherUser)->get(
        route('payments.pending', ['payment' => $payment->id])
    );

    $response->assertStatus(404);
}

public function test_employer_cannot_verify_another_users_payment()
{
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $owner->id,
    ]);

    $payment = Payment::create([
        'user_id' => $owner->id,
        'listing_id' => $listing->id,
        'reference' => 'PRIVATE-VERIFY-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($otherUser)->post(
        route('payments.verify', ['payment' => $payment->id])
    );

    $response->assertStatus(404);
}

public function test_successful_payment_verification_redirects_to_success_page()
{
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'VERIFY-REDIRECT-001',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_redirect_001',
        'provider_customer_id' => 'customer_redirect_001',
        'provider_payment_method_id' => 'method_redirect_001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $payments = Mockery::mock(PaymentService::class);

    $payments->shouldReceive('verifyAndCompletePayment')
        ->once()
        ->andReturnUsing(function ($payment) {
            $payment->status = 'paid';
            return $payment;
        });

    $this->app->instance(PaymentService::class, $payments);

    $response = $this->actingAs($user)->post(
        route('payments.verify', ['payment' => $payment->id])
    );

    $response->assertRedirect(
        route('payments.success', $listing->id)
    );
}


public function test_failed_payment_verification_redirects_to_failed_page()
{
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'VERIFY-REDIRECT-002',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_redirect_002',
        'provider_customer_id' => 'customer_redirect_002',
        'provider_payment_method_id' => 'method_redirect_002',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $payments = Mockery::mock(PaymentService::class);

    $payments->shouldReceive('verifyAndCompletePayment')
        ->once()
        ->andReturnUsing(function ($payment) {
            $payment->status = 'failed';
            return $payment;
        });

    $this->app->instance(PaymentService::class, $payments);

    $response = $this->actingAs($user)->post(
        route('payments.verify', ['payment' => $payment->id])
    );

    $response->assertRedirect(
        route('payments.failed', $listing->id)
    );
}

public function test_pending_payment_verification_redirects_to_pending_page()
{
    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'VERIFY-REDIRECT-003',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_redirect_003',
        'provider_customer_id' => 'customer_redirect_003',
        'provider_payment_method_id' => 'method_redirect_003',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $payments = Mockery::mock(PaymentService::class);

    $payments->shouldReceive('verifyAndCompletePayment')
        ->once()
        ->andReturnUsing(function ($payment) {
            $payment->status = 'pending';
            return $payment;
        });

    $this->app->instance(PaymentService::class, $payments);

    $response = $this->actingAs($user)->post(
        route('payments.verify', ['payment' => $payment->id])
    );

    $response->assertRedirect(
        route('payments.pending', $payment->id)
    );
}

public function test_employer_can_view_own_pending_payment_page()
{
    $owner = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $owner->id,
    ]);

    $payment = Payment::create([
        'user_id' => $owner->id,
        'listing_id' => $listing->id,
        'reference' => 'MY-PENDING-PAYMENT-001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($owner)->get(
        route('payments.pending', ['payment' => $payment->id])
    );

    $response->assertStatus(200);
    $response->assertSee('MY-PENDING-PAYMENT-001');
    $response->assertSee('Payment Pending');
    $response->assertSee('Check Payment Status');
}

public function test_webhook_rejects_invalid_signature()
{
    config([
        'flutterwave.webhook_secret_hash' => 'test_webhook_secret',
    ]);

    $payload = json_encode([
        'type' => 'charge.completed',
        'data' => [
            'id' => 'charge_test_001',
            'reference' => 'TEST-REFERENCE-001',
            'status' => 'succeeded',
        ],
    ]);

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => 'invalid_signature',
        ],
        $payload
    );

    $response->assertStatus(401);
    $response->assertJson([
        'message' => 'Invalid webhook signature.',
    ]);
}

public function test_webhook_accepts_valid_signature_for_unknown_payment()
{
    $secret = 'test_webhook_secret';

    config([
        'flutterwave.webhook_secret_hash' => $secret,
    ]);

    $payload = json_encode([
        'type' => 'charge.completed',
        'data' => [
            'id' => 'charge_unknown_001',
            'reference' => 'UNKNOWN-REFERENCE-001',
            'status' => 'succeeded',
        ],
    ]);

    $signature = base64_encode(
        hash_hmac('sha256', $payload, $secret, true)
    );

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ],
        $payload
    );

    $response->assertStatus(200);
    $response->assertJson([
        'message' => 'No matching payment found.',
    ]);
}

public function test_webhook_triggers_verification_for_matching_payment()
{
    $secret = 'test_webhook_secret';

    config([
        'flutterwave.webhook_secret_hash' => $secret,
    ]);

    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'WEBHOOK-REFERENCE-001',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_webhook_001',
        'provider_customer_id' => 'customer_webhook_001',
        'provider_payment_method_id' => 'method_webhook_001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $flutterwave = Mockery::mock(FlutterwaveApiService::class);

    $paymentService = Mockery::mock(PaymentService::class);

    $paymentService->shouldReceive('verifyAndCompletePayment')
        ->once()
        ->with(
            Mockery::on(function ($argument) use ($payment) {
                return $argument->id === $payment->id;
            }),
            $flutterwave
        )
        ->andReturn($payment);

    $this->app->instance(
        FlutterwaveApiService::class,
        $flutterwave
    );

    $this->app->instance(
        PaymentService::class,
        $paymentService
    );

    $payload = json_encode([
        'type' => 'charge.completed',
        'data' => [
            'id' => 'charge_webhook_001',
            'reference' => 'WEBHOOK-REFERENCE-001',
            'status' => 'succeeded',
        ],
    ]);

    $signature = base64_encode(
        hash_hmac('sha256', $payload, $secret, true)
    );

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ],
        $payload
    );

    $response->assertStatus(200);

    $response->assertJson([
        'message' => 'Webhook processed.',
    ]);
}

public function test_webhook_ignores_mismatched_payment_reference()
{
    $secret = 'test_webhook_secret';

    config([
        'flutterwave.webhook_secret_hash' => $secret,
    ]);

    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'CORRECT-REFERENCE-001',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_webhook_002',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $flutterwave = Mockery::mock(FlutterwaveApiService::class);
    $paymentService = Mockery::mock(PaymentService::class);

    $paymentService->shouldNotReceive('verifyAndCompletePayment');

    $this->app->instance(FlutterwaveApiService::class, $flutterwave);
    $this->app->instance(PaymentService::class, $paymentService);

    $payload = json_encode([
        'type' => 'charge.completed',
        'data' => [
            'id' => 'charge_webhook_002',
            'reference' => 'WRONG-REFERENCE-001',
            'status' => 'succeeded',
        ],
    ]);

    $signature = base64_encode(
        hash_hmac('sha256', $payload, $secret, true)
    );

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ],
        $payload
    );

    $response->assertStatus(200);
    $response->assertJson([
        'message' => 'No matching payment found.',
    ]);

    $this->assertDatabaseHas('payments', [
        'reference' => 'CORRECT-REFERENCE-001',
        'status' => 'pending',
    ]);
}

public function test_webhook_ignores_unrelated_event_types()
{
    $secret = 'test_webhook_secret';

    config([
        'flutterwave.webhook_secret_hash' => $secret,
    ]);

    $paymentService = Mockery::mock(PaymentService::class);
    $paymentService->shouldNotReceive('verifyAndCompletePayment');

    $this->app->instance(PaymentService::class, $paymentService);

    $payload = json_encode([
        'type' => 'customer.created',
        'data' => [
            'id' => 'customer_test_001',
        ],
    ]);

    $signature = base64_encode(
        hash_hmac('sha256', $payload, $secret, true)
    );

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ],
        $payload
    );

    $response->assertStatus(200);
    $response->assertJson([
        'message' => 'Event ignored.',
    ]);
}

public function test_webhook_rejects_malformed_json()
{
    $secret = 'test_webhook_secret';

    config([
        'flutterwave.webhook_secret_hash' => $secret,
    ]);

    $payload = 'not-valid-json';

    $signature = base64_encode(
        hash_hmac('sha256', $payload, $secret, true)
    );

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ],
        $payload
    );

    $response->assertStatus(400);
    $response->assertJson([
        'message' => 'Invalid webhook payload.',
    ]);
}

public function test_webhook_rejects_missing_charge_identifiers()
{
    $secret = 'test_webhook_secret';

    config([
        'flutterwave.webhook_secret_hash' => $secret,
    ]);

    $payload = json_encode([
        'type' => 'charge.completed',
        'data' => [
            'status' => 'succeeded',
        ],
    ]);

    $signature = base64_encode(
        hash_hmac('sha256', $payload, $secret, true)
    );

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ],
        $payload
    );

    $response->assertStatus(400);
    $response->assertJson([
        'message' => 'Missing charge ID or reference.',
    ]);
}

public function test_webhook_returns_500_when_verification_fails()
{
    $secret = 'test_webhook_secret';

    config([
        'flutterwave.webhook_secret_hash' => $secret,
    ]);

    $user = User::factory()->create();

    $listing = listing::factory()->create([
        'user_id' => $user->id,
    ]);

    $payment = Payment::create([
        'user_id' => $user->id,
        'listing_id' => $listing->id,
        'reference' => 'WEBHOOK-ERROR-001',
        'provider' => 'flutterwave',
        'provider_reference' => 'charge_webhook_error_001',
        'amount' => 10000,
        'currency' => 'UGX',
        'status' => 'pending',
    ]);

    $flutterwave = Mockery::mock(FlutterwaveApiService::class);

    $paymentService = Mockery::mock(PaymentService::class);

    $paymentService->shouldReceive('verifyAndCompletePayment')
        ->once()
        ->with(
            Mockery::on(function ($actualPayment) use ($payment) {
                return $actualPayment->id === $payment->id;
            }),
            $flutterwave
        )
        ->andThrow(new \RuntimeException('Simulated verification failure.'));

    $this->app->instance(FlutterwaveApiService::class, $flutterwave);
    $this->app->instance(PaymentService::class, $paymentService);

    $payload = json_encode([
        'type' => 'charge.completed',
        'data' => [
            'id' => 'charge_webhook_error_001',
            'reference' => 'WEBHOOK-ERROR-001',
            'status' => 'succeeded',
        ],
    ]);

    $signature = base64_encode(
        hash_hmac('sha256', $payload, $secret, true)
    );

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ],
        $payload
    );

    $response->assertStatus(500);
    $response->assertJson([
        'message' => 'Payment verification failed.',
    ]);
}



public function test_duplicate_valid_webhook_does_not_extend_featured_period_twice()
{
    Carbon::setTestNow(Carbon::parse('2026-12-13 10:00:00'));

    try {
        $secret = 'test_webhook_secret';

        config([
            'flutterwave.webhook_secret_hash' => $secret,
        ]);

        $user = User::factory()->create();

        $listing = listing::factory()->create([
            'user_id' => $user->id,
            'featured_until' => null,
        ]);

        $payment = Payment::create([
            'user_id' => $user->id,
            'listing_id' => $listing->id,
            'reference' => 'WEBHOOK-DUPLICATE-001',
            'provider' => 'flutterwave',
            'provider_reference' => 'charge_webhook_duplicate_001',
            'provider_customer_id' => 'customer_webhook_duplicate_001',
            'provider_payment_method_id' => 'method_webhook_duplicate_001',
            'amount' => 10000,
            'currency' => 'UGX',
            'status' => 'pending',
        ]);

        $flutterwave = Mockery::mock(FlutterwaveApiService::class);

        // The provider should only be queried once.
        $flutterwave->shouldReceive('verifyCharge')
            ->once()
            ->with(Mockery::on(function ($argument) use ($payment) {
                return $argument->id === $payment->id;
            }))
            ->andReturn([
                'id' => 'charge_webhook_duplicate_001',
                'reference' => 'WEBHOOK-DUPLICATE-001',
                'amount' => 10000,
                'currency' => 'UGX',
                'customer_id' => 'customer_webhook_duplicate_001',
                'payment_method_details' => [
                    'id' => 'method_webhook_duplicate_001',
                ],
                'status' => 'succeeded',
            ]);

        $this->app->instance(
            FlutterwaveApiService::class,
            $flutterwave
        );

        $payload = json_encode([
            'type' => 'charge.completed',
            'data' => [
                'id' => 'charge_webhook_duplicate_001',
                'reference' => 'WEBHOOK-DUPLICATE-001',
                'status' => 'succeeded',
            ],
        ]);

        $signature = base64_encode(
            hash_hmac('sha256', $payload, $secret, true)
        );

        $server = [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => $signature,
        ];

        // First delivery completes the payment.
        $firstResponse = $this->call(
            'POST',
            '/api/flutterwave/webhook',
            [],
            [],
            [],
            $server,
            $payload
        );

        $firstResponse->assertStatus(200);

        $payment->refresh();
        $listing->refresh();

        $this->assertEquals('paid', $payment->status);

        $firstExpiry = $listing->featured_until;

        $this->assertEquals(
            Carbon::parse('2026-12-20 10:00:00'),
            $firstExpiry
        );

        // Simulate Flutterwave delivering the exact same webhook again.
        $secondResponse = $this->call(
            'POST',
            '/api/flutterwave/webhook',
            [],
            [],
            [],
            $server,
            $payload
        );

        $secondResponse->assertStatus(200);

        $payment->refresh();
        $listing->refresh();

        // The payment remains paid and the promotion expiry is unchanged.
        $this->assertEquals('paid', $payment->status);
        $this->assertEquals($firstExpiry, $listing->featured_until);
    } finally {
        Carbon::setTestNow();
    }
}


public function test_invalid_flutterwave_webhook_signature_is_rejected()
{
    config([
        'flutterwave.webhook_secret_hash' => 'test-secret',
    ]);

    $payload = json_encode([
        'type' => 'charge.completed',
        'data' => [
            'id' => 'charge-123',
            'reference' => 'reference-123',
        ],
    ]);

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
            'HTTP_FLUTTERWAVE_SIGNATURE' => 'incorrect-signature',
        ],
        $payload
    );

    $response->assertUnauthorized();
}


public function test_flutterwave_webhook_without_signature_is_rejected()
{
    config([
        'flutterwave.webhook_secret_hash' => 'test-secret',
    ]);

    $payload = json_encode([
        'type' => 'charge.completed',
        'data' => [],
    ]);

    $response = $this->call(
        'POST',
        '/api/flutterwave/webhook',
        [],
        [],
        [],
        [
            'HTTP_CONTENT_TYPE' => 'application/json',
        ],
        $payload
    );

    $response->assertUnauthorized();
}
}