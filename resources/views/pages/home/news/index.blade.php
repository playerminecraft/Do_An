@if($articles->count())
<section class="articles-section py-5 bg-light">
    <div class="container my-5">

        {{-- Header --}}
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success" style="font-size: 32px;">TIN TỨC & BÀI VIẾT</h2>
            <p class="text-muted" style="font-size: 16px;">
                Cập nhật những thông tin mới nhất về sản phẩm và sức khỏe
            </p>
        </div>

        {{-- Tin tức nổi bật --}}
        <div class="py-5">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @foreach($articles->where('status', 'published')->take(4) as $article)
                <div class="col">
                    <a href="{{ route('articles.show', $article->id) }}" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm rounded overflow-hidden text-start">

                            <div style="height: 200px; overflow: hidden;">
                                <img src="{{ asset($article->thumbnail) }}"
                                    alt="{{ $article->title }}"
                                    class="w-100 h-100"
                                    style="object-fit: cover;">
                            </div>

                            <div class="card-body text-dark">
                                <h5 class="fw-bold mb-2" style="min-height: 48px; font-size: 16px;">
                                    {{ Str::limit($article->title, 60) }}
                                </h5>
                                <p class="text-muted small mb-3" style="min-height: 48px; font-size: 14px;">
                                    {!! Str::limit(strip_tags($article->content), 80) !!}
                                </p>
                                    @php
                                        $date = \Carbon\Carbon::parse($article->published_at);
                                        $time = $date->day . " tháng " . $date->month . ", " . $date->year;
                                    @endphp
                                <div class="text-muted small mb-2" style="font-size: 13px;">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    $time
                                </div>
                            </div>

                        </div>
                    </a>
                </div>
            @endforeach
            </div>
        </div>

    </div>
</section>
@endif
