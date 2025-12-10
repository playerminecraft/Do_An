<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!-- Sidebar Brand -->
  <div class="sidebar-brand">
    <a href="{{ url('/') }}" class="brand-link">
      <span class="brand-text fw-light"></span>
    </a>
  </div>

  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">       

        <!-- Trang chủ -->
        <li class="nav-item">
          <a href="{{ route('direct.dashboard') }}" class="nav-link">
            <i class="bi bi-house-door"></i>
            <p>Trang chủ</p>
          </a>
        </li>

        <!-- Quản lý đơn hàng -->
        @if(App\Http\Controllers\Decentralization::hasPermission('Quản lý hợp đồng thuê'))
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="bi bi-cart-check"></i>
            <p>
              Quản lý đơn hàng
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ route('orders.index') }}" class="nav-link">
                <p>Quản lý đơn hàng</p>
              </a>
            </li>
          </ul>
        </li>
        @endif

        <!-- Quản lý sản phẩm -->
        @if(App\Http\Controllers\Decentralization::hasPermission('Quản lý kho hàng'))
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="bi bi-box-seam"></i>
            <p>
              Quản lý sản phẩm
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="{{ route('products.index') }}" class="nav-link"><p>Quản lý sản phẩm</p></a></li>
            <li class="nav-item"><a href="{{ route('product_categories.index') }}" class="nav-link"><p>Quản lý danh mục sản phẩm</p></a></li>
            <li class="nav-item"><a href="{{ route('suppliers.index') }}" class="nav-link"><p>Quản lý nhà cung cấp</p></a></li>
            <li class="nav-item"><a href="{{ route('product_units.index') }}" class="nav-link"><p>Quản lý đơn vị sản phẩm</p></a></li>
          </ul>
        </li>
        @endif

        <!-- Quản lý website -->
        @if(App\Http\Controllers\Decentralization::hasPermission('Quản lý dịch vụ'))
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="bi bi-globe"></i>
            <p>
              Quản lý website
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="{{ route('articles.index') }}" class="nav-link"><p>Quản lý bài viết</p></a></li>
            <li class="nav-item"><a href="{{ route('article-categories.index') }}" class="nav-link"><p>Quản lý danh mục bài viết</p></a></li>
            <li class="nav-item"><a href="{{ route('tags.index') }}" class="nav-link"><p>Quản lý tags</p></a></li>
          </ul>
        </li>
        @endif

        <!-- Quản lý giao diện website -->
        @if(App\Http\Controllers\Decentralization::hasPermission('Quản lý thông tin công ty'))
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="bi bi-palette"></i>
            <p>
              Quản lý giao diện website
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="{{ route('pages.index') }}" class="nav-link"><p>Quản lý trang</p></a></li>
            <li class="nav-item"><a href="{{ route('banner.index') }}" class="nav-link"><p>Quản lý banner</p></a></li>
            <li class="nav-item"><a href="{{ route('company-info.index') }}" class="nav-link"><p>Quản lý liên hệ công ty</p></a></li>
            <li class="nav-item"><a href="{{ route('bank-accounts.index') }}" class="nav-link"><p>Quản lý tài khoản ngân hàng</p></a></li>
          </ul>
        </li>
        @endif

        <!-- Chăm sóc khách hàng -->
        @if(App\Http\Controllers\Decentralization::hasPermission('Xem phản hồi khách hàng'))
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="bi bi-chat-dots"></i>
            <p>
              Chăm sóc khách hàng
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
              <li class="nav-item">
                  <a href="{{ route('article_comments.index') }}" class="nav-link">
                      <p>Bình luận bài viết</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('product_comments.index') }}" class="nav-link">
                      <p>Bình luận sản phẩm</p>
                  </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('article_comments.warehouse') }}" class="nav-link">
                      <p>Liên hệ thuê kho</p>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('contact_comments.index') }}" class="nav-link">
                      <p>Liên hệ khác</p>
                  </a>
              </li>
          </ul>

        </li>
        @endif

        <!-- Quản lý người dùng -->
        @if(App\Http\Controllers\Decentralization::hasPermission('Quản lý người dùng') || App\Http\Controllers\Decentralization::hasPermission('Phân quyền'))
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="bi bi-people"></i>
            <p>
              Quản lý người dùng
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            @if(App\Http\Controllers\Decentralization::hasPermission('Quản lý người dùng'))
            <li class="nav-item"><a href="{{ route('users.index') }}" class="nav-link"><p>Quản lý tài khoản</p></a></li>
            <li class="nav-item"><a href="{{ route('user_types.index') }}" class="nav-link"><p>Quản lý chức danh</p></a></li>
            @endif
            @if(App\Http\Controllers\Decentralization::hasPermission('Phân quyền'))
            <li class="nav-item"><a href="{{ route('roles.index') }}" class="nav-link"><p>Phân quyền</p></a></li>
            @endif
          </ul>
        </li>
        @endif

      </ul>
    </nav>
  </div>
</aside>
