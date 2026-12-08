<x-layout>
    <x-card class=" p-10 max-w-lg mx-auto mt-24">
        <header class="text-center">
                        <h2 class="text-2xl font-bold uppercase mb-1">
                            Apply To a Job
                        </h2>
                    </header>
<a href="/"
            class="inline-block text-[#123B32] font-semibold mb-6 hover:text-[#E8B45A]">
            <i class="fa-solid fa-arrow-left"></i>
            Back to opportunities
        </a>
        <h3 class="inline-block  font-semibold mb-2 ">
            Job Name : <span class="text-[#E8B45A]">{{ $Listing->title }}</span></h3>
        <p class="inline-block font-semibold mb-2 ">
            Company Name : <span class="text-[#E8B45A]"> {{$Listing->company }}</span></p>
<form method="POST" action="{{ route('applications.store', $Listing->id) }}">
    @csrf
    <div class="mb-6">
    <label for="cover_letter" class="block mb-2 font-bold">
        Cover Letter
    </label>
    <textarea
        name="cover_letter"
        id="cover_letter"
        rows="7"
        class="border border-gray-300 rounded p-2 w-full"
        required
    >{{ old('cover_letter') }}</textarea>

    @error('cover_letter')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
<div class="mb-6">
                            <button
                                class="bg-[#123B32] text-white rounded-lg py-2 px-4 hover:bg-[#1D594B]"
                            >
                                Submit
                            </button>

                            <a href="/" class="text-black ml-4"> Back </a>
                        </div>
</form>
    </x-card>
</x-layout>