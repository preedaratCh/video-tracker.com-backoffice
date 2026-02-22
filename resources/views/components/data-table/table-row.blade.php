@props([
    'item' => null
])

<tr class="hover:bg-gray-50 transition-colors duration-200 w-full">
    {{ $slot }}
</tr> 