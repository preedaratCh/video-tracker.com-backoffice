@props([
    'title' => null,
    'description' => null,
    'breadcrumbs' => [
        [
            'label' => 'Dashboard',
            'route' => route('dashboard'),
        ],
    ],
])

<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            @if ($title)
                <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
            @endif
            @if ($description)
                <p class="text-gray-600 mt-1">{{ $description }}</p>
            @endif
        </div>
        
        @if(count($breadcrumbs) > 1)
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    @foreach ($breadcrumbs as $index => $breadcrumb)
                        <li class="flex items-center">
                            @if($index > 0)
                                <svg class="w-4 h-4 text-gray-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            @endif
                            @if($index === count($breadcrumbs) - 1)
                                <span class="text-gray-900 font-medium">{{ $breadcrumb['label'] }}</span>
                            @else
                                <a href="{{ $breadcrumb['route'] }}" 
                                   class="text-gray-500 hover:text-gray-700 transition-colors duration-200">
                                    {{ $breadcrumb['label'] }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
</div>