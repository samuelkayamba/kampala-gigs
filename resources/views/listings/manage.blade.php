
<x-layout>

    <div class="max-w-6xl mx-auto px-4 py-8">

        <x-card>

            {{-- Page heading --}}
            <header class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8">
                {{-- Back button --}}
        <a href="/"
            class="inline-block text-[#123B32] font-semibold mb-6 hover:text-[#E8B45A]">
            <i class="fa-solid fa-arrow-left"></i>
            Back to opportunities
        </a>
                <div>
                    <h1 class="text-3xl font-extrabold text-[#123B32]">
                        Manage Your Gigs
                    </h1>

                    <p class="text-gray-500 mt-2">
                        View, edit and manage your posted opportunities.
                    </p>
                </div>

                <a href="/List/create"
                    class="bg-[#123B32] text-white font-semibold px-5 py-3 rounded-lg hover:bg-[#1D594B] transition">
                    <i class="fa-solid fa-plus"></i>
                    Post New Opportunity
                </a>

            </header>

            @unless ($listings->isEmpty())

                {{-- MOBILE VIEW: Listing cards --}}
                <div class="space-y-4 md:hidden">

                    @foreach ($listings as $listing)

                        <div class="border border-gray-200 rounded-xl p-4 shadow-sm">

                            <h3 class="font-bold text-lg text-[#123B32] break-words">
                                <a href="/List/{{ $listing->id }}">
                                    {{ $listing->title }}
                                </a>
                            </h3>

                            <p class="text-gray-600 mt-1">
                                {{ $listing->company }}
                            </p>

                            <div class="flex flex-wrap items-center gap-2 mt-3 text-sm">

                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full">
                                    {{ $listing->district ?? 'Not specified' }}
                                </span>

                                @if ($listing->job_type)
                                    <span class="bg-[#E8B45A] text-[#123B32] px-3 py-1 rounded-full font-semibold whitespace-nowrap">
                                        {{ $listing->job_type }}
                                    </span>
                                @endif

                                </div>

                            {{-- Status --}}
                            <div class="mt-4">
                                @if ($listing->status === 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        Pending
                                    </span>
                                @elseif ($listing->status === 'approved')
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        Approved
                                    </span>

                                   <a href="{{ route('payments.checkout', ['listingId' => $listing->id]) }}"
                                         class="inline-flex items-center justify-center bg-[#E8B45A] text-[#123B32] mt-2 px-3 py-2 rounded-full font-semibold text-sm whitespace-nowrap hover:bg-[#d9a644] transition">
                                         <i class="fa-solid fa-star mr-1"></i>
                                             Feature This Gig — UGX 10,000
                                    </a>

                                @elseif ($listing->status === 'rejected')
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        Rejected
                                    </span>
                                @endif
                            </div>
                              {{--view applications of this listing--}}
                              <div class="mt-2 pt-2">
                            <a href="{{ route('employer.applications.index', $listing) }}" class="bg-[#123B32] text-white px-3 py-1 rounded-full text-sm font-semibold">
                                     View Applications
                            </a>
                              </div>
                            {{-- Actions --}}
                            <div class="flex items-center gap-5 mt-2 pt-2 border-t border-gray-100">

                                <a href="/List/{{ $listing->id }}/edit"
                                    class="text-[#123B32] font-semibold hover:text-[#E8B45A]">
                                    <i class="fa-solid fa-pencil"></i>
                                    Edit
                                </a>

                                <form method="POST"
                                    action="/List/{{ $listing->id }}"
                                    onsubmit="return confirm('Are you sure you want to delete this opportunity?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="text-red-600 font-semibold hover:text-red-800">
                                        <i class="fa-solid fa-trash"></i>
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- DESKTOP VIEW: Existing table --}}
                <div class="hidden md:block overflow-x-auto">

                    <table class="w-full text-left border-collapse">

                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="p-4 rounded-l-lg">Opportunity</th>
                                <th class="p-4">Company</th>
                                <th class="p-4">District</th>
                                <th class="p-4">Job Type</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-center rounded-r-lg">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($listings as $listing)

                                <tr class="border-b border-gray-200 hover:bg-gray-50">

                                    <td class="p-4 font-semibold text-[#123B32]">
                                        <a href="/List/{{ $listing->id }}"
                                            class="hover:text-[#E8B45A]">
                                            {{ $listing->title }}
                                        </a>
                                    </td>

                                    <td class="p-4 text-gray-600">
                                        {{ $listing->company }}
                                    </td>

                                    <td class="p-4 text-gray-600">
                                        {{ $listing->district ?? 'Not specified' }}
                                    </td>

                                    <td class="p-4">
                                        @if ($listing->job_type)
                                            <span class="bg-[#E8B45A] text-[#123B32] px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">
                                                {{ $listing->job_type }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-sm">
                                                Not specified
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-4 whitespace-nowrap">
                                        @if ($listing->status === 'pending')
                                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                                Pending
                                            </span>
                                        @elseif ($listing->status === 'approved')
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                                Approved
                                            </span>

                                    <a href="{{ route('payments.checkout', ['listingId' => $listing->id]) }}"
                                         class="inline-flex items-center justify-center bg-[#E8B45A] text-[#123B32] mt-2 px-3 py-2 rounded-full font-semibold text-sm whitespace-nowrap hover:bg-[#d9a644] transition">
                                             <i class="fa-solid fa-star mr-1"></i>
                                                    Feature This Gig — UGX 10,000
                                    </a>

                                        @elseif ($listing->status === 'rejected')
                                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                                                Rejected
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-4">
                                        <div class="flex justify-center items-center gap-4 whitespace-nowrap">

                                            <a href="/List/{{ $listing->id }}/edit"
                                                class="text-[#123B32] hover:text-[#E8B45A] font-semibold">
                                                <i class="fa-solid fa-pencil"></i>
                                                Edit
                                            </a>

                                            <form method="POST"
                                                action="/List/{{ $listing->id }}"
                                                onsubmit="return confirm('Are you sure you want to delete this opportunity?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-800 font-semibold">
                                                    <i class="fa-solid fa-trash"></i>
                                                    Delete
                                                </button>

                                            </form>
                                            {{--view applications of this listing--}}
                                            <a href="{{ route('employer.applications.index', $listing) }}" class="bg-[#123B32] text-white px-3 py-1 rounded-full text-sm font-semibold">
                                                View Applications <i class="fa-solid fa-arrow-right"></i>
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $listings->links() }}
                </div>

            @else

                {{-- Empty state --}}
                <div class="text-center py-12">

                    <i class="fa-solid fa-briefcase text-5xl text-gray-300 mb-4"></i>

                    <h2 class="text-xl font-bold text-gray-700">
                        No opportunities yet
                    </h2>

                    <p class="text-gray-500 mt-2">
                        You haven't posted any gigs. Start by creating your first opportunity.
                    </p>

                    <a href="/List/create"
                        class="inline-block mt-5 bg-[#123B32] text-white px-6 py-3 rounded-lg hover:bg-[#1D594B] transition">
                        Post Your First Opportunity
                    </a>

                </div>

            @endunless

        </x-card>

    </div>

</x-layout>
