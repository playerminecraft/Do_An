@extends('admin.layouts.admin')

@section('title')
    <title>Bài viết</title>
@endsection

@section('content')
<main class="app-main">

    <!-- App Content Header -->
    @include('admin.partials.content-header', ['name' => 'Trang chủ', 'key' => 'Quản lý bài viết'])

    <div class="app-content">
        <div class="container-fluid">

            <!-- Back Button -->
            <div class="mb-4">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-1"></i> Trở về
                </a>
            </div>

            <!-- Article Card -->
            <div class="card shadow-sm border-0 mx-auto" style="max-width: 900px;">
                @if($articles->thumbnail)
                    <img src="{{ asset($articles->thumbnail) }}" class="card-img-top rounded-top" alt="Thumbnail">
                @endif

                <div class="card-body">

                    <!-- Meta Info -->
                    <div class="mb-3 text-muted small d-flex flex-wrap gap-3 align-items-center">
                        <span><i class="bi bi-calendar"></i> {!! $time !!}</span>

                        @if($articles->category)
                            <span><i class="bi bi-bookmark"></i> {{ $articles->category->name }}</span>
                        @endif

                        @if(count($tags) > 0)
                            <span><i class="fa-solid fa-tag"></i>
                                @foreach ($tags as $index => $tag)
                                    <span class="badge bg-secondary">{{ $tag->name }}</span>
                                @endforeach
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h2 class="fw-bold mb-4">{{ $articles->title }}</h2>

                    <!-- Content -->
                    <div class="article-content mb-4">
                        {!! $articles->content !!}
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        @if ($articles->status === 'draft' || $articles->status === 'hidden')
                            <a href="{{ route('articles.publish', $articles->id) }}" 
                               class="btn btn-primary btn-sm">
                               <i class="bi bi-upload me-1"></i> Xuất bản
                            </a>
                        @elseif ($articles->status === 'published')
                            <a href="{{ route('articles.hidden', $articles->id) }}" 
                               class="btn btn-success btn-sm">
                               <i class="bi bi-eye-slash me-1"></i> Ẩn bài viết
                            </a>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </div>

</main>
@endsection
