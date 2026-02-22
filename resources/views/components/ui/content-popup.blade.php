@props([
    'modalId' => 'contentModal'
])

<!-- Modal Backdrop -->
<div id="{{ $modalId }}" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 opacity-0 invisible transition-all duration-300">
    <!-- Modal Content -->
    <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full mx-2 sm:mx-4 max-h-[95vh] sm:max-h-[90vh] overflow-hidden transform scale-95 transition-transform duration-300">
        <!-- Modal Header -->
        <div class="flex justify-between items-center px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200">
            <h2 id="{{ $modalId }}-title" class="text-lg sm:text-2xl font-bold text-gray-800 pr-4 flex-1"></h2>
            <button onclick="closeModal('{{ $modalId }}')" class="text-gray-500 hover:text-gray-700 transition-colors duration-200 flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <!-- Modal Body -->
        <div class="p-0 overflow-y-auto max-h-[100vh]">
            <!-- Image Slider Section -->
            <div class="relative">
                <div id="{{ $modalId }}-slider" class="relative overflow-hidden">
                    <div id="{{ $modalId }}-slides" class="flex transition-transform duration-500 ease-in-out">
                        <!-- Slides will be dynamically inserted here -->
                    </div>
                </div>
                
                <!-- Navigation Arrows -->
                <button id="{{ $modalId }}-prev" onclick="previousSlide('{{ $modalId }}')" 
                        class="absolute left-2 sm:left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-70 text-white rounded-full p-2 sm:p-3 transition-all duration-200 opacity-0 invisible">
                    <i class="fa-solid fa-chevron-left text-sm sm:text-base"></i>
                </button>
                <button id="{{ $modalId }}-next" onclick="nextSlide('{{ $modalId }}')" 
                        class="absolute right-2 sm:right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-70 text-white rounded-full p-2 sm:p-3 transition-all duration-200 opacity-0 invisible">
                    <i class="fa-solid fa-chevron-right text-sm sm:text-base"></i>
                </button>
                
                <!-- Slide Indicators -->
                <div id="{{ $modalId }}-indicators" class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 opacity-0 invisible">
                    <!-- Indicators will be dynamically inserted here -->
                </div>
                
                <!-- Date Badge -->
                <div class="absolute bottom-2 sm:bottom-4 left-2 sm:left-4 bg-white bg-opacity-90 rounded-lg px-2 sm:px-3 py-1 sm:py-2">
                    <div id="{{ $modalId }}-date" class="text-xs sm:text-sm text-gray-600 flex items-center">
                        <i class="fa-solid fa-calendar-days mr-1 sm:mr-2 text-purple text-xs sm:text-sm"></i>
                        <span></span>
                    </div>
                </div>
                
                <!-- Info Badges Container -->
                <div class="absolute bottom-2 sm:bottom-4 right-2 sm:right-4 flex flex-col gap-1 sm:gap-2">
                    {{-- owner name --}}
                    <div class="bg-white bg-opacity-90 rounded-lg px-2 sm:px-3 py-1 sm:py-2">
                        <div id="{{ $modalId }}-owner-name" class="text-xs sm:text-sm text-gray-600 flex items-center">
                            <i class="fa-solid fa-user mr-1 sm:mr-2 text-purple text-xs sm:text-sm"></i>
                            <span class="truncate max-w-[100px] sm:max-w-none"></span>
                        </div>
                    </div>
                    {{-- phone --}}
                    <div class="bg-white bg-opacity-90 rounded-lg px-2 sm:px-3 py-1 sm:py-2">
                        <div id="{{ $modalId }}-phone" class="text-xs sm:text-sm text-gray-600 flex items-center">
                            <i class="fa-solid fa-phone mr-1 sm:mr-2 text-purple text-xs sm:text-sm"></i>
                            <a href="tel:" class="hover:text-green-600 transition-colors"></a>
                        </div>
                    </div>
                    {{-- social media url --}}
                    <div class="bg-white bg-opacity-90 rounded-lg px-2 sm:px-3 py-1 sm:py-2">
                        <div id="{{ $modalId }}-social-media-url" class="text-xs sm:text-sm text-gray-600 flex items-center">
                            <i class="fa-solid fa-globe mr-1 sm:mr-2 text-purple text-xs sm:text-sm"></i>
                            <a href="" target="_blank" class="hover:text-green-600 transition-colors">URL</a>
                        </div>
                    </div>
                </div>
            </div>
            
                        <!-- Content Section -->
            <div class="p-4 sm:p-6">
                <div id="{{ $modalId }}-description" class="text-gray-700 leading-relaxed text-base sm:text-lg">
                    <!-- Description content will be inserted here -->
                </div>
            </div>
            
            <!-- Footer Section (Address) -->
            <div id="{{ $modalId }}-address-footer" class="px-4 sm:px-6 py-3 sm:py-4 border-t border-gray-200 bg-gray-50">
                <div id="{{ $modalId }}-address" class="text-gray-700 leading-relaxed text-sm flex items-start sm:items-center">
                    <i class="fa-solid fa-location-dot mr-2 text-purple mt-0.5 sm:mt-0 flex-shrink-0"></i>
                    <span class="break-words"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.modal-open {
    opacity: 1 !important;
    visibility: visible !important;
}

