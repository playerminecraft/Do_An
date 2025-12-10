<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="keywords" content="tailwind,tailwindcss,tailwind css,css,starter template,free template,admin templates, admin template, admin dashboard, free tailwind templates, tailwind example">
    <link rel="stylesheet" href="{{ asset('admin/dist/styles.css') }}">
    <link rel="stylesheet" href=" {{ asset('admin/dist/all.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Document</title>
</head>
<body class="index">
        <!--Header Section Starts Here-->
         @include('pages.partials.header')
        <!--/Header-->
        <!--begin::App Main-->
                @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        @yield('content')
        <!--end::App Main-->

         <!--Footer-->
        @include('pages.partials.footer')
         <!--Footer-->
</body>
<script>
    <link rel="stylesheet" href="{{ asset('bootstrap/dist/js/bootstrap.min.js') }}">
</script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    function changeQty(id, change) {
        let span = document.getElementById("qty-" + id);
        let current = parseInt(span.innerText);

        let newValue = current + change;
        if (newValue < 1) newValue = 1; // để không bị âm

        span.innerText = newValue;
    }
</script>
<script>
$('#comment-form').on('submit', function(e){
    e.preventDefault(); // ngăn reload trang
    let form = $(this);
    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        success: function(response){
            // response.data là comment vừa gửi
            let commentHtml = `
                <div class="comment-item border p-2 mb-2">
                    <strong>${response.data.name}</strong> (<em>${response.data.email}</em>)
                    <p>${response.data.detail}</p>
                </div>
            `;
            $('#comment-list').prepend(commentHtml); // thêm lên đầu danh sách
            form[0].reset(); // reset form
        },
        error: function(xhr){
            alert('Đã có lỗi xảy ra: ' + xhr.responseJSON.error);
        }
    });
});
</script>
<script>
    var swiper = new Swiper(".bannerSwiper", {
        loop: true,
        autoplay: {
            delay: 3000,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
</script>
  <script>
    var swiper = new Swiper(".productSwiper", {
      navigation: {
        autoplay: false, 
        nextEl: ".product-swip-next ",
        prevEl: ".product-swip-prev ",
      },
    });
  </script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const codRadio = document.getElementById("cod");
    const bankingRadio = document.getElementById("banking");
    const bankInfo = document.getElementById("bank-info");

    codRadio.addEventListener("change", function () {
        if (codRadio.checked) {
            bankInfo.classList.remove("show");
        }
    });

    bankingRadio.addEventListener("change", function () {
        if (bankingRadio.checked) {
            bankInfo.classList.add("show");
        }
    });
});
</script>
</html>