<x-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <!-- Back Link -->
        <a href="/"
           class="inline-flex items-center gap-2 text-[#123B32] font-semibold mb-4 sm:mb-6 hover:text-[#E8B45A] transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back</span>
        </a>

        <!-- Page Heading -->
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 mb-6">
            Applications for {{ $listing->title }}
        </h1>

        <!-- Success Alert -->
        @if(session('successMessage'))
            <div class="bg-green-100 border border-green-200 text-green-800 px-4 py-3 mb-6 rounded-lg text-sm sm:text-base">
                {{ session('successMessage') }}
            </div>
        @endif

        <!-- Applications List -->
        <div class="space-y-4">
            @forelse($applications as $application)
                <x-card class="p-4 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <!-- Applicant Details -->
                        <div class="space-y-1">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900">
                                {{ $application->user->name }}
                            </h2>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-600">
                                <p>
                                    <span class="font-medium text-gray-700">Applied:</span>
                                    {{ $application->created_at->format('d M Y') }}
                                </p>
                                <span class="hidden sm:inline text-gray-300">•</span>
                                <p>
                                    <span class="font-medium text-gray-700">Status:</span>
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="pt-2 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                            <a href="{{ route('employer.applications.show', $application) }}"
                               class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-2.5 bg-[#123B32] hover:bg-[#1a5246] active:scale-[0.99] text-white text-sm font-medium rounded-lg shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#123B32]">
                                View Application
                            </a>
                        </div>
                    </div>
                </x-card>
            @empty
                <div class="text-center py-12 bg-gray-50 rounded-lg border border-dashed border-gray-200 px-4">
                    <p class="text-gray-500 text-sm sm:text-base">
                        No applications have been submitted for this listing.
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $applications->links() }}
        </div>
    </div>
</x-layout>
