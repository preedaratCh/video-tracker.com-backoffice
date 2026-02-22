@props([
    'name',
    'label' => null,
    'accept' => null,
    'multiple' => false,
    'required' => false,
    'disabled' => false,
    'class' => '',
    'preview' => true,
    'success' => false,
    'loading' => false,
    'helpText' => null,
    'maxSize' => '2MB',
])

@php
    $hasError = $errors->has($name);
    $hasSuccess = $success && !$hasError;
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
        <div class="flex items-center justify-center w-full">
            <label for="{{ $inputId }}" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg cursor-pointer transition-all duration-300 ease-in-out shadow-sm
                   @if($hasError)
                       border-red-400 bg-red-50 hover:bg-red-100
                   @elseif($hasSuccess)
                       border-green-400 bg-green-50 hover:bg-green-100
                   @else
                       border-gray-300 bg-gray-50 hover:bg-gray-100
                   @endif
                   @if($disabled) cursor-not-allowed opacity-50 @endif
                   @if($loading) cursor-wait @endif
                   {{ $class }}">
                
                <div class="flex flex-col items-center justify-center pt-5 pb-6 relative">
                    @if($loading)
                        <div class="spinner mb-2"></div>
                    @elseif($hasSuccess)
                        <svg class="w-8 h-8 text-green-500 mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    @elseif($hasError)
                        <svg class="w-8 h-8 text-red-500 mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    @else
                        <svg class="w-8 h-8 text-gray-400 mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    @endif
                    
                    <p class="mb-2 text-sm font-medium
                       @if($hasError) text-red-600
                       @elseif($hasSuccess) text-green-600
                       @else text-gray-500 @endif">
                        <span class="font-semibold">Click to upload</span> or drag and drop
                    </p>
                    
                    @if($accept)
                        <p class="text-xs text-gray-500">Accepted formats: {{ $accept }}</p>
                    @endif
                    
                    @if($maxSize)
                        <p class="text-xs text-gray-500">Max size: {{ $maxSize }}</p>
                    @endif
                </div>
                
                <input 
                    type="file" 
                    name="{{ $name }}" 
                    id="{{ $inputId }}"
                    @if($accept) accept="{{ $accept }}" @endif
                    @if($multiple) multiple @endif
                    @if($required) required @endif
                    @if($disabled) disabled @endif
                    class="hidden"
                    {{ $attributes }}
                />
            </label>
        </div>
    </div>

    @if($helpText && !$hasError)
        <p class="mt-1 text-sm text-gray-500 animate-fade-in">{{ $helpText }}</p>
    @endif

    @if($preview)
        <div id="{{ $inputId }}_preview" class="mt-3 grid grid-cols-2 md:grid-cols-4 gap-3"></div>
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

@if($preview)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('{{ $inputId }}');
    const preview = document.getElementById('{{ $inputId }}_preview');
    const dropZone = fileInput.closest('label');
    
    if (!fileInput || !preview || !dropZone) return;
    
    // File input change handler
    fileInput.addEventListener('change', function(e) {
        handleFiles(e.target.files);
    });
    
    // Drag and drop handlers
    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropZone.classList.add('border-blue-500', 'bg-blue-100');
    });
    
    dropZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropZone.classList.remove('border-blue-500', 'bg-blue-100');
    });
    
    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropZone.classList.remove('border-blue-500', 'bg-blue-100');
        handleFiles(e.dataTransfer.files);
    });
    
    function handleFiles(files) {
        preview.innerHTML = '';
        
        Array.from(files).forEach((file, index) => {
            const fileCard = document.createElement('div');
            fileCard.className = 'relative group bg-white border-2 border-gray-200 rounded-lg p-3 animate-fade-in hover:border-blue-300 transition-all duration-200';
            
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    fileCard.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-20 object-cover rounded mb-2" alt="Preview">
                        <p class="text-xs text-gray-600 truncate font-medium">${file.name}</p>
                        <p class="text-xs text-gray-400">${formatFileSize(file.size)}</p>
                        <button type="button" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-600" onclick="removeFile(${index})">
                            ×
                        </button>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                fileCard.innerHTML = `
                    <div class="w-full h-20 bg-gray-100 rounded mb-2 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <p class="text-xs text-gray-600 truncate font-medium">${file.name}</p>
                    <p class="text-xs text-gray-400">${formatFileSize(file.size)}</p>
                    <button type="button" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-600" onclick="removeFile(${index})">
                        ×
                    </button>
                `;
            }
            
            preview.appendChild(fileCard);
        });
    }
    
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    window.removeFile = function(index) {
        const dt = new DataTransfer();
        const files = fileInput.files;
        
        for (let i = 0; i < files.length; i++) {
            if (i !== index) {
                dt.items.add(files[i]);
            }
        }
        
        fileInput.files = dt.files;
        handleFiles(fileInput.files);
    };
});
</script>
@endif 