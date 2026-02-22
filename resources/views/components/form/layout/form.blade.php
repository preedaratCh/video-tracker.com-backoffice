@props([
    'method' => 'POST',
    'action' => null,
    'model' => null,
    'files' => false,
    'class' => '',
    'id' => null,
])

@php
    $httpMethod = strtoupper($method);
    $isEdit = $model !== null;
    
    // Auto-generate action URL if not provided
    if ($action === null) {
        if ($isEdit) {
            $action = route(str_replace('.edit', '.update', request()->route()->getName()));
        } else {
            $action = route(str_replace('.create', '.store', request()->route()->getName()));
        }
    }

    $formId = $id ?? 'form_' . uniqid();
    $hasErrors = $errors->any();
    $hasSuccess = session('success') || session('status');
@endphp

<div class="animate-fade-in">
    @if($hasErrors)
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg animate-slide-in">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-red-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <div>
                    <p class="text-sm font-medium text-red-800 mb-1">
                        Please correct the following errors:
                    </p>
                    <ul class="text-sm text-red-700 list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form 
        @if($action) action="{{ $action }}" @endif
        method="{{ $httpMethod === 'GET' ? 'GET' : 'POST' }}" 
        @if($files) enctype="multipart/form-data" @endif
        id="{{ $formId }}"
        class="space-y-6 {{ $class }}"
        novalidate
        {{ $attributes }}
    >
        @csrf
        
        @if($httpMethod !== 'GET' && $httpMethod !== 'POST')
            @method($httpMethod)
        @endif
        
        {{ $slot }}
    </form>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('{{ $formId }}');
                if (!form) return;

                // Add loading state to form on submit
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = `
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        `;
                    }

                    // Add loading class to all inputs
                    const inputs = form.querySelectorAll('input, select, textarea');
                    inputs.forEach(input => {
                        input.classList.add('opacity-50');
                        input.readOnly = true;
                    });
                });
            });
        </script>
</div> 