
@props(['file'])

<x-card>
    <div class="flex flex-col md:flex-row gap-5">

        {{-- Company logo --}}
        @php
    $colors = [
        ['bg' => '#E8EEF8', 'text' => '#315A91'],
        ['bg' => '#E8F3EC', 'text' => '#26734D'],
        ['bg' => '#F5EAF0', 'text' => '#98456B'],
        ['bg' => '#FFF3E0', 'text' => '#A65E00'],
        ['bg' => '#EDE7F6', 'text' => '#673AB7'],
    ];

    $colorIndex = crc32(strtolower(trim($file->company))) % count($colors);
    $companyColor = $colors[$colorIndex];
@endphp
        <div class="flex-shrink-0">
            @if($file->logo)
            <img
                class="w-full h-40 md:w-40 md:h-40 object-contain rounded-lg bg-gray-50 p-2"
                src="{{ asset('storage/' . $file->logo) }}"
                alt="{{ $file->company }}"
            />
            @else
    <div
        class="w-full h-40 md:w-40 md:h-40 rounded-lg font-bold text-4xl flex items-center justify-center shrink-0"
        style="background-color: {{ $companyColor['bg'] }}; color: {{ $companyColor['text'] }};"
    >
        {{ strtoupper(substr(trim($file->company), 0, 2)) }}
    </div>
@endif
        </div>

        {{-- Listing information --}}
        <div class="flex-1 text-center flex flex-col items-center">

            {{-- Job title --}}
            <h3 class="text-xl md:text-2xl font-bold text-[#123B32] hover:text-[#E8B45A]">
                <a href="/List/{{ $file->id }}">
                    {{ $file->title }}
                </a>
            </h3>

            {{-- isFeatured --}}
            @if($file->isFeatured())
                <span class="inline-flex rounded bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800">
                Featured
                </span>
            @endif

            {{-- Company --}}
            <div class="text-lg font-semibold text-gray-700 mt-1 mb-3">
                {{ $file->company }}
            </div>

            {{-- Job category tags --}}
            <x-listing-cards :tagsCsv="$file->tags"/>

            {{-- Job details --}}
            <div class="mt-4 flex flex-wrap justify-center gap-2">

                @if($file->job_type)
                    <span class="bg-[#E8B45A] text-[#123B32] px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $file->job_type }}
                    </span>
                @endif

                @if($file->district)
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                        {{ $file->district }}
                    </span>
                @endif

                @if(!is_null($file->salary_ugx))
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                        UGX {{ number_format($file->salary_ugx) }}
                    </span>
                @endif

            </div>

            {{-- Location --}}
            <div class="text-gray-600 mt-4 text-center">
                <i class="fa-solid fa-location-dot text-[#123B32]"></i>
                {{ $file->location }}
            </div>

            {{-- View listing --}}
            <div class="mt-5">
                <a href="/List/{{ $file->id }}"
                    class="inline-block bg-[#123B32] text-white px-5 py-2 rounded-lg font-semibold hover:bg-[#1D594B] transition">
                    View Opportunity
                    <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>

        </div>
    </div>
</x-card>
