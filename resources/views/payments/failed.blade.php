<x-layout>

    <main class="max-w-2xl mx-auto px-5 py-12">

        <section class="bg-white rounded-xl shadow-lg p-6 sm:p-10 text-center">

            <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-red-100">
                <svg class="h-10 w-10 text-red-600" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2.5"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>

              {{-- Back button --}}
            <a href="/"
                class="inline-flex items-center gap-2 text-[#123B32] font-semibold mb-6 hover:text-[#E8B45A] transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <span class="inline-flex rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-800 mb-5">
                Payment Unsuccessful
            </span>

            <h1 class="text-3xl font-bold text-gray-900 mb-3">
                We Couldn't Complete Your Payment
            </h1>

            <p class="text-gray-600 leading-relaxed mb-8">
                Your payment was not successfully completed.
                You can review the transaction details below.
            </p>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-5 text-left space-y-5">

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Payment reference</span>
                    <span class="font-semibold text-gray-900 break-all">
                        {{ $payment->reference }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Listing</span>
                    <span class="font-semibold text-gray-900">
                        {{ $payment->listing->title }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Amount</span>
                    <span class="text-xl font-bold text-gray-900">
                        UGX {{ number_format($payment->amount) }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between gap-2">
                    <span class="text-gray-500">Payment status</span>
                    <span class="font-semibold text-red-700">
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>

            </div>

            <div class="mt-7 rounded-lg border-l-4 border-red-500 bg-red-50 p-5 text-left">
                <h3 class="font-bold text-red-900 mb-2">
                    What can you do?
                </h3>

                <p class="text-sm leading-relaxed text-red-800">
                    Check your mobile money balance and transaction
                    notifications. If money was deducted, contact
                    support before attempting another payment.
                </p>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">

                <a href="{{ route('listings.index') }}"
                   class="rounded-lg bg-blue-900 px-6 py-3 font-semibold text-white transition hover:bg-blue-800">
                    Browse Listings
                </a>

                <a href="{{ route('payments.history') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-50">
                    Payment History
                </a>

            </div>

        </section>

    </main>

</x-layout>