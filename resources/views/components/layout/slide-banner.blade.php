@php
    // ดึงข้อมูล banners ที่เปิดใช้งานจาก database
    $banners = \App\Models\Banner::where('is_active', true)
        ->orderBy('created_at', 'desc')
        ->get();
@endphp

<style>
    .banner-responsive {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
        width: 100%;
    }

    /* desktop aspect ratio 16:5 */
    .banner-responsive {
        padding-bottom: 31.25%; /* 16:5 ratio (5/16 = 0.3125 = 31.25%) */
    }

    /* tablet aspect ratio 3:1 */
    @media (max-width: 1024px) {
        .banner-responsive {
            padding-bottom: 33.33%; /* 3:1 ratio (1/3 = 0.3333 = 33.33%) */
        }
    }

    /* mobile aspect ratio 4:5 */
    @media (max-width: 768px) {
        .banner-responsive {
            padding-bottom: 125%; /* 4:5 ratio (5/4 = 1.25 = 125%) */
        }
    }

    .slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 500ms ease-in-out;
    }

    .slide.active {
        opacity: 1;
    }
</style>

<!-- Slide Banner Section -->
@if($banners->isNotEmpty())
<div class="relative overflow-hidden">
    <!-- Slider container -->
    <div id="slide-banner" class="w-full relative banner-responsive">
        <!-- Individual slides -->
        @foreach ($banners as $index => $image)
        <div 
            class="slide{{ $index === 0 ? ' active' : '' }}" 
            data-bg-desktop="{{ $image->image_url }}"
            data-bg-tablet="{{ $image->image_tablet_url ?? $image->image_url }}"
            data-bg-mobile="{{ $image->image_mobile_url ?? $image->image_url }}"
            data-slide="{{ $index }}">
        </div>
        @endforeach
    </div>

    <!-- Slide indicators -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3 z-20">
        @foreach ($banners as $index => $image)
        <button 
            class="indicator w-3 h-3 rounded-full transition-all duration-300 hover:scale-125{{ $index === 0 ? ' bg-yellow-500' : ' bg-white/50' }}"
            data-slide="{{ $index }}"></button>
        @endforeach
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slideBanner = document.getElementById('slide-banner');
    if (!slideBanner) return;
    
    const slides = slideBanner.querySelectorAll('.slide');
    const indicators = slideBanner.parentElement.querySelectorAll('.indicator');
    const totalSlides = slides.length;
    let currentSlide = 0;
    let autoSlideTimer = null;
    
    // ตั้งค่า background image สำหรับแต่ละ slide ตาม screen size
    function setBackgroundImages() {
        slides.forEach(slide => {
            const desktopBg = slide.getAttribute('data-bg-desktop');
            const tabletBg = slide.getAttribute('data-bg-tablet');
            const mobileBg = slide.getAttribute('data-bg-mobile');
            
            // ใช้ media queries เพื่อเลือก background image ที่เหมาะสม
            if (window.innerWidth <= 768) {
                // Mobile
                slide.style.backgroundImage = mobileBg ? `url(${mobileBg})` : (tabletBg ? `url(${tabletBg})` : `url(${desktopBg})`);
            } else if (window.innerWidth <= 1024) {
                // Tablet
                slide.style.backgroundImage = tabletBg ? `url(${tabletBg})` : `url(${desktopBg})`;
            } else {
                // Desktop
                slide.style.backgroundImage = `url(${desktopBg})`;
            }
            
            slide.style.backgroundSize = 'cover';
            slide.style.backgroundPosition = 'center';
            slide.style.backgroundRepeat = 'no-repeat';
        });
    }
    
    // เริ่มต้น auto slide
    function startAutoSlide() {
        stopAutoSlide();
        if (totalSlides > 1) {
            autoSlideTimer = setInterval(() => {
                nextSlide();
            }, 5000);
        }
    }
    
    // หยุด auto slide
    function stopAutoSlide() {
        if (autoSlideTimer) {
            clearInterval(autoSlideTimer);
            autoSlideTimer = null;
        }
    }
    
    // แสดง slide ที่กำหนด
    function showSlide(index) {
        // ซ่อนทุก slide
        slides.forEach(slide => {
            slide.classList.remove('active');
        });
        
        // อัปเดต indicators
        indicators.forEach(indicator => {
            indicator.classList.remove('bg-yellow-500');
            indicator.classList.add('bg-white/50');
        });
        
        // แสดง slide ปัจจุบัน
        slides[index].classList.add('active');
        
        // อัปเดต indicator ปัจจุบัน
        if (indicators[index]) {
            indicators[index].classList.remove('bg-white/50');
            indicators[index].classList.add('bg-yellow-500');
        }
        
        currentSlide = index;
    }
    
    // ไปสไลด์ถัดไป
    function nextSlide() {
        const next = (currentSlide + 1) % totalSlides;
        showSlide(next);
    }
    
    // ไปสไลด์ก่อนหน้า
    function prevSlide() {
        const prev = (currentSlide - 1 + totalSlides) % totalSlides;
        showSlide(prev);
    }
    
    // Event listeners สำหรับ indicators
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            showSlide(index);
            startAutoSlide(); // รีเซ็ต timer
        });
    });
    
    // หยุด auto slide เมื่อ hover
    slideBanner.addEventListener('mouseenter', stopAutoSlide);
    slideBanner.addEventListener('mouseleave', startAutoSlide);
    
    // Event listener สำหรับ resize
    window.addEventListener('resize', setBackgroundImages);
    
    // เริ่มต้น
    setBackgroundImages();
    startAutoSlide();
});
</script>


