@extends('pages.layouts.page')

@section('content')
<div class="container my-5">
    <div class="row">

        <!-- Sidebar lọc -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white py-2">
                    <h6 class="mb-0 fw-bold small">Bộ lọc bài viết</h6>
                </div>
                <div class="card-body p-3">
                    <form action="{{ route('articles.filter') }}" method="GET" class="h-100 d-flex flex-column">

                        <!-- Lọc theo chuyên mục -->
                        <div class="mb-3">
                            <h6 class="fw-bold mb-2 small">Chuyên mục</h6>
                            <div class="overflow-auto" style="max-height: 200px;">
                                @php
                                    $selectedCategories = array_map('intval', array_filter(request()->get('categories', [])));
                                @endphp
                                @foreach($categories as $category)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                            id="category-{{ $category->id }}"
                                            {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="category-{{ $category->id }}">
                                            {{ $category->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Lọc theo tag -->
                        <div class="mb-3">
                            <h6 class="fw-bold mb-2 small">Tags</h6>
                            <div class="overflow-auto" style="max-height: 200px;">
                                @foreach($tags as $tag)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                            id="tag-{{ $tag->id }}"
                                            {{ in_array($tag->id, request()->get('tags', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="tag-{{ $tag->id }}">
                                            {{ $tag->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Nút áp dụng -->
                        <div class="d-grid gap-1">
                            <button type="submit" class="btn btn-success btn-sm py-1">
                                Áp dụng bộ lọc
                            </button>
                            <a href="{{ request()->url() }}" class="btn btn-outline-secondary btn-sm py-1">
                                Xóa bộ lọc
                            </a>
                        </div>
                    </form>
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
                                Bài viết 
                                <span class="badge bg-success ms-2">
                                    {{
                                        $articles->reject(function($article) {
                                            // Loại bỏ các bài thuộc 2 danh mục này
                                            return in_array($article->category->name, ['Dịch vụ thuê kho', 'Giới thiệu công ty']);
                                        })
                                        ->filter(function($article) {
                                            // Chỉ giữ lại các bài có status = published
                                            return $article->status === 'published';
                                        })
                                        ->count()
                                    }}
                                </span>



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
                    @foreach($articles->where('status', 'published') as $article)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none text-dark">

                                    <div class="position-relative overflow-hidden bg-light rounded-top">
                                        <div class="ratio ratio-1x1">
                                            <img src="{{ asset($article->thumbnail) }}"
                                                class="card-img-top p-3 object-fit-contain"
                                                alt="{{ $article->title }}">
                                        </div>
                                    </div>

                                    <div class="card-body text-center d-flex flex-column p-3">
                                        <h6 class="card-title mb-2 fw-bold">
                                            {{ Str::limit($article->title, 50) }}
                                        </h6>

                                        <div class="mb-2 text-muted small">
                                            <i class="far fa-calendar-alt me-1 text-success"></i>
                                            {{ optional($article->published_at)->format('d/m/Y') ?? '' }}
                                        </div>

                                        <p class="card-text text-muted small flex-grow-1">
                                            {!! Str::limit(strip_tags($article->content), 80) !!}
                                        </p>

                                    </div>

                                </a>
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    <div class="d-flex justify-content-center">
                        {{ $articles->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Không tìm thấy bài viết nào</h5>
                            <p class="text-muted mb-4">Hãy thử điều chỉnh bộ lọc để tìm thấy nội dung phù hợp</p>
                            <a href="{{ request()->url() }}" class="btn btn-success">
                                Xóa bộ lọc
                            </a>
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
