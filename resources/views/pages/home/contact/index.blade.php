<!-- SECTION CONTACT -->
<section id="contact" class="user-contact py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="border-top pt-4">
                    <h5 class="fw-bold text-dark mb-4 text-start">Liên hệ ngay với chúng tôi</h5>

                        <form action="{{ route('contact_comments.store') }}" method="POST">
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
                                <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại">
                            </div>

                            <div class="col-12 text-start">
                                <label class="form-label fw-semibold">Nội dung yêu cầu</label>
                                <textarea name="detail" class="form-control" rows="4" placeholder="Nhập yêu cầu của bạn..." required></textarea>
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
</section>
