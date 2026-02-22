@props([
    'icon' => 'fas fa-search',
    'title' => null,
    'description' => null,
    'showBackButton' => false,
    'backUrl' => null,
    'backLabel' => 'ดูทั้งหมด'
])

<div class="text-center py-16">
    <div class="mb-6">
        <i class="{{ $icon }} text-6xl text-gray-300"></i>
    </div>
    <h3 class="text-2xl font-semibold text-gray-600 mb-4">
        {{ $title ?? __('ui.no_data_found') }}
    </h3>
    @if($description)
        <p class="text-gray-500">{{ $description }}</p>
    @endif
    @if($showBackButton && $backUrl)
        <div class="mt-6">
            <a href="{{ $backUrl }}" 
               class="inline-block px-6 py-3 text-white font-medium rounded-lg hover:bg-purple transition duration-200 bg-purple">
                {{ $backLabel }}
            </a>
        </div>
    @endif
</div> 