.modal-open > div {
    transform: scale(1) !important;
}

/* Show navigation and indicators when modal is open and has multiple images */
.show-navigation {
    opacity: 1 !important;
    visibility: visible !important;
}

/* Custom scrollbar */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Slide indicators */
.slide-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: all 0.3s ease;
}

@media (min-width: 640px) {
    .slide-indicator {
        width: 12px;
        height: 12px;
    }
}

.slide-indicator.active {
    background-color: white;
    transform: scale(1.2);
}

/* Mobile optimizations */
@media (max-width: 639px) {
    /* Reduce modal border radius on mobile */
    .modal-open > div {
        border-radius: 1rem !important;
    }
    
    /* Better touch targets for mobile */
    .slide-indicator {
        width: 14px;
        height: 14px;
        margin: 0 4px;
    }
    
    /* Prevent text overflow on small screens */
    .truncate {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
}
</style>

<script>
let currentSlideIndex = {};

function openContentModal(modalId, data) {
    const modal = document.getElementById(modalId);
    const title = document.getElementById(modalId + '-title');
    const slidesContainer = document.getElementById(modalId + '-slides');
    const indicatorsContainer = document.getElementById(modalId + '-indicators');
    const prevButton = document.getElementById(modalId + '-prev');
    const nextButton = document.getElementById(modalId + '-next');
    const date = document.getElementById(modalId + '-date').querySelector('span');
    const ownerName = document.getElementById(modalId + '-owner-name').querySelector('span');
    const phone = document.getElementById(modalId + '-phone').querySelector('a');
    const socialMediaUrl = document.getElementById(modalId + '-social-media-url').querySelector('a');
    const address = document.getElementById(modalId + '-address').querySelector('span');
    const description = document.getElementById(modalId + '-description');
    
    // Set content
    title.textContent = data.title;
    description.innerHTML = data.description;
    
    // Show/hide date badge
    const dateContainer = document.getElementById(modalId + '-date').parentElement;
    if (data.date && data.date.trim() !== '') {
        date.textContent = data.date;
        dateContainer.style.display = 'block';
    } else {
        dateContainer.style.display = 'none';
    }
    
    // Show/hide owner name badge
    const ownerNameContainer = document.getElementById(modalId + '-owner-name').parentElement;
    if (data.ownerName && data.ownerName.trim() !== '') {
        ownerName.textContent = data.ownerName;
        ownerNameContainer.style.display = 'block';
    } else {
        ownerNameContainer.style.display = 'none';
    }
    
    // Show/hide phone badge
    const phoneContainer = document.getElementById(modalId + '-phone').parentElement;
    if (data.phone && data.phone.trim() !== '') {
        phone.href = `tel:${data.phone}`;
        phone.textContent = data.phone;
        phoneContainer.style.display = 'block';
    } else {
        phoneContainer.style.display = 'none';
    }
    
    // Show/hide social media URL badge
    const socialMediaContainer = document.getElementById(modalId + '-social-media-url').parentElement;
    if (data.socialMediaUrl && data.socialMediaUrl.trim() !== '') {
        socialMediaUrl.href = data.socialMediaUrl;
        socialMediaContainer.style.display = 'block';
    } else {
        socialMediaContainer.style.display = 'none';
    }

    // Show/hide address footer
    const addressFooter = document.getElementById(modalId + '-address-footer');
    if (data.address && data.address.trim() !== '') {
        address.textContent = data.address;
        addressFooter.style.display = 'block';
    } else {
        addressFooter.style.display = 'none';
    }
    // Parse images data
    let images = [];
    const defaultImage = '/images/no-image.png';
    
    try {
        images = typeof data.images === 'string' ? JSON.parse(data.images) : data.images;
    } catch (e) {
        console.error('Error parsing images data:', e);
        images = [defaultImage];
    }
    
    // Ensure images is an array and has at least one image
    if (!Array.isArray(images) || images.length === 0) {
        images = [defaultImage];
    }
    
    // Filter out empty or null images and replace with default
    images = images.map(img => img && img.trim() !== '' ? img : defaultImage);
    
    // Initialize current slide index
    currentSlideIndex[modalId] = 0;
    
    // Clear previous slides and indicators
    slidesContainer.innerHTML = '';
    indicatorsContainer.innerHTML = '';
    
    // Create slides
    images.forEach((imageUrl, index) => {
        const slide = document.createElement('div');
        slide.className = 'w-full flex-shrink-0';
        slide.innerHTML = `<img src="${imageUrl}" alt="${data.title}" class="w-full h-90 object-cover">`;
        slidesContainer.appendChild(slide);
        
        // Create indicator
        const indicator = document.createElement('div');
        indicator.className = `slide-indicator ${index === 0 ? 'active' : ''}`;
        indicator.onclick = () => goToSlide(modalId, index);
        indicatorsContainer.appendChild(indicator);
    });
    
    // Show/hide navigation based on number of images
    if (images.length > 1) {
        prevButton.classList.add('show-navigation');
        nextButton.classList.add('show-navigation');
        indicatorsContainer.classList.add('show-navigation');
    } else {
        prevButton.classList.remove('show-navigation');
        nextButton.classList.remove('show-navigation');
        indicatorsContainer.classList.remove('show-navigation');
    }
    
    // Reset slide position
    slidesContainer.style.transform = 'translateX(0%)';
    
    // Show modal
    modal.classList.add('modal-open');
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.remove('modal-open');
    document.body.style.overflow = 'auto';
}

function previousSlide(modalId) {
    const slidesContainer = document.getElementById(modalId + '-slides');
    const totalSlides = slidesContainer.children.length;
    
    currentSlideIndex[modalId] = (currentSlideIndex[modalId] - 1 + totalSlides) % totalSlides;
    updateSlidePosition(modalId);
}

function nextSlide(modalId) {
    const slidesContainer = document.getElementById(modalId + '-slides');
    const totalSlides = slidesContainer.children.length;
    
    currentSlideIndex[modalId] = (currentSlideIndex[modalId] + 1) % totalSlides;
    updateSlidePosition(modalId);
}

function goToSlide(modalId, index) {
    currentSlideIndex[modalId] = index;
    updateSlidePosition(modalId);
}

function updateSlidePosition(modalId) {
    const slidesContainer = document.getElementById(modalId + '-slides');
    const indicatorsContainer = document.getElementById(modalId + '-indicators');
    const currentIndex = currentSlideIndex[modalId];
    
    // Move slides
    const translateX = -currentIndex * 100;
    slidesContainer.style.transform = `translateX(${translateX}%)`;
    
    // Update indicators
    const indicators = indicatorsContainer.children;
    for (let i = 0; i < indicators.length; i++) {
        indicators[i].classList.toggle('active', i === currentIndex);
    }
}

// Close modal when clicking backdrop
document.addEventListener('click', function(e) {
    if (e.target.id && e.target.id.includes('Modal') && e.target.classList.contains('fixed')) {
        closeModal(e.target.id);
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const openModal = document.querySelector('.modal-open');
        if (openModal) {
            closeModal(openModal.id);
        }
    }
});

// Keyboard navigation for slides
document.addEventListener('keydown', function(e) {
    const openModal = document.querySelector('.modal-open');
    if (openModal) {
        const modalId = openModal.id;
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            previousSlide(modalId);
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            nextSlide(modalId);
        }
    }
});
</script> 