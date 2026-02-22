@props([
    'modalId' => 'popupModal',
    'title' => null,
    'content' => null,  
    'isActive' => false
])

@if($isActive && $content)
<!-- Popup Modal Backdrop -->
<div id="{{ $modalId }}" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 transition-all duration-300">
    <!-- Modal Content -->
    <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-hidden transform transition-transform duration-300">
        <!-- Modal Header -->
        @if($title)
        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">{{ $title }}</h2>
            <button onclick="closePopupModal('{{ $modalId }}')" class="text-gray-500 hover:text-gray-700 transition-colors duration-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        @endif
        
        <!-- Modal Body -->
        <div class="p-2 overflow-y-auto max-h-[70vh]">
            <div class="prose max-w-none tiny-content-container">
                {!! $content !!}
            </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="flex justify-between items-center px-6 py-4 border-t border-gray-200 bg-gray-50">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" id="{{ $modalId }}-dont-show-today" 
                       class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500 focus:ring-2">
                <span class="ml-2 text-sm text-gray-700">{{ __('ui.dont_show_today') }}</span>
            </label>
            <button onclick="closePopupModal('{{ $modalId }}')" 
                    class="px-6 py-2 bg-purple hover:bg-purple text-white font-medium rounded-lg transition-colors duration-200">
                {{ __('ui.close') }}
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if popup should be shown
    const popupModal = document.getElementById('{{ $modalId }}');
    const today = new Date().toDateString();
    const popupHiddenKey = 'popup_hidden_{{ $modalId }}_' + today;
    
    // Only don't show if user chose to hide for today
    const isHiddenToday = localStorage.getItem(popupHiddenKey);
    
    if (popupModal && !isHiddenToday) {
        // Show popup after a short delay
        setTimeout(() => {
            popupModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }, 1000);
    }
});

function closePopupModal(modalId) {
    const modal = document.getElementById(modalId);
    const checkbox = document.getElementById(modalId + '-dont-show-today');
    
    if (modal) {
        // Check if user selected "don't show today"
        if (checkbox && checkbox.checked) {
            const today = new Date().toDateString();
            const popupHiddenKey = 'popup_hidden_' + modalId + '_' + today;
            localStorage.setItem(popupHiddenKey, 'true');
        }
        
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Close popup when clicking backdrop
document.addEventListener('click', function(e) {
    if (e.target.id === '{{ $modalId }}') {
        closePopupModal('{{ $modalId }}');
    }
});

// Close popup with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const popup = document.getElementById('{{ $modalId }}');
        if (popup && popup.style.display === 'flex') {
            closePopupModal('{{ $modalId }}');
        }
    }
});
</script>

<style>
/* Hide popup initially */
#{{ $modalId }} {
    display: none;
}

/* Prose styles for content */
.prose {
    color: #374151;
    line-height: 1.75;
}

.prose p {
    margin-bottom: 1.25rem;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
    color: #111827;
    font-weight: 600;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.prose h1 {
    font-size: 2.25rem;
    line-height: 2.5rem;
}

.prose h2 {
    font-size: 1.875rem;
    line-height: 2.25rem;
}

.prose h3 {
    font-size: 1.5rem;
    line-height: 2rem;
}

.prose ul, .prose ol {
    margin-top: 1.25rem;
    margin-bottom: 1.25rem;
    padding-left: 1.625rem;
}

.prose li {
    margin-top: 0.5rem;
    margin-bottom: 0.5rem;
}

.prose a {
    color: #059669;
    text-decoration: none;
}

.prose a:hover {
    color: #047857;
    text-decoration: underline;
}

.prose strong {
    color: #111827;
    font-weight: 600;
}

.prose img {
    margin-top: 2rem;
    margin-bottom: 2rem;
    border-radius: 0.5rem;
}

.prose blockquote {
    font-weight: 500;
    font-style: italic;
    color: #111827;
    border-left: 0.25rem solid #d1d5db;
    quotes: "\201C""\201D""\2018""\2019";
    margin-top: 1.6rem;
    margin-bottom: 1.6rem;
    padding-left: 1rem;
}
</style>
@endif 