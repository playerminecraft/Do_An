@extends('pages.layouts.page')

@section('content')
<div class="container my-5">

    {{-- Article Content --}}
    <div class="row justify-content-center">
        <div class="col-lg-10">
            {{-- Article Title --}}
            <h1 class="fw-bold text-dark mb-4">{{ $article->title }}</h1>

            {{-- Article Meta --}}
            <div class="d-flex flex-wrap align-items-center text-muted mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center me-4 mb-2">
                    <i class="far fa-calendar-alt me-2 text-success"></i>
                    <span>{{ $article->created_at->format('d/m/Y H:i') }}</span>
                </div>
                
                @if($article->category)
                <div class="d-flex align-items-center me-4 mb-2">
                    <i class="fas fa-folder me-2 text-success"></i>
                    <span>{{ $article->category->name }}</span>
                </div>
                @endif

                @if($article->tags && $article->tags->count() > 0)
                <div class="d-flex align-items-center me-4 mb-2">
                    <i class="fas fa-tags me-2 text-success"></i>
                    <div>
                        @foreach($article->tags as $tag)
                            <span class="badge bg-light text-dark border me-1">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

            {{-- Article Content --}}
            <div class="fs-5 lh-base text-dark mb-5 text-start">
                {!! $article->content !!}
            </div>


        </div>
    </div>

    <!-- ARTICLE COMMENT -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="border-top pt-4">
                <h5 class="fw-bold text-dark mb-4 text-start">Gửi phản hồi cho bài viết</h5>

                <form action="{{ route('article_comments.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="article_id" value="{{ $article->id }}">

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
                            <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại">
                        </div>

                        <div class="col-12 text-start">
                            <label class="form-label fw-semibold">Nhận xét về bài viết</label>
                            <textarea name="detail" class="form-control" rows="4" placeholder="Nhập nhận xét của bạn..." required></textarea>
                        </div>

                        <div class="col-12 text-start">
                            <button type="submit" class="btn btn-success px-4 py-2">Gửi nhận xét</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>


    {{-- Related Articles --}}
    @if($relatedArticles && $relatedArticles->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <div class="border-top pt-5">
                <h4 class="fw-bold text-dark mb-4">Bài viết liên quan</h4>
                <div class="row">
                    @foreach($relatedArticles as $related)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset($related->thumbnail) }}" 
                                 class="card-img-top" 
                                 alt="{{ $related->title }}"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title fw-semibold">{{ Str::limit($related->title, 60) }}</h6>
                                <p class="card-text text-muted small flex-grow-1">{!! Str::limit(strip_tags($article->content), 80) !!}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection