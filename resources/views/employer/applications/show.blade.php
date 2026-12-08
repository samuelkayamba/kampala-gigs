<x-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <x-card class="p-5 sm:p-8">
             {{-- Back button --}}
            <a href="/"
                class="inline-flex items-center gap-2 text-[#123B32] font-semibold mb-6 hover:text-[#E8B45A] transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <div class="border-b border-gray-100 pb-5 mb-5 space-y-1.5">
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mb-3">
                    Applicant: {{ $application->user->name }}
                </h1>

                <p class="text-sm sm:text-base text-gray-700">
                    Job: {{ $application->listing->title }}
                </p>

                <p class="text-xs sm:text-sm text-gray-500">
                    Submitted:
                    {{ $application->created_at->format('d M Y') }}
                </p>
            </div>

            <h2 class="text-base sm:text-lg font-bold text-gray-900 mt-4 mb-2">
                Cover Letter
            </h2>

            <div class="mb-6 bg-gray-100 border border-gray-100 rounded-lg p-4 sm:p-5 text-sm sm:text-base text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $application->cover_letter }}
            </div>

            <p class="mb-6 text-sm sm:text-base font-medium text-gray-800 bg-gray-100 inline-block px-3 py-1 rounded-full">
                Current status: {{ ucfirst($application->status) }}
            </p>

            <form method="POST"
                  action="{{ route('employer.applications.updateStatus', $application) }}"
                  class="pt-5 border-t border-gray-100">

                @csrf
                @method('PATCH')

                <label for="status" class="block text-sm sm:text-base font-bold text-gray-900 mb-2">
                    Update Application Status
                </label>

                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <select name="status" id="status" required
                            class="w-full sm:w-64 rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm sm:text-base text-gray-900 shadow-sm focus:border-[#123B32] focus:outline-none focus:ring-1 focus:ring-[#123B32]">
                        <option value="pending"
                            {{ $application->status === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="shortlisted"
                            {{ $application->status === 'shortlisted' ? 'selected' : '' }}>
                            Shortlisted
                        </option>

                        <option value="accepted"
                            {{ $application->status === 'accepted' ? 'selected' : '' }}>
                            Accepted
                        </option>

                        <option value="rejected"
                            {{ $application->status === 'rejected' ? 'selected' : '' }}>
                            Rejected
                        </option>
                    </select>

                    <button type="submit"
                            class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-2.5 bg-[#123B32] hover:bg-[#1a5246] active:scale-[0.99] text-white text-sm font-medium rounded-lg shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#123B32]">
                        Save Status
                    </button>
                </div>

                @error('status')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </form>
        </x-card>
    </div>
</x-layout>
