<x-layout>
    <main class="max-w-2xl mx-auto px-5 py-12">

        {{-- Payment verification feedback --}}
        @if(session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="mb-5 rounded-lg bg-yellow-100 p-4 text-yellow-800">
                {{ session('warning') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <section class="bg-white rounded-xl shadow-lg p-6 sm:p-10">

            {{-- Payment Status --}}
            @if($payment->status === 'paid')
                <span class="inline-flex items-center rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-800 mb-6">
                    Payment Paid
                </span>
            @elseif($payment->status === 'failed')
                <span class="inline-flex items-center rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-800 mb-6">
                    Payment Failed
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-800 mb-6">
                    Payment Pending
                </span>
            @endif

            <h1 class="text-3xl font-bold text-gray-900 mb-3">
                Feature Your Listing
            </h1>

            <p class="text-gray-600 leading-relaxed mb-8">
                Your mobile money payment has been initiated.
                Please complete the payment authorisation on your phone.
                Your listing will only become featured after Flutterwave
                confirms that your payment was successful.
            </p>

            {{-- Payment Details --}}
            <div class="border-t border-b border-gray-200 py-6 space-y-5">

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Payment reference</span>

                    <span class="font-semibold text-gray-900 break-all">
                        {{ $payment->reference }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Listing</span>

                    <span class="font-semibold text-gray-900">
                        {{ $payment->listing->title ?? 'Listing unavailable' }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Amount</span>

                    <span class="text-2xl font-bold text-blue-900">
                        UGX {{ number_format($payment->amount) }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Payment method</span>

                    <span class="font-semibold text-gray-900">
                        @if($payment->payment_method === 'mtn')
                            MTN Mobile Money
                        @elseif($payment->payment_method === 'airtel')
                            Airtel Money
                        @else
                            Not specified
                        @endif
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Mobile number</span>

                    <span class="font-semibold text-gray-900">
                        @if($payment->mobile_number)
                            {{ substr($payment->mobile_number, 0, 4) . '****' . substr($payment->mobile_number, -3) }}
                        @else
                            Not provided
                        @endif
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Featured duration</span>

                    <span class="font-semibold text-gray-900">
                        {{ config('featured.duration_days') }} days
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Payment status</span>

                    <span class="font-semibold
                        {{ $payment->status === 'paid' ? 'text-green-700' : ($payment->status === 'failed' ? 'text-red-700' : 'text-yellow-700') }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>

            </div>

            {{-- Status-specific Information --}}
            @if($payment->status === 'pending')
                <div class="mt-7 rounded-lg border-l-4 border-blue-600 bg-blue-50 p-5">

                    <h3 class="font-bold text-blue-900 mb-2">
                        What happens next?
                    </h3>

                    @if($payment->payment_instruction)
                        <p class="text-sm text-blue-800 leading-relaxed">
                            {{
                                preg_replace_callback(
                                    '/\+?256\d{9}\b/',
                                    function ($matches) {
                                        return 'your mobile number ending in ' . substr($matches[0], -4);
                                    },
                                    $payment->payment_instruction
                                )
                            }}
                        </p>
                    @else
                        <p class="text-sm text-blue-800 leading-relaxed">
                            Complete any required authorisation on your mobile money account.
                            You can check your payment status below. Your listing will only
                            become featured after successful payment verification.
                        </p>
                    @endif

                    <p class="text-sm text-blue-800 leading-relaxed mt-3">
                        After completing authorisation, use the button below to check
                        your payment status.
                    </p>

                </div>
            @elseif($payment->status === 'failed')
                <div class="mt-7 rounded-lg border-l-4 border-red-600 bg-red-50 p-5">

                    <h3 class="font-bold text-red-900 mb-2">
                        Payment unsuccessful
                    </h3>

                    <p class="text-sm text-red-800 leading-relaxed">
                        Flutterwave did not confirm this payment. Your listing has not
                        been featured. You can return to your listing and try again.
                    </p>

                </div>
            @elseif($payment->status === 'paid')
                <div class="mt-7 rounded-lg border-l-4 border-green-600 bg-green-50 p-5">

                    <h3 class="font-bold text-green-900 mb-2">
                        Your listing is featured!
                    </h3>

                    <p class="text-sm text-green-800 leading-relaxed">
                        Your payment has been verified successfully. Your listing
                        is now featured.
                    </p>

                </div>
            @endif

            {{-- Navigation --}}
            <div class="mt-8 flex flex-col sm:flex-row justify-center items-center gap-3">

                @if($payment->status === 'pending')
                    <form action="{{ route('payments.verify', $payment->id) }}"
                          method="POST"
                          class="w-full sm:w-auto">
                        @csrf

                        <button type="submit"
                                class="rounded-lg bg-blue-900 px-6 py-3 font-semibold text-white transition hover:bg-blue-800 w-full">
                            Check Payment Status
                        </button>
                    </form>
                @endif

                <a href="{{ route('payments.history') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-50 text-center">
                    Payment History
                </a>

                <a href="{{ route('listings.index') }}"
                   class="rounded-lg bg-blue-900 px-6 py-3 font-semibold text-white transition hover:bg-blue-800 text-center">
                    Browse Listings
                </a>

            </div>

        </section>

    </main>
</x-layout>