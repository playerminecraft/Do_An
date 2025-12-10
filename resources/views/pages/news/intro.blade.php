@extends('pages.layouts.page')

@section('content')
<div class="container my-5">

    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2 class="fw-bold">Giới thiệu công ty</h2>
            <form action="{{ route('articles.search') }}" method="GET" class="d-flex">
                <input type="text" name="query" class="form-control me-2" placeholder="Tìm kiếm tin tức...">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Featured Article --}}
    @if($articles->count())
    <div class="row mb-5">
        <div class="col-md-8">
            @php $featured = $articles->first(); @endphp
            <div class="card">
                <img src="{{ asset('storage/' . $featured->thumbnail) }}" class="card-img-top" alt="{{ $featured->title }}">
                <div class="card-body">
                    <h4 class="card-title">{{ $featured->title }}</h4>
                    <p class="card-text">{{ Str::limit(strip_tags($featured->content), 200) }}</p>
                    <a href="{{ route('articles.show', $featured->id) }}" class="btn btn-primary">Đọc tiếp</a>
                </div>
            </div>
        </div>

        {{-- Sidebar Articles --}}
        <div class="col-md-4">
            <h5 class="fw-bold mb-3">Tin nổi bật khác</h5>
            @foreach($articles->slice(1, 3) as $article)
            <div class="card mb-3">
                <div class="row g-0">
                    <div class="col-4">
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" class="img-fluid rounded-start" alt="{{ $article->title }}">
                    </div>
                    <div class="col-8">
                        <div class="card-body">
                            <h6 class="card-title">{{ $article->title }}</h6>
                            <p class="card-text small">{{ Str::limit(strip_tags($article->content), 80) }}</p>
                            <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none">Xem thêm</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- All Articles --}}
    <div class="row">
        @foreach($articles->slice(4) as $article)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ asset('storage/' . $article->thumbnail) }}" class="card-img-top" alt="{{ $article->title }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $article->title }}</h5>
                    <p class="card-text">{{ Str::limit(strip_tags($article->content), 100) }}</p>
                    <a href="{{ route('articles.show', $article->id) }}" class="btn btn-outline-primary">Xem chi tiết</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $articles->links() }}
    </div>

    {{-- Contact Form --}}
    <div class="row mt-5">
        <div class="col-12">
            <div class="border-top pt-4">
                <h5 class="fw-bold text-dark mb-4 text-start">Liên hệ với chúng tôi</h5>
                <form action="" method="POST" class="bg-light p-4 rounded">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">Họ và tên</label>
                            <input type="text" name="name" class="form-control" placeholder="Nhập họ tên của bạn" required>
                        </div>
                        <div class="col-md-6 text-start">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Nhập email của bạn" required>
                        </div>
                        <div class="col-12 text-start">
                            <label class="form-label fw-semibold">Số điện thoại</label>
                            <input type="tel" name="phone" class="form-control" placeholder="Nhập số điện thoại của bạn">
                        </div>
                        <div class="col-12 text-start">
                            <label class="form-label fw-semibold">Nội dung liên hệ</label>
                            <textarea name="detail" class="form-control" rows="4" placeholder="Nhập nội dung bạn muốn liên hệ..." required></textarea>
                        </div>
                        <div class="col-12 text-start">
                            <button type="submit" class="btn btn-success px-4 py-2">Gửi liên hệ</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
