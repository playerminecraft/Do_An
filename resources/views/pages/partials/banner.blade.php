<banner class="banner">
    <div class="swiper mySwiper bannerSwiper">
        <div class="swiper-wrapper">
            @foreach($images as $image)
                <div class="swiper-slide">
                    <img src="{{ asset($image->image_url) }}" 
                         class="w-100" 
                         alt="{{ $image->caption ?? 'Banner' }}"
                         style="height: 600px; object-fit: cover;">
                </div>
            @endforeach
        </div>
    </div>
</banner>