@props([
    'url' => url()->current(),
    'title' => '',
    'description' => '',
    'image' => '',
    'size' => 'md', // sm, md, lg
    'style' => 'modern' // modern, minimal, classic
])

@php
    $encodedUrl = urlencode($url);
    $encodedTitle = urlencode($title);
    $encodedDescription = urlencode($description);
    $encodedImage = urlencode($image);
    
    $sizeClasses = [
        'sm' => 'w-8 h-8 text-sm',
        'md' => 'w-10 h-10 text-base',
        'lg' => 'w-12 h-12 text-lg'
    ];
    
    $buttonSize = $sizeClasses[$size] ?? $sizeClasses['md'];
    
    $shareLinks = [
        'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$encodedUrl}",
        'twitter' => "https://twitter.com/intent/tweet?url={$encodedUrl}&text={$encodedTitle}",
        'line' => "https://social-plugins.line.me/lineit/share?url={$encodedUrl}",
        'pinterest' => "https://pinterest.com/pin/create/button/?url={$encodedUrl}&description={$encodedTitle}&media={$encodedImage}",
        'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url={$encodedUrl}",
        'telegram' => "https://t.me/share/url?url={$encodedUrl}&text={$encodedTitle}",
        'whatsapp' => "https://wa.me/?text={$encodedTitle}%20{$encodedUrl}",
        'email' => "mailto:?subject={$encodedTitle}&body={$encodedDescription}%0A%0A{$encodedUrl}"
    ];
@endphp

<div class="social-share-container {{ $attributes->get('class', '') }}">
    @if($style === 'modern')
        <!-- Modern Style -->
        <div class="flex items-center gap-3">
            <span class="text-sm font-medium text-slate-600">แชร์:</span>
            <div class="flex gap-2">
                <a href="{{ $shareLinks['facebook'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="social-btn facebook {{ $buttonSize }}"
                   title="แชร์ใน Facebook"
                   onclick="openShareWindow(this.href, 'Facebook'); return false;">
                    <i class="fab fa-facebook-f"></i>
                </a>
                
                <a href="{{ $shareLinks['twitter'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="social-btn twitter {{ $buttonSize }}"
                   title="แชร์ใน Twitter"
                   onclick="openShareWindow(this.href, 'Twitter'); return false;">
                    <i class="fab fa-twitter"></i>
                </a>
                
                <a href="{{ $shareLinks['line'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="social-btn line {{ $buttonSize }}"
                   title="แชร์ใน LINE"
                   onclick="openShareWindow(this.href, 'LINE'); return false;">
                    <i class="fab fa-line"></i>
                </a>
                
                <a href="{{ $shareLinks['pinterest'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="social-btn pinterest {{ $buttonSize }}"
                   title="แชร์ใน Pinterest"
                   onclick="openShareWindow(this.href, 'Pinterest'); return false;">
                    <i class="fab fa-pinterest-p"></i>
                </a>
                
                <a href="{{ $shareLinks['whatsapp'] }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="social-btn whatsapp {{ $buttonSize }}"
                   title="แชร์ใน WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                
                <button type="button" 
                        class="social-btn copy {{ $buttonSize }}"
                        title="คัดลอกลิงก์"
                        onclick="copyToClipboard('{{ $url }}', this)">
                    <i class="fas fa-link"></i>
                </button>
            </div>
        </div>
        
    @elseif($style === 'minimal')
        <!-- Minimal Style -->
        <div class="flex gap-1">
            <a href="{{ $shareLinks['facebook'] }}" target="_blank" class="text-slate-600 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50 transition-all" title="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="{{ $shareLinks['twitter'] }}" target="_blank" class="text-slate-600 hover:text-sky-600 p-2 rounded-lg hover:bg-sky-50 transition-all" title="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="{{ $shareLinks['line'] }}" target="_blank" class="text-slate-600 hover:text-green-600 p-2 rounded-lg hover:bg-green-50 transition-all" title="LINE">
                <i class="fab fa-line"></i>
            </a>
            <button type="button" onclick="copyToClipboard('{{ $url }}', this)" class="text-slate-600 hover:text-slate-800 p-2 rounded-lg hover:bg-slate-50 transition-all" title="คัดลอก">
                <i class="fas fa-link"></i>
            </button>
        </div>
        
    @else
        <!-- Classic Style -->
        <div class="bg-white rounded-lg shadow-sm border p-4">
            <h4 class="text-sm font-semibold text-slate-700 mb-3">แชร์บทความนี้</h4>
            <div class="grid grid-cols-4 gap-2">
                <a href="{{ $shareLinks['facebook'] }}" target="_blank" class="social-btn-classic facebook">
                    <i class="fab fa-facebook-f"></i>
                    <span>Facebook</span>
                </a>
                <a href="{{ $shareLinks['twitter'] }}" target="_blank" class="social-btn-classic twitter">
                    <i class="fab fa-twitter"></i>
                    <span>Twitter</span>
                </a>
                <a href="{{ $shareLinks['line'] }}" target="_blank" class="social-btn-classic line">
                    <i class="fab fa-line"></i>
                    <span>LINE</span>
                </a>
                <button type="button" onclick="copyToClipboard('{{ $url }}', this)" class="social-btn-classic copy">
                    <i class="fas fa-link"></i>
                    <span>คัดลอก</span>
                </button>
            </div>
        </div>
    @endif
