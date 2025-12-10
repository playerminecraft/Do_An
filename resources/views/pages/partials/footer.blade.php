<!--Start of Tawk.to Script-->
<footer class="bg-success text-white py-4 mt-5">
  <div class="container">
  @php
      $companyInfo = \App\Models\CompanyInfo::first();
  @endphp

    <div class="row">
        <!-- Cột 1 -->
        <div class="col-md-4">
            <h5>Về chúng tôi</h5>
            <p>Trang web cung cấp thông tin và dịch vụ chất lượng.</p>
        </div>

        <!-- Cột 2 -->
        <div class="col-md-4">
            <h5>Liên hệ</h5>
            <ul class="list-unstyled">
                <li>Email: {{ $companyInfo->email ?? 'contact@example.com' }}</li>
                <li>Điện thoại: {{ $companyInfo->phone ?? '0123 456 789' }}</li>
                <li>Địa chỉ: {{ $companyInfo->address ?? 'Hải Phòng, Việt Nam' }}</li>
            </ul>
        </div>

        <!-- Cột 3 -->
        <div class="col-md-4">
            <h5>Theo dõi chúng tôi</h5>
            <ul class="list-unstyled">
                @if($companyInfo->facebook_url)
                <li>
                    <a href="{{ $companyInfo->facebook_url }}" class="text-white text-decoration-none" target="_blank">
                        Facebook
                    </a>
                </li>
                @endif
                @if($companyInfo->zalo_url)
                <li>
                    <a href="{{ $companyInfo->zalo_url }}" class="text-white text-decoration-none" target="_blank">
                        Zalo
                    </a>
                </li>
                @endif
                @if($companyInfo->youtube_url)
                <li>
                    <a href="{{ $companyInfo->youtube_url }}" class="text-white text-decoration-none" target="_blank">
                        YouTube
                    </a>
                </li>
                @endif
                @if($companyInfo->tiktok_url)
                <li>
                    <a href="{{ $companyInfo->tiktok_url }}" class="text-white text-decoration-none" target="_blank">
                        TikTok
                    </a>
                </li>
                @endif
                @if($companyInfo->instagram_url)
                <li>
                    <a href="{{ $companyInfo->instagram_url }}" class="text-white text-decoration-none" target="_blank">
                        Instagram
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>


</footer>



<!--End of Tawk.to Script-->