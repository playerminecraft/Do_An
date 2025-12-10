@extends('pages.layouts.page')

@section('content')
<div class="container my-5">
    <div class="row">

        <!-- Sidebar lọc -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white py-2">
                    <h6 class="mb-0 fw-bold small"></h6>
                </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-2 small">Dịch vụ thuê kho</h6>

                        <p class="small mb-2">
                            Chúng tôi cung cấp dịch vụ thuê kho chất lượng cao, phù hợp cho doanh nghiệp vừa và nhỏ.
                            Kho bãi rộng rãi, an toàn, đầy đủ hệ thống camera giám sát và bảo vệ 24/7.
                        </p>

                        <p class="small mb-2">
                            Linh hoạt theo nhu cầu: thuê theo ngày, tuần hoặc tháng. Giá cả minh bạch, hợp lý,
                            hỗ trợ xuất – nhập hàng nhanh chóng.
                        </p>

                        <p class="small mb-0 fw-semibold">
                            Liên hệ để được tư vấn chi tiết và báo giá tốt nhất.
                        </p>
                    </div>

            </div>
        </div>

        <!-- Grid bài viết -->
        <div class="col-lg-9">
            <!-- Header với sắp xếp -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0 fw-bold text-dark text-start">
                                Dịch vụ thuê kho 
                                <span class="badge bg-success ms-2">{{ $articles->total() }}</span>
                            </h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <form action="{{ route('articles.filter') }}" method="GET" class="d-inline-block">
                                @foreach(request()->except('sort') as $key => $value)
                                    @if(is_array($value))
                                        @foreach($value as $v)
                                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach

                                <div class="input-group input-group-sm" style="width: 200px;">
                                    <select name="sort" class="form-select" onchange="this.form.submit()">
                                        <option value="">Sắp xếp theo</option>
                                        <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Mới nhất</option>
                                        <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Cũ nhất</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid bài viết 3 cột -->
            @if($articles->count() > 0)
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @foreach($articles as $article)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none text-dark">
                                <div class="ratio ratio-1x1 bg-light rounded-top">
                                    <img src="{{ asset($article->thumbnail) }}"
                                         class="card-img-top p-3 object-fit-contain"
                                         alt="{{ $article->title }}">
                                </div>
                                <div class="card-body text-center d-flex flex-column p-3">
                                    <h6 class="fw-bold mb-2">{{ Str::limit($article->title, 50) }}</h6>
                                    <div class="text-muted small mb-2">
                                        <i class="far fa-calendar-alt me-1 text-success"></i>
                                        {{ $article->created_at->format('d/m/Y') }}
                                    </div>
                                    <p class="text-muted small flex-grow-1">{!! Str::limit(strip_tags($article->content), 80) !!}</p>
                                    <a href="{{ route('articles.show', $article->id) }}" class="btn btn-success w-100 btn-sm mt-auto">Xem chi tiết</a>
                                </div>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-4 d-flex justify-content-center">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Không tìm thấy dịch vụ thuê kho nào</h5>
                            <p class="text-muted mb-4">Hãy thử điều chỉnh bộ lọc để tìm thấy nội dung phù hợp</p>
                            <a href="{{ request()->url() }}" class="btn btn-success">Xóa bộ lọc</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection
