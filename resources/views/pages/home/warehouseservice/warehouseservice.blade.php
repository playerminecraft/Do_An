@if($warehouse_section)
<section class="warehouse-section py-5 bg-white">
    <div class="container">

        <!-- Header -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark mb-3" 
                style="font-size: 32px;">
                {{ $warehouse_section->title }}
            </h2>

            @if($warehouse_section->sub_title)
                <p class="text-muted" 
                   style="font-size: 16px;">
                    {{ $warehouse_section->sub_title }}
                </p>
            @endif
        </div>

        <!-- Two Column Layout -->
        <div class="row align-items-center g-5">
            
            <!-- Text Content - Left -->
            <div class="col-lg-6">
                <div class="pe-lg-4">

                    @if($warehouse_section->desc_title)
                        <h3 class="fw-bold text-dark mb-3"
                            style="font-size: 22px;">
                            {{ $warehouse_section->desc_title }}
                        </h3>
                    @endif
                    
                    <div class="content-text lh-lg text-muted"
                         style="font-size: 15px; line-height: 1.7;">
                        {!! $warehouse_section->content !!}
                    </div>
                    
                    <!-- CTA Buttons -->
                    <div class="mt-4 pt-3">
                        <a href="{{ route('direct.warehouse_service') }}" 
                            class="btn text-white fw-bold me-3 px-4 py-2 rounded-pill border-0"
                            style="background: rgb(25, 135, 84); font-size: 15px;">
                                <i class="fas fa-info-circle me-2"></i>Tìm hiểu thêm
                        </a>


                        <a href="{{ route('direct.contact') }}" 
                            class="btn btn-outline-secondary px-4 py-2 rounded-pill" 
                            style="font-size: 15px;">
                            <i class="fas fa-phone me-2"></i>Liên hệ ngay
                        </a>

                    </div>

                </div>
            </div>

            <!-- Image - Right -->
            <div class="col-lg-6">
                <div class="position-relative text-center">
                    <img src="{{ asset($warehouse_section->image) }}" 
                         alt="{{ $warehouse_section->title }}" 
                         class="img-fluid rounded-3 shadow-lg"
                         style="max-width: 450px; max-height: 350px; width: 100%; height: auto; object-fit: cover;">
                    
                    <div class="position-absolute top-0 start-50 translate-middle-x w-75 h-100 rounded-3" 
                         style="background: linear-gradient(135deg, rgba(25, 135, 84, 0.1) 0%, transparent 50%); 
                                z-index: 1; pointer-events: none;">
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endif
