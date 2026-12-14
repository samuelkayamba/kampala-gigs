<x-layout>

    <main class="max-w-6xl mx-auto px-5 py-12">

        <div class="mb-8">

              {{-- Back button --}}
            <a href="/"
                class="inline-flex items-center gap-2 text-[#123B32] font-semibold mb-6 hover:text-[#E8B45A] transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <h1 class="text-3xl font-bold text-gray-900">
                Payment History
            </h1>

            <p class="mt-2 text-gray-600">
                Review your previous payments for featured listings.
            </p>
        </div>

        <section class="rounded-xl bg-white shadow-lg overflow-hidden">

            <div class="border-b border-gray-200 px-6 py-5">
                <h2 class="text-lg font-bold text-gray-900">
                    Your Transactions
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    A record of your payment attempts and their statuses.
                </p>
            </div>

            @if($payments->count())

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Reference</th>
                                <th class="px-6 py-4 font-semibold">Listing</th>
                                <th class="px-6 py-4 font-semibold">Amount</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Date</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @foreach($payments as $payment)

                                <tr class="transition hover:bg-gray-50">

                                    <td class="px-6 py-5 text-sm font-medium text-gray-900">
                                        <span class="break-all">
                                            {{ $payment->reference }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5 text-sm text-gray-700">
                                        {{ $payment->listing->title ?? 'Listing unavailable' }}
                                    </td>

                                    <td class="px-6 py-5 text-sm font-semibold text-gray-900 whitespace-nowrap">
                                        UGX {{ number_format($payment->amount) }}
                                    </td>

                                    <td class="px-6 py-5 text-sm">

                                        @if($payment->status === 'paid')

                                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                Paid
                                            </span>

                                        @elseif($payment->status === 'pending')

                                            <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                                Pending
                                            </span>

                                        @else

                                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                {{ ucfirst($payment->status) }}
                                            </span>

                                        @endif

                                    </td>

                                    <td class="px-6 py-5 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $payment->created_at->format('d M Y') }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="border-t border-gray-200 px-6 py-5">
                    {{ $payments->links() }}
                </div>

            @else

                <div class="px-6 py-16 text-center">

                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-8 w-8 text-gray-400" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        No Payment History Yet
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Your payment transactions will appear here
                        when you initiate a featured listing payment.
                    </p>

                </div>

            @endif

        </section>

        <div class="mt-8">
            <a href="/"
               class="inline-flex items-center rounded-lg bg-blue-900 px-6 py-3 font-semibold text-white transition hover:bg-blue-800">
                Browse Listings
            </a>
        </div>

    </main>
</x-layout>