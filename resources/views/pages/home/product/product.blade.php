<section class="products-section py-5">
    <div class="container">

        <!-- Tiêu đề sản phẩm nổi bật -->
        <div class="text-center mb-5">
            <h2 class="h2 fw-bold text-success">
                Sản phẩm nổi bật
            </h2>
        </div>

        <!-- Grid sản phẩm -->
        <div class="swiper mySwiper productSwiper">
            <div class="swiper-wrapper">

            @foreach($products->where('status', 'visible')->chunk(4) as $chunk)
                <div class="swiper-slide">

                    <!-- Grid sản phẩm 4 cái trong 1 slide -->
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

                        @foreach($chunk as $product)
                        <div class="col">
                            <a href="{{ route('pages.products.show', $product->id) }}" class="text-decoration-none text-center">
                                <div class="card h-100 border p-3 rounded shadow-sm">

                                    <!-- Hình sản phẩm -->
                                    <div class="position-relative overflow-hidden bg-light mb-3 rounded"
                                        style="background: url({{ asset('assets/images/sell/sell-img-background.png') }}) center/cover no-repeat; padding-top: 100%;">
                                        <img src="{{ asset($product->image_url) }}"
                                            class="position-absolute top-0 start-0 w-100 h-100 object-fit-contain p-3"
                                            alt="{{ $product->product_name }}">
                                    </div>

                                    <!-- Tên sản phẩm -->
                                    <h5 class="card-title mb-2 text-success">
                                        {{ $product->product_name }}
                                    </h5>

                                    <!-- Giá sản phẩm -->
                                    <div class="mb-3">
                                        <div class="fw-bold fs-6 text-success">
                                            {{ number_format($product->price) }} đ / {{ $product->unit->symbol ?? '' }}
                                        </div>
                                    </div>

                                    <!-- Nút thêm vào giỏ hàng -->
                                    <form action="{{ route('cart.add') }}" method="POST" class="d-inline-block">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="price" value="{{ $product->retail_price_unit }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill">
                                            Thêm vào giỏ hàng
                                        </button>
                                    </form>

                                </div>
                            </a>
                        </div>
                        @endforeach

                    </div>

                </div>
            @endforeach


            </div>

            <!-- Nút điều hướng -->
            <div class="product-swip-next swiper-button-next"></div>
            <div class="product-swip-prev swiper-button-prev"></div>
        </div>



        <!-- Nút xem cửa hàng -->
        <div class="text-center mt-5 pt-3">
            <a href="{{ route('direct.store') }}" class="btn btn-lg text-white fw-bold py-3 px-5 rounded-pill border-0"
                style="background: rgb(25, 135, 84);">
                <i class="fas fa-store me-2"></i>
                XEM CỬA HÀNG
            </a>
        </div>

    </div>
</section>
