<header style="position: fixed; z-index: 10; width: 100vw; top: 0; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    
    <!-- Header Top -->
<!-- Header Top -->
<div class="bg-success" style="height: 42px; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
    <div class="container-xl h-100">
        <div class="d-flex justify-content-between align-items-center h-100">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center gap-2 py-0" 
                       href="tel:{{ $companyInfo->phone ?? '+84968888888' }}" 
                       style="font-size: 14px; line-height: 16.8px;">
                        <i class="bi bi-telephone-fill" style="font-size: 16px;"></i>
                        <span>{{ $companyInfo->phone ?? '(+84) 0968 888 888' }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center gap-2 py-0" 
                       href="mailto:{{ $companyInfo->email ?? 'info@luongthucbacha.vn' }}" 
                       style="font-size: 14px; line-height: 16.8px;">
                        <i class="bi bi-envelope-fill" style="font-size: 16px;"></i>
                        <span>{{ $companyInfo->email ?? 'info@luongthucbacha.vn' }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

    <!-- Header Bottom -->
    <div class="bg-white shadow-sm" style="height: 100px; width: 100vw; padding: 2px; top: 42px;">
        <div class="container-xl h-100">
            <nav class="navbar navbar-expand-lg h-100 px-0">
                
                <!-- Logo -->
                <a class="navbar-brand me-4" href="#" style="width: 15%; position: relative; padding-top: 5%;">
                    <img src="https://vietfood.org.vn/wp-content/uploads/2020/06/hoi-vien-57.jpg" alt="Lương Thực Bắc Hà" 
                         style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; object-fit: contain;">
                </a>

                <!-- Mobile Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navbar Links -->
                <div class="collapse navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link text-success fw-semibold" href="/" style="font-size: 18px;">Trang chủ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-success fw-semibold" href="{{ route('direct.intro') }}" style="font-size: 18px;">Giới thiệu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-success fw-semibold" href="{{ route('direct.store') }}" style="font-size: 18px;">Sản phẩm</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-success fw-semibold" href="{{ route('direct.warehouse_service') }}" style="font-size: 18px;">Dịch vụ thuê kho</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-success fw-semibold" href="{{ route('direct.articles') }}" style="font-size: 18px;">Tin tức</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-success fw-semibold" href=" {{ route('direct.contact') }}" style="font-size: 18px;">Liên hệ</a>
                        </li>
                    </ul>

                    <!-- Search + Cart + Login -->
                    <div class="d-flex align-items-center">
                        <!-- Search button -->
                        <button class="btn border-0 me-3" type="button" data-bs-toggle="offcanvas" 
                                data-bs-target="#offcanvas-search" aria-controls="offcanvas-search">
                            <i class="bi bi-search text-success" style="font-size: 20px;"></i>
                        </button>

                        <!-- Cart -->
                        <a class="nav-link text-success fw-semibold me-3" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart-fill" style="font-size: 20px;"></i> Giỏ hàng
                        </a>
                        <a class="nav-link text-success fw-semibold me-3" href="{{ route('orders.search') }}">
                            <i class="bi bi-cart-fill" style="font-size: 20px;"></i> Đơn hàng 
                        </a>
                        <!-- Login -->
                        <a class="nav-link text-success fw-semibold" href="{{ route('user.login') }}">Đăng nhập</a>
                    </div>

                </div>
            </nav>
        </div>
    </div>
</header>



<!-- Padding-top cho body -->
<style>
    body {
        padding-top: 142px; /* Header Top 42px + Header Bottom 100px */
    }
</style>
