@extends('pages.layouts.page')

@section('content')
<div class="container my-5">
    <h1 class="fw-bold text-center mb-5">Giới thiệu công ty</h1>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        @foreach($articles as $article)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <img src="{{ asset($article->thumbnail) }}"
                     class="card-img-top"
                     alt="{{ $article->title }}"
                     style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-dark">{{ $article->title }}</h5>
                    <p class="card-text text-muted">{!! Str::limit(strip_tags($article->content), 100) !!}</p>
                    <a href="{{ route('articles.show', $article->id) }}"
                       class="btn btn-outline-success rounded-pill">
                        Xem chi tiết
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
