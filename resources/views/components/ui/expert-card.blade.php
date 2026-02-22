@props(['item'])

<div class="flex flex-row bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden p-3 gap-4"
    style="height: 18rem">
    <div style="width: 40%">
        <div class="rounded-lg overflow-hidden relative"
            style="width: 100%; height: 100%; background-image: url('{{ $item->image_url ?? asset('images/no-image.png') }}'); background-size: cover; background-position: center;">
        </div>
    </div>
    <div class="flex flex-col justify-between flex-1" style="width: 60%">
        <div class="flex flex-col gap-3">
            <h5 class="font-semibold mt-4 text-lg text-gray-900">{{ $item->getLocalizedName() }}</h5>

            @if ($item->getLocalizedCompanyName())
                <p class="font-light text-sm text-gray-600"
                    style="overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                    <span class="text-blue-600 font-medium">{{ __('ui.affiliation') }} :</span>
                    {{ $item->getLocalizedCompanyName() }}
                </p>
            @endif

            @if ($item->expertise_areas && $item->expertise_areas->count() > 0)
                <p class="font-light text-sm text-gray-600"
                    style="overflow: hidden; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical;">
                    <span class="text-blue-600 font-medium">{{ __('ui.expertise_area') }} :</span>
                    <span>{{ $item->expertise_areas->map(function ($area) {return $area->getLocalizedLabel();})->join(', ') }}</span>
                </p>
            @endif

            @if ($item->email)
                <p class="font-light text-sm text-gray-600"
                    style="overflow: hidden; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical;">
                    <span class="text-blue-600 font-medium">{{ __('ui.email') }} : </span>{{ $item->email }}
                </p>
            @endif
        </div>

        <a href="{{ route('guest.experts.show', $item->id) }}"
            class="w-100 inline-flex items-center justify-between gap-2 rounded-lg px-4 py-2 text-sm font-medium text text-white focus:outline-none focus:ring-2 focus:ring-gray-200 transition-all duration-200 shadow-sm hover:shadow-md mt-3 bg-purple">
            <span>{{ __('ui.details') }}</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>
</div>
