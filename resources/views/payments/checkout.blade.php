
<x-layout>
    <main class="max-w-2xl mx-auto px-5 py-12">

        <section class="bg-white rounded-xl shadow-lg p-6 sm:p-10">

            <h1 class="text-3xl font-bold text-gray-900 mb-3">
                Feature Your Listing
            </h1>

            <p class="text-gray-600 mb-6">
                Promote your listing for seven days and make it
                more visible to job seekers.
            </p>

            {{-- Listing and payment details --}}
            <div class="rounded-lg bg-gray-50 border border-gray-200 p-5 mb-8">
                <p class="text-sm text-gray-500 mb-1">Listing</p>

                <h2 class="font-bold text-gray-900 mb-4">
                    {{ $listing->title }}
                </h2>

                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Promotion duration</span>
                    <span class="font-semibold text-gray-900">7 days</span>
                </div>

                <div class="flex justify-between items-center mt-3">
                    <span class="text-gray-600">Amount to pay</span>
                    <span class="text-xl font-bold text-blue-900">
                        UGX {{ number_format(config('featured.price')) }}
                    </span>
                </div>
            </div>

            {{-- Checkout form --}}
            <form method="POST"
                  action="{{ route('payments.initiate', ['listingId' => $listing->id]) }}">

                @csrf

                <div class="mb-6">

                    <label class="block text-gray-800 font-semibold mb-3">
                        Choose your mobile money network
                    </label>

                    <div class="space-y-3">

                        <label class="flex items-center gap-3 border border-gray-300 rounded-lg p-4 cursor-pointer hover:bg-gray-50">
                            <input
                                type="radio"
                                name="payment_method"
                                value="mtn"
                                class="h-4 w-4"
                                {{ old('payment_method') === 'mtn' ? 'checked' : '' }}
                                required
                            >

                            <span class="font-semibold text-gray-900">
                                MTN Mobile Money
                            </span>
                        </label>

                        <label class="flex items-center gap-3 border border-gray-300 rounded-lg p-4 cursor-pointer hover:bg-gray-50">
                            <input
                                type="radio"
                                name="payment_method"
                                value="airtel"
                                class="h-4 w-4"
                                {{ old('payment_method') === 'airtel' ? 'checked' : '' }}
                                required
                            >

                            <span class="font-semibold text-gray-900">
                                Airtel Money
                            </span>
                        </label>

                    </div>

                    @error('payment_method')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-8">

                    <label for="mobile_number"
                           class="block text-gray-800 font-semibold mb-2">
                        Mobile money number
                    </label>

                    <input
                        type="tel"
                        id="mobile_number"
                        name="mobile_number"
                        value="{{ old('mobile_number') }}"
                        placeholder="e.g. 0771234567"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >

                    @error('mobile_number')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                    <p class="text-sm text-gray-500 mt-2">
                        Enter the number associated with your selected
                        mobile money network.
                    </p>

                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-900 px-6 py-3 font-semibold text-white transition hover:bg-blue-800">
                    Continue to Payment
                </button>

            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('listings.index') }}"
                   class="text-gray-600 hover:text-blue-900 font-medium">
                    Cancel and return to listings
                </a>
            </div>

        </section>

    </main>
</x-layout>