</div>

<style>
    /* Modern Style Buttons */
    .social-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .social-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.2);
        transform: scale(0);
        border-radius: 50%;
        transition: transform 0.3s ease;
    }
    
    .social-btn:hover::before {
        transform: scale(1);
    }
    
    .social-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    .social-btn.facebook { background: #1877f2; }
    .social-btn.twitter { background: #1da1f2; }
    .social-btn.line { background: #00c300; }
    .social-btn.pinterest { background: #bd081c; }
    .social-btn.whatsapp { background: #25d366; }
    .social-btn.copy { background: #6b7280; }
    
    /* Classic Style Buttons */
    .social-btn-classic {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 12px 8px;
        border-radius: 8px;
        text-decoration: none;
        color: white;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        gap: 4px;
    }
    
    .social-btn-classic:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    
    .social-btn-classic.facebook { background: #1877f2; }
    .social-btn-classic.twitter { background: #1da1f2; }
    .social-btn-classic.line { background: #00c300; }
    .social-btn-classic.copy { background: #6b7280; }
    
    .social-btn-classic i {
        font-size: 16px;
    }
    
    /* Copy success animation */
    .copy-success {
        background: #10b981 !important;
    }
    
    .copy-success i::before {
        content: "\f00c" !important; /* check icon */
    }
</style>

<script>
    // Open share window
    function openShareWindow(url, title) {
        const width = 600;
        const height = 400;
        const left = (screen.width - width) / 2;
        const top = (screen.height - height) / 2;
        
        window.open(
            url,
            'share-' + title,
            `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
        );
    }
    
    // Copy to clipboard
    function copyToClipboard(text, button) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                showCopySuccess(button);
            }).catch(() => {
                fallbackCopyToClipboard(text, button);
            });
        } else {
            fallbackCopyToClipboard(text, button);
        }
    }
    
    function fallbackCopyToClipboard(text, button) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        textArea.style.top = '-999999px';
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            document.execCommand('copy');
            showCopySuccess(button);
        } catch (err) {
            console.error('Failed to copy: ', err);
            alert('ไม่สามารถคัดลอกลิงก์ได้');
        } finally {
            document.body.removeChild(textArea);
        }
    }
    
    function showCopySuccess(button) {
        const originalClass = button.className;
        button.classList.add('copy-success');
        
        // Show success message
        const tooltip = document.createElement('div');
        tooltip.innerHTML = 'คัดลอกแล้ว!';
        tooltip.style.cssText = `
            position: absolute;
            background: #374151;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 1000;
            top: -35px;
            left: 50%;
            transform: translateX(-50%);
            pointer-events: none;
        `;
        
        button.style.position = 'relative';
        button.appendChild(tooltip);
        
        setTimeout(() => {
            button.className = originalClass;
            if (tooltip.parentNode) {
                tooltip.parentNode.removeChild(tooltip);
            }
        }, 2000);
    }
</script> 