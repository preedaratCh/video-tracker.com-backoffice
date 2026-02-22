@props(['items' => null, 'searchValue' => null])

@php
    $itemCount = $items ? $items->count() : 0;
@endphp

@if ($itemCount > 0)
    @php
        $firstItem = $items->first();
        // 2, 3
        $secondItem = $items->slice(1, 2);
        // other items
        $otherItems = $items->slice(3);
    @endphp
    <div class="mb-10 hidden md:flex">
        {{-- First large card --}}
        <x-ui.expertise-area-card :item="$firstItem" height="300px" width="20%" :searchValue="$searchValue" />
        
        <div style="display: flex;flex-direction: column;justify-content: space-between;">
            {{-- row 1: grid 2 --}}
            <div class="flex" style="height: 145px">
                @foreach($secondItem as $item)
                    <x-ui.expertise-area-card :item="$item" height="100%" :searchValue="$searchValue" />
                @endforeach
            </div>
            {{-- row 2: grid 3 --}}
            <div class="flex" style="height: 145px">
                @foreach($otherItems->take(3) as $item)
                    <x-ui.expertise-area-card :item="$item" height="100%" :searchValue="$searchValue" />
                @endforeach
            </div>
        </div>
    </div>
    <div class="flex mb-10 flex-col md:hidden">
        @foreach($items as $item)
            <x-ui.expertise-area-card :item="$item" height="auto" width="100%" :searchValue="$searchValue" />
        @endforeach
    </div>

    <style>
        #expertGrid {
            width: 100%;
            /* height: 300px; */
        }
    </style>

@else
    <div class="text-center py-16">
        <div class="text-gray-400 mb-6">
            <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012 2v2M7 7h10">
                </path>
            </svg>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Expertise Areas</h3>
        <p class="text-gray-500 text-lg">Discover amazing expertise areas coming soon.</p>
    </div>
@endif
