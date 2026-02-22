@props([
    'image_url' => '', 
    'name' => '', 
    'url' => '',
    'target' => '_blank',
    'class' => ''
])

@php
    $defaultImage = asset('images/no-image.png');
    $imageUrl = $image_url ?: $defaultImage;
    $hasLink = !empty($url);
@endphp

<div class="swiper-slide">
    <div class="partner-card bg-white rounded-lg overflow-hidden duration-300 shadow-lg border border-gray-200 my-4 mx-2 {{ $class }}">
        @if($hasLink)
            <a href="{{ $url }}" target="{{ $target }}" title="{{ $name }}">
                <div class="aspect-square overflow-hidden bg-gradient-to-r from-green-400 to-blue-500"
                    style="background-image: url('{{ $imageUrl }}'); background-size: cover; background-position: center; aspect-ratio: 1/1;">
                </div>
            </a>
        @else
            <div class="aspect-square overflow-hidden bg-gradient-to-r from-green-400 to-blue-500"
                style="background-image: url('{{ $imageUrl }}'); background-size: cover; background-position: center; aspect-ratio: 1/1;">
            </div>
        @endif
        
        @if($name)
            <div class="p-4 text-center">
                <h3 class="text-sm font-medium text-gray-800 truncate">{{ $name }}</h3>
            </div>
        @endif
    </div>
</div> 