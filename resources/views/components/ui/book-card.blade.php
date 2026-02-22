@props([
    'book',
    'titleLineClamp' => 2,
    'defaultImage' => null,
    'showDownloadButton' => true,
    'url' => null,
    'downloadUrl' => null,
])

@php
    $defaultImg = $defaultImage ?: asset('images/no-image.png');
@endphp

<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    {{-- Book Cover Image with A4 ratio (1:1.414) --}}
    <div
        style="background-image: url('{{ $book->image_url ? $book->image_url : $defaultImg }}'); background-size: cover; background-position: center; width: 100%; padding-bottom: 141.43%;">
    </div>

    <div class="p-4 flex flex-col justify-between gap-3 flex-1">
        {{-- Publication Year --}}
        @if ($book->year)
            <div class="text-gray-500 text-xs">
                <i class="fa-solid fa-calendar-days"></i>
                {{ $book->getLocalizedYear() }}
            </div>
        @endif

        <div class="flex flex-row justify-between">
            {{-- download button --}}
            @php
                $isButtonGroup = $book->can_download && $book->pdf_url;
            @endphp
            @if ($book->can_download && $book->pdf_url)
                <a href="{{ $downloadUrl ? $downloadUrl : '#' }}" target="_blank"
                    class="bg-purple text-white"
                    style="
                padding: 0.3rem;
                border-radius: 0.5rem;
                @if ($isButtonGroup) border-top-right-radius: 0;
                    border-bottom-right-radius: 0; @endif
                width: 100%;
                color: white;
                text-align: center;
                font-size: 0.8rem;
                display: flex;
                align-items: center;
                justify-content: center;
            ">

                    {{ __('ui.books_download') }}
                </a>
            @endif
            @if ($book->pdf_url)
                {{-- view button --}}
                <a href="{{ $url && $book->pdf_url ? $url : '#' }}"
                    class="border-purple text-purple"
                    style="
                padding: 0.3rem;
                border-radius: 0.5rem;
                @if ($isButtonGroup) border-top-left-radius: 0;
                    border-bottom-left-radius: 0; @endif
                width: 100%;
                text-align: center;
                font-size: 0.8rem;
                display: flex;
                align-items: center;
                justify-content: center;
            ">
                    {{ __('ui.books_view') }}
                </a>
            @endif
        </div>

        {{-- Book Title --}}
        <div
            style="
                display: -webkit-box;
                -webkit-line-clamp: {{ $titleLineClamp }};
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: ellipsis;
                font-weight: bold;
                font-size: 1.25rem; 
                line-height: 1.2;
            ">
            <a href="{{ $url ? $url : '#' }}" class="hover:text-green-600 transition-colors duration-200">
                {{ $book->getLocalizedTitle() }}
            </a>
        </div>

        {{-- Author --}}
        @if ($book->getLocalizedAuthor())
            <div class="text-gray-600 text-sm">
                <small>{{ $book->getLocalizedAuthor() }}</small>
            </div>
        @endif

        {{-- Publisher --}}
        @if ($book->getLocalizedPublisher())
            <div class="text-gray-600 text-sm">
                <small><span class="font-medium">{{ __('ui.publisher') }}:</span>
                    {{ $book->getLocalizedPublisher() }}</small>
            </div>
        @endif
    </div>
</div>
