
<x-layout>
    <div class="max-w-7xl mx-auto px-4 py-10">

        <!-- Page heading -->
        <div class="mb-8">
            {{-- Back button --}}
        <a href="/"
            class="inline-block text-[#123B32] font-semibold mb-6 hover:text-[#E8B45A]">
            <i class="fa-solid fa-arrow-left"></i>
            Back to opportunities
        </a>
            <h1 class="text-3xl font-bold text-[#123B32]">
                Listing Moderation
            </h1>

            <p class="text-gray-600 mt-2">
                Review and manage opportunities submitted by employers.
            </p>
        </div>

        <!-- Statistics cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

            <!-- Pending -->
            <div class="bg-white shadow rounded-lg p-6 border-l-4 border-yellow-500">
                <p class="text-gray-500 text-sm">Pending Listings</p>

                <h2 class="text-3xl font-bold text-yellow-600 mt-2">
                    {{ $pendingCount }}
                </h2>
            </div>

            <!-- Approved -->
            <div class="bg-white shadow rounded-lg p-6 border-l-4 border-green-500">
                <p class="text-gray-500 text-sm">Approved Listings</p>

                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $approvedCount }}
                </h2>
            </div>

            <!-- Rejected -->
            <div class="bg-white shadow rounded-lg p-6 border-l-4 border-red-500">
                <p class="text-gray-500 text-sm">Rejected Listings</p>

                <h2 class="text-3xl font-bold text-red-600 mt-2">
                    {{ $rejectedCount }}
                </h2>
            </div>

        </div>

        <!-- Pending listings -->
        <div class="bg-white shadow rounded-lg overflow-hidden">

            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-[#123B32]">
                    Pending Submissions
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Review these opportunities before publishing them.
                </p>
            </div>

            <div class="divide-y">

                @forelse ($listings as $listing)

                    <div class="p-6">

                        <div class="flex flex-col md:flex-row
                                    md:items-center md:justify-between gap-5">

                            <!-- Listing information -->
                            <div class="flex-1">

                                <h3 class="text-lg font-bold text-gray-800">
                                    {{ $listing->title }}
                                </h3>

                                <p class="text-gray-600 mt-1">
                                    {{ $listing->company }}
                                </p>

                                <div class="flex flex-wrap gap-3 mt-3 text-sm text-gray-500">

                                    <span>
                                        {{ $listing->district }}
                                    </span>

                                    <span>
                                        {{ $listing->job_type }}
                                    </span>

                                    <span>
                                        {{ $listing->created_at->format('d M Y') }}
                                    </span>

                                </div>

                            </div>

                            <!-- Actions -->
                            <div class="flex flex-wrap items-center gap-3">

                                <a
                                    href="{{ url('/List/' . $listing->id) }}"
                                    class="text-blue-600 hover:underline font-semibold"
                                >
                                    View Details
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.listings.approve', $listing->id) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="bg-green-600 hover:bg-green-700
                                               text-white px-4 py-2 rounded-lg"
                                    >
                                        Approve
                                    </button>
                                </form>

                                <form
                                    method="POST"
                                    action="{{ route('admin.listings.reject', $listing->id) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="bg-red-600 hover:bg-red-700
                                               text-white px-4 py-2 rounded-lg"
                                    >
                                        Reject
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="p-10 text-center">

                        <h3 class="text-lg font-semibold text-gray-700">
                            No pending listings
                        </h3>

                        <p class="text-gray-500 mt-2">
                            All submitted opportunities have been reviewed.
                        </p>

                    </div>

                @endforelse

            </div>

            <!-- Pagination -->
            <div class="p-6">
                {{ $listings->links() }}
            </div>

        </div>

    </div>
</x-layout>
