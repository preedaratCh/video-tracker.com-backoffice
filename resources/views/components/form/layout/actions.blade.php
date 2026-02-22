@props([
    'backRoute' => null,
    'backText' => 'Cancel',
    'submitText' => null,
    'isEdit' => false,
    'showReset' => true,
    'class' => '',
])

@php
    // Auto-generate submit text if not provided
    if ($submitText === null) {
        $submitText = $isEdit ? 'Save Changes' : 'Submit';
    }
@endphp

<div class="flex items-center justify-between space-x-4 p-6 border-t border-gray-200 {{ $class }}">
    <div class="flex items-center space-x-4">
        @if($backRoute)
            <a href="{{ $backRoute }}"
                class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 font-medium rounded-lg transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                {{ $backText }}
            </a>
        @endif
        
        @if($showReset)
            <button type="reset"
                class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 font-medium rounded-lg transition-colors duration-200">
                <i class="fas fa-undo mr-2"></i>
                Reset Form  
            </button>
        @endif
    </div>
    
    <button type="submit"
        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
        <i class="fas fa-save mr-2"></i>
        {{ $submitText }}
    </button>
</div> 