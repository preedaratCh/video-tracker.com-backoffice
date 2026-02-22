@props([
    'name',
    'label' => null,
    'value' => null,
    'checked' => false,
    'disabled' => false,
    'class' => '',
    'color' => 'blue', // blue, purple, green, red
    'success' => false,
    'loading' => false,
    'helpText' => null,
    'onChange' => null,
])

@php
    $hasError = $errors->has($name);
    $hasSuccess = $success && !$hasError;
    $inputId = $name . '_' . uniqid();
@endphp

<div class="animate-fade-in">
    <div class="flex items-center">
        <div class="relative">
            <input 
                type="checkbox" 
                name="{{ $name }}" 
                id="{{ $inputId }}"
                value="{{ $value }}"
                @if($checked || old($name)) checked @endif
                @if($disabled) disabled @endif
                @if($onChange) onchange="{{ $onChange }}" @endif
                class="h-5 w-5 rounded border-2 transition-all duration-300 ease-in-out shadow-sm
                       @if($hasError)
                           text-red-600 focus:ring-2 focus:ring-red-500 border-red-400
                       @elseif($hasSuccess)
                           text-green-600 focus:ring-2 focus:ring-green-500 border-green-400
                       @else
                           text-{{ $color }}-600 focus:ring-2 focus:ring-{{ $color }}-500 border-gray-300
                       @endif
                       @if($disabled) opacity-50 cursor-not-allowed @endif
                       @if($loading) cursor-wait @endif
                       {{ $class }}"
                {{ $attributes }}
            >
            
            @if($loading)
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="spinner w-3 h-3"></div>
                </div>
            @endif
        </div>
        
        @if($label)
            <label for="{{ $inputId }}" class="ml-3 text-sm font-medium transition-colors duration-200
                   @if($hasError) text-red-700
                   @elseif($hasSuccess) text-green-700
                   @else text-gray-700 @endif">
                {{ $label }}
            </label>
        @endif
    </div>

    @if($helpText && !$hasError)
        <p class="mt-1 ml-8 text-sm text-gray-500 animate-fade-in">{{ $helpText }}</p>
    @endif

    @error($name)
        <div class="mt-1 ml-8 animate-slide-in">
            <p class="text-sm text-red-600 flex items-center font-medium">
                <svg class="h-4 w-4 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                {{ $message }}
            </p>
        </div>
    @enderror
</div> 