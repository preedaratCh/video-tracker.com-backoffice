{{-- 
<a {{ $attributes }}
    class="{{ $active ? 'text-white md:text-black font-semibold pb-1 border-b-2 border-yellow-500' : 'text-gray-800 md:text-black text-md hover:text-gray-400 duration-300' }}"
    aria-current="{{ $active ? 'page' : false }}">{{ $slot }}</a> --}}

@props(['active' => false, 'sub_menu' => []])

@php
$classes = $active
    ? 'text-menu-size text-white md:text-black font-semibold pb-1 border-b-2 border-yellow-500'
    : 'text-menu-size text-gray-800 md:text-black text-md hover:text-gray-400 duration-300';
@endphp

@if(count($sub_menu) > 0)
    <div x-data="{ open: false }" class="relative z-[9998]">
        <a {{ $attributes->merge(['class' => $classes]) }}
           @click="open = !open"
           aria-current="{{ $active ? 'page' : 'false' }}">
            {{ $slot }}
            <i class="fa-solid fa-chevron-down ml-1 text-xs"></i>
        </a>
        
        <div x-show="open" 
             @click.away="open = false"
             class="absolute left-0 mt-2 w-48 md:w-48 w-full bg-white rounded-md shadow-lg py-1 z-[9999] border border-gray-200"
             style="z-index: 9999 !important;">
            @foreach($sub_menu as $item)
                <a href="{{ $item['url'] }}" 
                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 ">
                    {{ $item['name'] }}
                </a>
            @endforeach
        </div>
    </div>
@else
    <a {{ $attributes->merge(['class' => $classes]) }}
       aria-current="{{ $active ? 'page' : 'false' }}">
        {{ $slot }}
    </a>
@endif