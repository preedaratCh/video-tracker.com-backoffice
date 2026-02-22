@props(['item', 'height' => '300px', 'width' => '100%', 'searchValue' => null])

<div class="expertise-area-item" data-expert-count="{{ $item->experts_count }}" style="height: {{ $height }}; width: {{ $width }}">
    <div class="expertise-area-card group cursor-pointer" style="height: 100%;">
        @php
            $route = route('guest.experts.index', ['area' => $item->id]);
            if($searchValue != null && $searchValue != ''){
                $route .= '?search=' . $searchValue;
            }
        @endphp
        <a href="{{ $route }}">
        <div class="card-image" style="background-image: url('{{ $item->image_url }}');height: 100%;">
            <!-- Gradient overlay -->
            <div class="card-overlay"></div>
            <!-- Card content overlay -->
            <div class="card-content">
                <h3 class="card-title">{{ $item->getLocalizedLabel() }}</h3>
                </div>
            </div>
        </a>
    </div>
</div>

<style>
    .expertise-area-card {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 10px;
        margin-right: 10px;
    }

    .expertise-area-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .card-image {
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .card-image img {
        transition: transform 0.5s ease;
    }

    .expertise-area-card:hover .card-image img {
        transform: scale(1.1);
    }

    .card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg,
                rgba(0, 0, 0, 0.7) 0%,
                rgba(0, 0, 0, 0.3) 50%,
                rgba(0, 0, 0, 0.8) 100%);
        transition: opacity 0.3s ease;
    }

    .expertise-area-card:hover .card-overlay {
        background: linear-gradient(45deg,
                rgba(59, 130, 246, 0.8) 0%,
                rgba(147, 51, 234, 0.6) 50%,
                rgba(239, 68, 68, 0.8) 100%);
    }

    .card-content {
        padding: 25px;
        color: white;
        z-index: 9;
    }

    .card-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        transition: all 0.3s ease;
    }

    .expertise-area-card:hover .card-title {
        transform: translateY(-5px);
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .card-subtitle {
        font-size: 14px;
        opacity: 1;
        font-weight: 400;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        transition: all 0.3s ease;
    }

    .expertise-area-card:hover .card-subtitle {
        opacity: 1;
        transform: translateY(-3px);
    }

    /* Loading animation */
    .expertise-area-item {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .expertise-area-item:nth-child(1) {
        animation-delay: 0.1s;
    }

    .expertise-area-item:nth-child(2) {
        animation-delay: 0.2s;
    }

    .expertise-area-item:nth-child(3) {
        animation-delay: 0.3s;
    }

    .expertise-area-item:nth-child(4) {
        animation-delay: 0.4s;
    }

    .expertise-area-item:nth-child(5) {
        animation-delay: 0.5s;
    }

    .expertise-area-item:nth-child(6) {
        animation-delay: 0.6s;
    }

    .expertise-area-item:nth-child(7) {
        animation-delay: 0.7s;
    }

    .expertise-area-item:nth-child(8) {
        animation-delay: 0.8s;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add click functionality for this card
        const expertCard = document.querySelector('[data-expert-count="{{ $item->experts_count }}"] .expertise-area-card');
        
        if (expertCard) {
            expertCard.addEventListener('click', function() {
                const expertCount = this.parentElement.dataset.expertCount;
                const title = this.querySelector('.card-title').textContent;

                // Add your click functionality here
                console.log(`Clicked on ${title} with ${expertCount} experts`);
            });
        }
    });
</script> 