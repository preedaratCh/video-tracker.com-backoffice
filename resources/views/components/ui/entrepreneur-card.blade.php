@props([
    'entrepreneur',
    'titleLineClamp' => 2,
    'descriptionLineClamp' => 2,
    'defaultImage' => null,
    'showContactInfo' => true,
    'url' => null
])

@php
    $defaultImg = $defaultImage ?: asset('images/no-image.png');
@endphp

<div class="flex flex-row bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden p-4 gap-6"
    style="height: 20rem">
    
    {{-- Cover Image --}}
    <div style="width: 45%" class="relative">
        <div class="rounded-lg overflow-hidden relative"
            style="width: 100%; height: 100%; background-image: url('{{ $entrepreneur->image_cover_url ? $entrepreneur->image_cover_url : $defaultImg }}'); background-size: cover; background-position: center;">
            {{-- Type Tag --}}
            @if($entrepreneur->type)
                <div class="absolute top-3 left-3 py-2 px-3 rounded-full text-white text-xs font-medium shadow-md bg-purple">
                    <i class="fa-solid fa-tag mr-1"></i>
                    {{ $entrepreneur->type == 'farmer' ? __('ui.farmer') : __('ui.entrepreneur') }}
                </div>
            @endif
        </div>
    </div>

    {{-- Content --}}
    <div class="flex flex-col justify-between flex-1" style="width: 55%">
        <div class="flex flex-col gap-3">
            {{-- Created Date --}}
            <div class="text-gray-400 text-xs font-medium">
                <i class="fa-solid fa-calendar-days mr-1 text-purple"></i>
                {{ $entrepreneur->getLocalizedCreatedAt() }}
            </div>

            {{-- Company Name --}}
            <h5 class="font-bold text-xl text-gray-900 leading-tight"
                style="
                    display: -webkit-box;
                    -webkit-line-clamp: {{ $titleLineClamp }};
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                    text-overflow: ellipsis;
                ">
                <a href="{{ $url ? $url : '#' }}" class="hover:text-green-600 transition-colors duration-200">
                    {{ $entrepreneur->getLocalizedCompanyName() }}
                </a>
            </h5>

            {{-- Owner Name --}}
            @if($entrepreneur->getLocalizedOwnerName())
                <p class="font-medium text-sm text-gray-600">
                    <span class="text-gray-700 font-semibold">
                        <i class="fa-solid fa-user mr-1 text-purple"></i>{{ __('ui.entrepreneur') }}:
                    </span>
                    {{ $entrepreneur->getLocalizedOwnerName() }}
                </p>
            @endif

            {{-- Description --}}
            @if($entrepreneur->getLocalizedDescription())
                <p class="font-light text-sm text-gray-600 leading-relaxed"
                    style="
                        display: -webkit-box;
                        -webkit-line-clamp: {{ $descriptionLineClamp }};
                        -webkit-box-orient: vertical;
                        overflow: hidden;
                        text-overflow: ellipsis;
                    ">
                    {{ strip_tags($entrepreneur->getLocalizedDescription()) }}
                </p>
            @endif

            {{-- Contact Information --}}
            @if($showContactInfo)
                <div class="space-y-2">
                    {{-- Address --}}
                    @if($entrepreneur->getLocalizedAddress())
                        <p class="font-light text-sm text-gray-600"
                            style="
                                display: -webkit-box;
                                -webkit-line-clamp: 1;
                                -webkit-box-orient: vertical;
                                overflow: hidden;
                                text-overflow: ellipsis;
                            ">
                            <span class="text-gray-700 font-semibold">
                                <i class="fa-solid fa-location-dot mr-1 text-purple"></i>{{ __('ui.contact_address') }}:
                            </span>
                            {{ $entrepreneur->getLocalizedAddress() }}
                        </p>
                    @endif

                    {{-- Contact Info Row --}}
                    <div class="flex flex-wrap gap-4 text-sm">
                        {{-- Phone --}}
                        @if($entrepreneur->phone)
                            <div class="flex items-center gap-1">
                                <i class="fa-solid fa-phone text-purple"></i>
                                <a href="tel:{{ $entrepreneur->phone }}" class="text-gray-600 hover:text-green-600 transition-colors font-medium">
                                    {{ $entrepreneur->phone }}
                                </a>
                            </div>
                        @endif

                        {{-- Website --}}
                        @if($entrepreneur->website_url)
                            <div class="flex items-center gap-1">
                                <i class="fa-solid fa-globe text-purple"></i>
                                <a href="{{ $entrepreneur->website_url }}" target="_blank" class="text-gray-600 hover:text-green-600 transition-colors font-medium">
                                    {{ __('ui.website') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- View Details Button --}}
        <a href="{{ $url ? $url : '#' }}"
            class="w-full inline-flex items-center justify-between gap-2 rounded-lg px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-green-300 transition-all duration-200 shadow-sm hover:shadow-md mt-4 bg-purple">
            <span>{{ __('ui.view_details') }}</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>
</div> 