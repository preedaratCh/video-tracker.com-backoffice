@props(['image_url' => '', 'name' => '', 'description' => ''])

@php
    $defaultImage = asset('images/no-image.png');
    $imageUrl = $image_url != '' ? $image_url : $defaultImage;
@endphp

<div
    style="margin: 20px; background-color: #fff; border-radius: 10px; box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.1); position: relative;">
    <div
        style="background-color: #C9B194;width: 100%;height: 100%;border-radius: 10px;position: absolute;top: 15px;left: 15px;z-index: -1;opacity: 0.1;">
    </div>
    <div style="animation: fade-in 0.6s ease-out forwards; opacity: 0;">
        <div>
            {{-- @if ($image_url)
                <div style="background-image: url('{{ $image_url }}'); background-size: cover; background-position: center; background-repeat: no-repeat; width: 100%; padding-top: 133.33%; border-radius: 10px;">
                </div>
            @else
                <div style="background-image: url('{{ $defaultImage }}'); background-size: cover; background-position: center; background-repeat: no-repeat; width: 100%; padding-top: 133.33%; border-radius: 10px;">
                </div>
            @endif --}}
            <div style="background-image: url('{{ $imageUrl }}'); background-size: cover; background-position: center; background-repeat: no-repeat; width: 100%; padding-top: 133.33%; border-radius: 10px;">
            </div>
            <div style="margin: 10px;">
                <p>{{ $name }}</h3>
                <p>{{ $description }}</p>
            </div>
        </div>
    </div>
</div>
