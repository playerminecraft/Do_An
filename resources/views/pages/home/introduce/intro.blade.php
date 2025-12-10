@if($intro_section)
<section class="introduction" style="padding-top: 150px; padding-bottom: 150px;">
    <div class="container">
        <div class="row introduction-wrapper g-4 align-items-center">

            {{-- IMAGE --}}
            <div class="col-md-6 introduction-img">
                <img src="{{ asset($intro_section->image) }}" 
                     alt="{{ $intro_section->title }}" 
                     class="w-100"
                     style="height: 300px; object-fit: cover; border-radius: 6px;" />
            </div>

            {{-- TEXT CONTENT --}}
            <div class="col-md-6 introduction-infor" style="padding-left: 20px;">
                <div class="introduction-header">

                    {{-- SUB TITLE --}}
                    <h2 class="introduction-header__sub fw-bold"
                        style="font-size: 20px; color: #115036; margin: 10px 0 25px 0; position: relative;">
                        <span>{{ $intro_section->sub_title }}</span>
                    </h2>

                    {{-- TITLE --}}
                    <h1 class="introduction-header__title fw-bold"
                        style="font-size: 36px; color: #501111ff; line-height: 1.25;">
                        {!! nl2br(e($intro_section->title)) !!}
                    </h1>

                    {{-- DESCRIPTION --}}
                    <p class="introduction-header__desc fw-bold"
                       style="color: #3d3d3d; font-size: 16px; line-height: 1.5; width: 95%; padding-right: 5%; margin-top: 15px;">
                        {{ $intro_section->desc_title }}
                    </p>
                </div>

                {{-- LIST --}}
                @php
                    $items = preg_split('/\r\n|[\r\n]/', $intro_section->content);
                @endphp

                <ul class="introduction-list list-group mt-4">
                    @foreach($items as $item)
                        @if(trim($item) !== "")
                        <li class="introduction-item list-group-item d-flex align-items-start border-0 ps-0"
                            style="font-size: 15px; line-height: 1.5; margin-bottom: 8px;">

                            <div class="introduction-item__svg flex-shrink-0 me-2" style="padding-right: 10px;">
                                <svg width="20" height="20" viewBox="0 0 22 22" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="11" cy="11" r="11" fill="#115036"/>
                                    <path d="M7.75 11L9.95 13.2L14.45 8.7" stroke="white" stroke-width="1.5"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <div class="introduction-item__text" style="padding-right: 8%;">{{ $item }}</div>
                        </li>
                        @endif
                    @endforeach
                </ul>

            </div>
        </div>
    </div>
</section>
@endif
