@props([
    'title' => null,
    'description' => null,
    'class' => 'p-6',
])

<div class="space-y-6 {{ $class }}">
    @if($title || $description)
        <div class="border-b border-gray-200 pb-4">
            @if($title)
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
            @endif
            @if($description)
                <p class="mt-1 text-sm text-gray-600">{{ $description }}</p>
            @endif
        </div>
    @endif
    
    <div class="space-y-4">
        {{ $slot }}
    </div>
</div> 