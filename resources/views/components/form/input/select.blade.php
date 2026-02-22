@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Select an option',
    'required' => false,
    'disabled' => false,
    'class' => '',
    'success' => false,
    'loading' => false,
    'helpText' => null,
])

@php
    $hasError = $errors->has($name);
    $hasSuccess = $success && !$hasError && old($name);
    $inputId = $name . '_' . uniqid();
@endphp

<div class="animate-fade-in">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-700 mb-2 transition-colors duration-200">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <select 
            name="{{ $name }}" 
            id="{{ $inputId }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            class="block w-full px-4 py-3 border-2 rounded-lg transition-all duration-300 ease-in-out appearance-none shadow-sm
                   @if($hasError)
                       border-red-400 bg-red-50 text-red-900
                       focus:ring-2 focus:ring-red-500 focus:border-red-500 focus:shadow-lg
                       hover:border-red-500 hover:bg-red-100
                   @elseif($hasSuccess)
                       border-green-400 bg-green-50 text-green-900
                       focus:ring-2 focus:ring-green-500 focus:border-green-500 focus:shadow-lg
                       hover:border-green-500 hover:bg-green-100
                   @else
                       border-gray-300 bg-white text-gray-900
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:shadow-lg
                       hover:border-gray-400 hover:bg-gray-50
                   @endif
                   @if($disabled) bg-gray-100 cursor-not-allowed border-gray-200 @endif
                   @if($loading) cursor-wait @endif
                   {{ $class }}"
            {{ $attributes }}
        >
            @if($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif
            
            @foreach($options as $value => $label)
                <option value="{{ $value }}" {{ ($selected ?? old($name)) == $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <!-- Custom dropdown arrow -->
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </div>

        @if($loading)
            <div class="absolute inset-y-0 right-8 flex items-center">
                <div class="spinner"></div>
            </div>
        @elseif($hasSuccess)
            <div class="absolute inset-y-0 right-8 flex items-center">
                <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
            </div>
        @elseif($hasError)
            <div class="absolute inset-y-0 right-8 flex items-center">
                <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
        @endif
    </div>

    @if($helpText && !$hasError)
        <p class="mt-1 text-sm text-gray-500 animate-fade-in">{{ $helpText }}</p>
    @endif

    @error($name)
        <div class="mt-1 animate-slide-in">
            <p class="text-sm text-red-600 flex items-center font-medium">
                <svg class="h-4 w-4 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                {{ $message }}
            </p>
        </div>
    @enderror
</div> 