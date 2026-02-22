@props([
    'name',
    'label' => null,
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'height' => 400,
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
        <textarea 
            name="{{ $name }}" 
            id="{{ $inputId }}"
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            class="block w-full px-4 py-3 border-2 rounded-lg transition-all duration-300 ease-in-out shadow-sm tinymce-editor
                   @if($hasError)
                       border-red-400 bg-red-50 
                       focus:ring-2 focus:ring-red-500 focus:border-red-500
                   @elseif($hasSuccess)
                       border-green-400 bg-green-50
                       focus:ring-2 focus:ring-green-500 focus:border-green-500
                   @else
                       border-gray-300 bg-white
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                   @endif
                   @if($disabled) bg-gray-100 cursor-not-allowed border-gray-200 @endif
                   {{ $class }}"
            style="height: {{ $height }}px;"
            {{ $attributes }}
        >{{ $value ?? old($name) }}</textarea>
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

@pushonce('scripts')
@php
    $tinyApiKey = config('app.tiny_api_key');
    $scriptSrc = $tinyApiKey 
        ? "https://cdn.tiny.cloud/1/{$tinyApiKey}/tinymce/7/tinymce.min.js" 
        : "https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js";
@endphp
<!-- Preload Prompt font for better performance -->
<link rel="preload" href="https://fonts.googleapis.com/css2?family=Prompt:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Prompt:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"></noscript>

<!-- TinyMCE {{ $tinyApiKey ? 'Cloud (with API Key)' : 'Self-hosted' }} -->
<script src="{{ $scriptSrc }}" referrerpolicy="origin"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var plugins = [
        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
        'insertdatetime', 'table', 'help', 'wordcount'
    ];
    
    var toolbar = 'undo redo | styles | ' +
        'bold italic underline strikethrough | alignleft aligncenter ' +
        'alignright alignjustify | bullist numlist outdent indent | ' +
        'removeformat | link image | table | code fullscreen help';
    
    // Always available plugins for self-hosted mode
    // Note: media plugin requires API key, so we'll stick with image only

    tinymce.init({
        selector: '.tinymce-editor',
        height: 400,
        menubar: false,
        license_key: 'gpl',
        plugins: plugins,
        toolbar: toolbar,
        // content_css: '{{ asset("css/tinymce-content.css?v=" . filemtime(public_path("css/tinymce-content.css"))) }}',
        content_css: [
            "{{ asset('css/tinymce-content.css') }}",
            "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        ],
        content_style: `
            @import url('https://fonts.googleapis.com/css2?family=Prompt:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
            
            /* Force font loading and display */
            html, body, body.tinymce {
                font-family: 'Prompt', Arial, Helvetica, Verdana, sans-serif !important;
                font-display: swap !important;
            }
            
            /* Override all elements including headings and paragraphs */
            *, *::before, *::after,
            h1, h2, h3, h4, h5, h6,
            p, div, span, strong, em, i, b,
            ul, ol, li, table, td, th,
            blockquote, pre, code,
            .tinymce-container {
                font-family: 'Prompt', Arial, Helvetica, Verdana, sans-serif !important;
            }
        `,
        branding: false,
        resize: true,
        statusbar: true,
        convert_urls: false,
        relative_urls: false,
        paste_data_images: true,
        automatic_uploads: true,
        file_picker_types: 'image',
        // Universal image upload handler with Promise support
        images_upload_handler: function (blobInfo, progress) {
            console.log('Image upload started:', blobInfo.filename());
            
            return new Promise(function(resolve, reject) {
                // Check for CSRF token
                var csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    console.error('CSRF token not found in meta tag');
                    reject('Upload failed: CSRF token missing');
                    return;
                }
                
                var xhr = new XMLHttpRequest();
                var formData = new FormData();
                
                xhr.open('POST', '/upload-image');
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken.getAttribute('content'));
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                
                // Upload progress handler
                if (progress && xhr.upload) {
                    xhr.upload.onprogress = function(e) {
                        if (e.lengthComputable) {
                            progress((e.loaded / e.total) * 100);
                        }
                    };
                }
                
                xhr.onload = function() {
                    console.log('Upload response status:', xhr.status);
                    console.log('Upload response:', xhr.responseText);
                    
                    // Handle 419 CSRF token mismatch
                    if (xhr.status === 419) {
                        console.error('CSRF token expired - page needs refresh');
                        reject('Upload failed: Session expired. Please refresh the page and try again.');
                        return;
                    }
                    
                    try {
                        if (xhr.status === 200) {
                            var response = JSON.parse(xhr.responseText);
                            console.log('Upload response:', response);
                            if (response.location) {
                                console.log('Upload success:', response.location);
                                resolve(response.location);
                            } else {
                                console.error('No location in response:', response);
                                reject('Upload failed: ' + (response.error || 'No location returned'));
                            }
                        } else {
                            var errorResponse = {};
                            try {
                                errorResponse = JSON.parse(xhr.responseText);
                            } catch (e) {
                                errorResponse = { error: xhr.statusText };
                            }
                            console.error('Upload HTTP error:', xhr.status, errorResponse);
                            reject('Upload failed (HTTP ' + xhr.status + '): ' + (errorResponse.error || xhr.statusText));
                        }
                    } catch (e) {
                        console.error('Upload response parsing error:', e, xhr.responseText);
                        reject('Upload failed: Invalid response format');
                    }
                };
                
                xhr.onerror = function() {
                    console.error('Upload network error');
                    reject('Upload failed: Network error');
                };
                
                xhr.timeout = 30000; // 30 second timeout
                xhr.ontimeout = function() {
                    console.error('Upload timeout');
                    reject('Upload failed: Request timeout');
                };
                
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                xhr.send(formData);
            });
        },
        language: 'en',
        directionality: 'ltr',
        // Custom setup for better font support
        setup: function (editor) {
            // Wait for font to load before initializing
            if (document.fonts && document.fonts.load) {
                document.fonts.load('1em Prompt').then(function() {
                    console.log('Prompt font loaded successfully');
                }).catch(function(error) {
                    console.warn('Font loading failed:', error);
                });
            }
            
            // Function to apply font to all elements
            function applyPromptFont(doc) {
                var fontFamily = '\'Prompt\', Arial, Helvetica, Verdana, sans-serif';
                
                // Apply to document and body
                if (doc.documentElement) {
                    doc.documentElement.style.fontFamily = fontFamily;
                }
                if (doc.body) {
                    doc.body.style.fontFamily = fontFamily;
                }
                
                // Apply to all elements
                var allElements = doc.querySelectorAll('*');
                for (var i = 0; i < allElements.length; i++) {
                    allElements[i].style.fontFamily = fontFamily;
                }
                
                // Add CSS rule to document head for future elements
                var style = doc.createElement('style');
                style.textContent = '* { font-family: \'Prompt\', Arial, Helvetica, Verdana, sans-serif !important; }';
                if (doc.head) {
                    doc.head.appendChild(style);
                }
            }
            
            editor.on('init', function () {
                console.log('TinyMCE editor initialized');
                var doc = editor.getDoc();
                
                // Apply font immediately
                applyPromptFont(doc);
                
                // Apply font again after a short delay to ensure it sticks
                setTimeout(function() {
                    applyPromptFont(doc);
                }, 100);
            });
            
            // Force font on content update
            editor.on('SetContent', function () {
                var doc = editor.getDoc();
                applyPromptFont(doc);
            });
            
            // Force font on any content change
            editor.on('NodeChange', function () {
                var doc = editor.getDoc();
                applyPromptFont(doc);
            });
        },
        // Better content filtering
        valid_elements: '*[*]',
        extended_valid_elements: 'script[src|type],iframe[src|width|height|frameborder|allowfullscreen]',
        entity_encoding: 'raw',
    });
});
</script>
@endpushonce 