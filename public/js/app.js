// Enhanced Form Validation
document.addEventListener('DOMContentLoaded', function() {
    // Initialize file upload enhancements
    initializeFileUploads();
    
    // Initialize password strength indicator
    initializePasswordStrength();
    
    // Navigation is handled in header component
});

function initializeFileUploads() {
    const fileInputs = document.querySelectorAll('input[type="file"]');
    
    fileInputs.forEach(input => {
        const dropZone = input.closest('label');
        if (!dropZone) return;
        
        // Drag and drop handlers with enhanced styling
        dropZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            dropZone.classList.add('border-blue-500', 'bg-blue-100', 'shadow-lg');
        });
        
        dropZone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            dropZone.classList.remove('border-blue-500', 'bg-blue-100', 'shadow-lg');
        });
        
        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            dropZone.classList.remove('border-blue-500', 'bg-blue-100', 'shadow-lg');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                input.files = files;
                updateFilePreview(input);
            }
        });
        
        // File selection handler
        input.addEventListener('change', function() {
            updateFilePreview(this);
        });
    });
}

function updateFilePreview(input) {
    const file = input.files[0];
    if (!file) return;
    
    const container = input.closest('.animate-fade-in');
    if (!container) return;
    
    // Remove existing preview
    const existingPreview = container.querySelector('.file-preview');
    if (existingPreview) {
        existingPreview.remove();
    }
    
    // Create new preview
    const preview = document.createElement('div');
    preview.className = 'file-preview mt-2 p-3 bg-gray-50 rounded-lg border';
    
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <div class="flex items-center space-x-3">
                    <img src="${e.target.result}" alt="Preview" class="w-16 h-16 object-cover rounded">
                    <div>
                        <p class="text-sm font-medium text-gray-900">${file.name}</p>
                        <p class="text-xs text-gray-500">${(file.size / 1024).toFixed(1)} KB</p>
                    </div>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = `
            <div class="flex items-center space-x-3">
                <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                    <i class="fas fa-file text-gray-500"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">${file.name}</p>
                    <p class="text-xs text-gray-500">${(file.size / 1024).toFixed(1)} KB</p>
                </div>
            </div>
        `;
    }
    
    container.appendChild(preview);
}

function initializePasswordStrength() {
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    
    passwordInputs.forEach(input => {
        input.addEventListener('input', function() {
            const strength = calculatePasswordStrength(this.value);
            showPasswordStrength(this, strength);
        });
    });
}

function calculatePasswordStrength(password) {
    let score = 0;
    
    if (password.length >= 8) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^A-Za-z0-9]/.test(password)) score++;
    
    if (score <= 2) return 'weak';
    if (score <= 3) return 'medium';
    return 'strong';
}

function showPasswordStrength(input, strength) {
    const container = input.closest('.animate-fade-in');
    if (!container) return;
    
    // Remove existing strength indicator
    const existingIndicator = container.querySelector('.password-strength');
    if (existingIndicator) {
        existingIndicator.remove();
    }
    
    // Create new strength indicator
    const indicator = document.createElement('div');
    indicator.className = 'password-strength mt-2';
    
    const colors = {
        weak: 'text-red-600 bg-red-100',
        medium: 'text-yellow-600 bg-yellow-100',
        strong: 'text-green-600 bg-green-100'
    };
    
    const icons = {
        weak: 'fas fa-exclamation-triangle',
        medium: 'fas fa-exclamation-circle',
        strong: 'fas fa-check-circle'
    };
    
    indicator.innerHTML = `
        <div class="flex items-center space-x-2 p-2 rounded ${colors[strength]}">
            <i class="${icons[strength]}"></i>
            <span class="text-sm font-medium">Password strength: ${strength}</span>
        </div>
    `;
    
    container.appendChild(indicator);
} 

// Navigation is now handled in header component

// Smooth scrolling for anchor links
document.addEventListener('click', function(e) {
    if (e.target.matches('a[href^="#"]')) {
        e.preventDefault();
        const targetId = e.target.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        
        if (targetElement) {
            targetElement.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            
            // Close mobile menu if open
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            if (mobileMenu && mobileMenuButton) {
                mobileMenu.classList.remove('active');
                mobileMenuButton.setAttribute('aria-expanded', 'false');
                const icon = mobileMenuButton.querySelector('i');
                if (icon) {
                    icon.className = 'fas fa-bars';
                }
            }
        }
    }
}); 