@props([
    'item',
    'height' => '25rem',
    'titleLineClamp' => 2,
    'descriptionLineClamp' => 2,
    'defaultImage' => null,
    'hasBottomAction' => false,
    'bottomActionLabel' => 'อ่านเพิ่มเติม',
    'bottomActionLink' => '#',
    'prefixCategory' => '',
    'routeName' => null,
    'url' => null
])

@php
    $defaultImg = $defaultImage ?: asset('images/no-image.png');
    if($hasBottomAction){
        $intHeight = str_replace('rem', '', $height);
        $marginTop = '1rem';
        $intHeight = $intHeight + 2;
        $height = $intHeight . 'rem';
    }
@endphp

<div class="bg-white rounded-lg shadow-lg overflow-hidden h-auto sm:h-[{{ $height }}]" style="--card-height: {{ $height }};">
    <div
        style="background-image: url('{{ $item->main_image ? $item->main_image->image_url : $defaultImg }}'); background-size: cover; background-position: center; width: 100%; padding-bottom: 66.67%;">
    </div>
    <div class="p-4 flex flex-col justify-between gap-3">
        {{-- date --}}
        <div class="text-gray-500 text-xs">
            <i class="fa-solid fa-calendar-days"></i>
            {{ $item->getLocalizedCreatedAt() }}
        </div>
        {{-- title --}}
        <div
            style="
                display: -webkit-box;
                -webkit-line-clamp: {{ $titleLineClamp }};
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: ellipsis;
                font-weight: bold;
                font-size: 1.5rem; 
                line-height: 1.2;
            ">
            {{ $item->getLocalizedName() }}
        </div>
        {{-- description --}}
        <div
            style="
                display: -webkit-box;
                -webkit-line-clamp: {{ $descriptionLineClamp }};
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: ellipsis;
                font-size: 0.8rem; 
                line-height: 1.2;
            ">
            {{ $item->getLocalizedDescription() }}
        </div>
        {{-- bottom action --}}
        @if ($hasBottomAction && $bottomActionLabel != '')
            <div class="" style="margin-top: {{ $marginTop }}">
                <div class="bg-purple" style="padding: 0.5rem; border-radius: 0.5rem;">
                    <button 
                        onclick="openContentModal('productModal', {
                            title: this.dataset.title,
                            description: this.dataset.description,
                            images: this.dataset.images,
                            date: this.dataset.date,
                            ownerName: this.dataset.ownerName,
                            phone: this.dataset.phone,
                            address: this.dataset.address,
                            socialMediaUrl: this.dataset.socialMediaUrl
                        })"
                        data-title="{{ $item->getLocalizedName() }}"
                        data-description="{{ $item->getLocalizedDescription() }}"
                        data-owner-name="{{ $item->getLocalizedOwnerName() }}"
                        data-phone="{{ $item->phone_number }}"
                        data-address="{{ $item->getLocalizedAddress() }}"
                        data-social-media-url="{{ $item->social_media_url }}"
                        data-images="{{ json_encode($item->product_images->count() > 0 
                            ? $item->product_images->map(function($image) use ($defaultImg) {
                                return $image->image_url ?: $defaultImg;
                            })->values()->toArray()
                            : [$defaultImg]) }}"
                        data-date="{{ $item->getLocalizedCreatedAt() }}"
                        class="w-full text-white hover:text-white/80 transition duration-200 ease-in-out font-medium flex items-center justify-between bg-transparent border-none cursor-pointer">
                        {{ $bottomActionLabel }}
                        <i class="fa-solid fa-arrow-right ml-1"></i>
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>

 