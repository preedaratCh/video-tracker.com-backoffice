@props([
    'item',
    'height' => '25rem',
    'titleLineClamp' => 2,
    'descriptionLineClamp' => 2,
    'defaultImage' => null,
    'hasBottomAction' => false,
    'bottomActionLabel' => 'อ่านเพิ่มเติม',
    'bottomActionLink' => '#',
    'prefixCategory' => '',
    'routeName' => null,
    'url' => null,
    'showDate' => null,
])

@php
    $defaultImg = $defaultImage ?: asset('images/images/no-image.png');
    if ($hasBottomAction) {
        $intHeight = str_replace('rem', '', $height);
        $marginTop = '1rem';
        $intHeight = $intHeight + 2;
        $height = $intHeight . 'rem';
    }
@endphp

{{-- @dd($showDate) --}}
<div class="bg-white rounded-lg shadow-lg overflow-hidden h-auto sm:h-[{{ $height }}]"
    style="--card-height: {{ $height }};">
    <div
        style="background-image: url('{{ $item->image_cover_url ? $item->image_cover_url : $defaultImg }}'); background-size: cover; background-position: center; width: 100%; padding-bottom: 66.67%;">
        {{-- category tag --}}
        @php
            $categoryRelation = $prefixCategory . '_category';
        @endphp
        @if (method_exists($item, $categoryRelation) && $item->{$categoryRelation})
            <div class="py-1 px-4 rounded-full text-white text-xs bg-purple" style="position: absolute; margin: 1rem;">
                <a href="{{ $routeName ? route($routeName, ['category' => $item->{$categoryRelation}->id]) : '#' }}">
                    <i class="fa-solid fa-tag"></i>
                    {{ $item->{$categoryRelation}->getLocalizedTitle() }}
                </a>
            </div>
        @endif
        {{-- date --}}
        @if($showDate)
        <div class="py-1 px-4 rounded-full text-white text-xs bg-purple" style="position: absolute;margin-left: 1rem;margin-top: 3rem;">
            <i class="fa-solid fa-calendar-days"></i>
            {{ $showDate }}
        </div>
        @endif
    </div>
    <div class="p-4 flex flex-col justify-between gap-3">
        {{-- date --}}
        <div class="text-gray-500 text-xs">
            <i class="fa-solid fa-calendar-days"></i>
            {{ $item->getLocalizedCreatedAt() }}
        </div>
        {{-- title --}}
        <div
            style="
                display: -webkit-box;
                -webkit-line-clamp: {{ $titleLineClamp }};
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: ellipsis;
                font-weight: bold;
                font-size: 1.5rem; 
                line-height: 1.2;
            ">
            <a href="{{ $url ? $url : '#' }}" class="">
                {{ $item->getLocalizedTitle() }}
            </a>
        </div>
        {{-- description --}}
        <div
            style="
                display: -webkit-box;
                -webkit-line-clamp: {{ $descriptionLineClamp }};
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: ellipsis;
                font-size: 0.8rem; 
                line-height: 1.2;
            ">
            {{ strip_tags($item->getLocalizedDescription()) }}
        </div>
        {{-- bottom action --}}
        @if ($hasBottomAction && $bottomActionLabel != '' && $bottomActionLink != '#')
            <div class="" style="margin-top: {{ $marginTop }}">
                <div style="padding: 0.5rem; border-radius: 0.5rem;" class="bg-purple">
                    <a href="{{ $bottomActionLink }}" target="_blank"
                        class="text-white hover:text-white/80 transition duration-200 ease-in-out font-medium flex items-center justify-between">
                        {{ $bottomActionLabel }}
                        <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
