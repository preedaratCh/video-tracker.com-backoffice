@props([
    'paginatedData',
    'fallbackData' => null,
    'defaultPerPage' => false,
])

@php
    $paginationData = $paginatedData ?? $fallbackData;
@endphp

<div class="flex justify-center mt-4 mb-4 py-4">
    @if($paginationData && method_exists($paginationData, 'currentPage'))
    <div class="pagination">
        @if($paginationData->onFirstPage())
            <span class="page-link disabled">&laquo;</span>
        @else
            <a href="{{ $paginationData->previousPageUrl() }}" class="page-link">&laquo;</a>
        @endif

        @php
            $currentPage = $paginationData->currentPage();
            $total = $paginationData->total();
            
            // คำนวณจำนวนหน้าที่ถูกต้องสำหรับ news/schedules ที่หน้าแรกมี 11 รายการ หน้าอื่น 12 รายการ
            if(!$defaultPerPage) {
                if ($total <= 11) {
                    $lastPage = 1;
                } else {
                    $remainingAfterFirstPage = $total - 11;
                    $lastPage = 1 + ceil($remainingAfterFirstPage / 12);
                }
            } else {
                // defaultPerPage is 10 item
                $lastPage = ceil($total / 12);
            }
            
            // แสดงสูงสุด 5 หน้า
            $start = max($currentPage - 2, 1);
            $end = min($start + 4, $lastPage);
            
            // ปรับ start ถ้าไม่ได้ 5 หน้า
            if($end - $start < 4) {
                $start = max($end - 4, 1);
            }
        @endphp

        {{-- แสดงหน้าแรกและ ... ถ้าจำเป็น --}}
        @if($start > 1)
            <a href="{{ $paginationData->url(1) }}" class="page-link">1</a>
            @if($start > 2)
                <span class="page-link disabled">...</span>
            @endif
        @endif

        {{-- แสดงหน้าในช่วง start ถึง end --}}
        @for($page = $start; $page <= $end; $page++)
            <a href="{{ $paginationData->url($page) }}" class="page-link {{ $page == $currentPage ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endfor

        {{-- แสดง ... และหน้าสุดท้าย ถ้าจำเป็น --}}
        @if($end < $lastPage)
            @if($end < $lastPage - 1)
                <span class="page-link disabled">...</span>
            @endif
            <a href="{{ $paginationData->url($lastPage) }}" class="page-link">{{ $lastPage }}</a>
        @endif

        @if($paginationData->hasMorePages())
            <a href="{{ $paginationData->nextPageUrl() }}" class="page-link">&raquo;</a>
        @else
            <span class="page-link disabled">&raquo;</span>
        @endif
    </div>
    @endif
</div>

@push('styles')
<style>
    /* ตัว container */
    .pagination {
        display: flex;
        justify-content: center;
        list-style: none;
        padding: 0;
        margin: 2rem 0;
        gap: 0.5rem;
        font-family: 'Prompt', Arial, Helvetica, Verdana, sans-serif;
    }

    /* item แต่ละตัว */
    .pagination .page-item {}

    /* ลิงก์ */
    .pagination .page-link {
        display: inline-block;
        padding: 0.5rem 0.9rem;
        color: #6b7280;
        /* สีเทาเข้ม */
        border: 1.5px solid transparent;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 600;
        cursor: pointer;
    }

    /* hover effect */
    .pagination .page-link:hover {
        background-image: linear-gradient(to right, var(--tw-gradient-stops));
            --tw-gradient-from: #a855f7 var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(168 85 247 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to);
            --tw-gradient-to: #ec4899 var(--tw-gradient-to-position);
        /* สีเขียว */
        color: white;
        border-color: #a855f7;
        box-shadow: 0 4px 8px rgba(168, 85, 247, 0.5);
    }

    /* หน้า active */
    .pagination .page-item.active .page-link {
        background-image: linear-gradient(to right, var(--tw-gradient-stops));
            --tw-gradient-from: #a855f7 var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(168 85 247 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to);
            --tw-gradient-to: #ec4899 var(--tw-gradient-to-position);
        color: white;
        border-color: #a855f7;
        cursor: default;
        box-shadow: 0 0 10px rgba(168, 85, 247, 0.5);
    }

    /* disabled */
    .pagination .page-item.disabled .page-link {
        color: #d1d5db;
        /* เทาอ่อน */
        cursor: not-allowed;
        pointer-events: none;
        background-color: transparent;
        border-color: transparent;
    }
</style>
@endpush 