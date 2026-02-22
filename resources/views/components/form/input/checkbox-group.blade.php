@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => [],
    'required' => false,
    'disabled' => false,
    'color' => 'blue',
    'grid' => 'grid-cols-1 md:grid-cols-2',
    'class' => '',
    'success' => false,
    'loading' => false,
    'helpText' => null,
])

@php
    $hasError = $errors->has($name);
    $hasSuccess = $success && !$hasError;
@endphp

<div class="animate-fade-in">
    @if($label)
        <label class="block text-sm font-medium text-gray-700 mb-4 transition-colors duration-200
               @if($hasError) text-red-700
               @elseif($hasSuccess) text-green-700
               @else text-gray-700 @endif">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1">*</span>
            @endif
        </label>
    @endif

    <div class="grid {{ $grid }} gap-3 {{ $class }}
         @if($loading) opacity-50 pointer-events-none @endif">
        @foreach($options as $value => $label)
            <x-form.input.checkbox 
                name="{{ $name }}[]"
                :value="$value"
                :label="$label"
                :checked="in_array($value, $selected ?? old($name, []))"
                :disabled="$disabled"
                :color="$color"
                :success="$hasSuccess"
                :loading="$loading"
            >
                {{ $slot }}
            </x-form.input.checkbox>
        @endforeach
    </div>

    @if($helpText && !$hasError)
        <p class="mt-2 text-sm text-gray-500 animate-fade-in">{{ $helpText }}</p>
    @endif

    @error($name)
        <div class="mt-2 animate-slide-in">
            <p class="text-sm text-red-600 flex items-center">
                <svg class="h-4 w-4 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                {{ $message }}
            </p>
        </div>
    @enderror
</div> 