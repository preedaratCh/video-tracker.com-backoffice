@props([
    'title',
    'description' => null,
    'action' => null,
    'actionText' => null,
    'actionUrl' => null,
    'actionIcon' => 'fas fa-plus',
    'actionPermission' => null
])

<div class="flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
        @if($description)
            <p class="text-gray-600 mt-1">{{ $description }}</p>
        @endif
    </div>
    
    @if($action)
        {{ $action }}
    @elseif($actionText && $actionUrl)
        @if($actionPermission)
            @can($actionPermission)
            <a href="{{ $actionUrl }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                <i class="{{ $actionIcon }} mr-2"></i>
                {{ $actionText }}
            </a>
            @endcan
        @else
            <a href="{{ $actionUrl }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                <i class="{{ $actionIcon }} mr-2"></i>
                {{ $actionText }}
            </a>
        @endif
    @endif
</div> 