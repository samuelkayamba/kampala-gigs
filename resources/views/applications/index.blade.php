<x-layout>
<x-card class=" p-10 max-w-lg mx-auto mt-8">
    <div class="max-w-5xl mx-auto px-4 py-2">
      {{-- Back button --}}
        <a href="/"
            class="inline-block text-[#123B32] font-semibold mb-6 hover:text-[#E8B45A]">
            <i class="fa-solid fa-arrow-left"></i>
            Back to opportunities
        </a>
        <header class="text-center">
                        <h2 class="text-2xl font-bold uppercase mb-2">
                            Track Your applications
                        </h2>
                    </header>
                     @unless ($applications->isEmpty())
                     {{-- MOBILE VIEW: Listing cards --}}
                <div class="space-y-4 md:hidden">

                    @foreach ($applications as $application)

                        <div class="border border-gray-200 rounded-xl p-4 shadow-sm">

                            <h3 class="font-bold text-m text-[#123B32] break-words">
                                <a href="/List/{{ $application->listing->id }}">
                                  Job Title :  <span class="text-gray-600 mt-1">{{ $application->listing->title }} </span>
                                </a>
                            </h3>

                            <h3 class="font-bold text-m text-[#123B32] break-words">
                                  Company Name :  <span class="text-gray-600 mt-1">{{ $application->listing->company }} </span>
                            </h3>

                            <h3 class="font-bold text-m text-[#123B32] break-words">
                               Applied On : <span class="text-gray-600 mt-1">{{ $application->created_at->format('M d Y')}}</span></h3>
                            {{-- Status --}}
                            <div class="mt-4">
                                @if ($application->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        Pending
                                </span>
                                 @elseif ($application->status === 'shortlisted')
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        Shortlisted
                                    </span>
                                @elseif ($application->status === 'accepted')
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        Accepted
                                    </span>
                                @elseif ($application->status === 'rejected')
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        Rejected
                                    </span>
                                @endif
                            </div>

                        </div>

                    @endforeach

                </div>
                 {{-- DESKTOP VIEW: Existing table --}}
                <div class="hidden md:block overflow-x-auto">

                    <table class="w-full text-left border-collapse">

                        <thead>
                            <tr class="bg-gray-100 text-gray-700">
                                <th class="p-4 rounded-l-lg">Job</th>
                                <th class="p-4">Company</th>
                                <th class="p-4">Applied</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($applications as $application)

                                <tr class="border-b border-gray-200 hover:bg-gray-50">

                                    <td class="p-4 font-semibold text-[#123B32]">
                                        <a href="/List/{{ $application->listing->id }}"
                                            class="hover:text-[#E8B45A]">
                                            {{ $application->listing->title }}
                                        </a>
                                    </td>

                                    <td class="p-4 text-gray-600">
                                        {{ $application->listing->company }}
                                    </td>

                                   <td class="p-4 text-gray-600">
                                        {{ $application->created_at->format('d M Y') }}
                                    </td>

                                    <td class="p-4 whitespace-nowrap">
                                        @if ($application->status === 'pending')
                                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                                Pending
                                            </span>
                                        @elseif ($application->status === 'shortlisted')
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                                Shortlisted
                                            </span>
                                         @elseif ($application->status === 'accepted')
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                                Accepted
                                            </span>
                                        @elseif ($application->status === 'rejected')
                                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                                                Rejected
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>
                {{-- Pagination --}}
                <div class="mt-6" >
                    {{ $applications->links() }}
                </div>
                 @else

                {{-- Empty state --}}
                <div class="text-center py-12">

                    <i class="fa-solid fa-briefcase text-5xl text-gray-300 mb-4"></i>

                    <h2 class="text-xl font-bold text-gray-700">
                        You've Not Applied Anywhere Yet!
                    </h2>

                    <a href="/"
                        class="inline-block mt-5 bg-[#123B32] text-white px-6 py-3 rounded-lg hover:bg-[#1D594B] transition">
                        Make Your First Application...
                    </a>

                </div>

                    @endunless
</x-card>
</x-layout>