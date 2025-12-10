<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\DB; 

Route::get('/admin/home', [ReportController::class, 'index'])->name('admin.home');

Route::prefix('/')->group(function () {
    Route::get('/', [
        'as' => 'homepages.index',
        'uses' => 'App\Http\Controllers\HomePagesController@show',
    ]);
});


Route::prefix('direct')->group(function () {
    Route::get('/store', [
        'as' => 'direct.store',
        'uses' => 'App\Http\Controllers\DirectController@store',
    ]);
    Route::get('/articles', [
        'as' => 'direct.articles',
        'uses' => 'App\Http\Controllers\DirectController@articles',
    ]);
    Route::get('/warehouse_service', [
        'as' => 'direct.warehouse_service',
        'uses' => 'App\Http\Controllers\DirectController@warehouse_service',
    ]);

    Route::get('/contact', [
        'as' => 'direct.contact',
        'uses' => 'App\Http\Controllers\DirectController@contact',
    ]);

    Route::get('/intro', [
        'as' => 'direct.intro',
        'uses' => 'App\Http\Controllers\DirectController@intro',
    ]);
    
    Route::get('/dashboard', [
        'as' => 'direct.dashboard',
        'uses' => 'App\Http\Controllers\DirectController@dashboard',
    ]);
});


Route::get('/login', [UserController::class, 'showLogin'])->name('login.page');
Route::post('/login', [UserController::class, 'login'])->name('user.login');

// --------------------------------Trang Admin----------------------------------

Route::prefix('articles')->group(function () {
    Route::get('/', [
        'as' => 'articles.index',
        'uses' => 'App\Http\Controllers\ArticlesController@index',
    ]);

    Route::get('/create', [
        'as' => 'articles.create',
        'uses' => 'App\Http\Controllers\ArticlesController@create',
    ]);
    Route::post('/store', [
        'as' => 'articles.store',
        'uses' => 'App\Http\Controllers\ArticlesController@store',
    ]);
    Route::get('/detail/{id}', [
        'as' => 'articles.detail',
        'uses' => 'App\Http\Controllers\ArticlesController@detail',
    ]);
    Route::get('/edit/{id}', [
        'as' => 'articles.edit',
        'uses' => 'App\Http\Controllers\ArticlesController@edit',
    ]);
    Route::put('/update/{id}', [
        'as' => 'articles.update',
        'uses' => 'App\Http\Controllers\ArticlesController@update',
    ]);
    Route::get('/delete/{id}', [
        'as' => 'articles.delete',
        'uses' => 'App\Http\Controllers\ArticlesController@delete',
    ]);
    Route::get('/publish/{id}', [
        'as' => 'articles.publish',
        'uses' => 'App\Http\Controllers\ArticlesController@publish',
    ]);
    Route::get('/hidden/{id}', [
        'as' => 'articles.hidden',
        'uses' => 'App\Http\Controllers\ArticlesController@hidden',
    ]);

    Route::get('/show/{id}', [
        'as' => 'articles.show',
        'uses' => 'App\Http\Controllers\ArticlesController@show',
    ]);
    Route::get('/search', [
        'as' => 'articles.search',
        'uses' => 'App\Http\Controllers\ArticlesController@search',
    ]);
    Route::get('/filter', [
        'uses' => 'App\Http\Controllers\ArticlesController@filter',
        'as'   => 'articles.filter'
    ]);
});

// Danh muc bai viet
Route::prefix('article-categories')->group(function () {
    Route::get('/', [
        'as' => 'article-categories.index',
        'uses' => 'App\Http\Controllers\ArticleCategoryController@index',
    ]);
    Route::get('/create', [
        'as' => 'article-categories.create',
        'uses' => 'App\Http\Controllers\ArticleCategoryController@create',
    ]);
        Route::post('/store', [
        'as' => 'article-categories.store',
        'uses' => 'App\Http\Controllers\ArticleCategoryController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'article-categories.edit',
        'uses' => 'App\Http\Controllers\ArticleCategoryController@edit',
    ]);
         Route::post('/update/{id}', [
        'as' => 'article-categories.update',
        'uses' => 'App\Http\Controllers\ArticleCategoryController@update',
    ]);
        Route::get('/delete/{id}', [
        'as' => 'article-categories.delete',
        'uses' => 'App\Http\Controllers\ArticleCategoryController@delete',
    ]);
});


// Tags
Route::prefix('tags')->group(function () {
    Route::get('/', [
        'as' => 'tags.index',
        'uses' => 'App\Http\Controllers\TagsController@index',
    ]);
    Route::get('/create', [
        'as' => 'tags.create',
        'uses' => 'App\Http\Controllers\TagsController@create',
    ]);
        Route::post('/store', [
        'as' => 'tags.store',
        'uses' => 'App\Http\Controllers\TagsController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'tags.edit',
        'uses' => 'App\Http\Controllers\TagsController@edit',
    ]);
         Route::post('/update/{id}', [
        'as' => 'tags.update',
        'uses' => 'App\Http\Controllers\TagsController@update',
    ]);
        Route::get('/delete/{id}', [
        'as' => 'tags.delete',
        'uses' => 'App\Http\Controllers\TagsController@delete',
    ]);
});

// San pham
Route::prefix('products')->group(function () {
    Route::get('/', [
        'as' => 'products.index',
        'uses' => 'App\Http\Controllers\ProductsController@index',
    ]);
    Route::get('/create', [
        'as' => 'products.create',
        'uses' => 'App\Http\Controllers\ProductsController@create',
    ]);
        Route::post('/store', [
        'as' => 'products.store',
        'uses' => 'App\Http\Controllers\ProductsController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'products.edit',
        'uses' => 'App\Http\Controllers\ProductsController@edit',
    ]);
    Route::put('/update/{id}', [
        'as' => 'products.update',
        'uses' => 'App\Http\Controllers\ProductsController@update',
    ]);

        Route::get('/delete/{id}', [
        'as' => 'products.delete',
        'uses' => 'App\Http\Controllers\ProductsController@delete',
    ]);
    Route::get('/detail/{id}', [
        'as' => 'products.detail',
        'uses' => 'App\Http\Controllers\ProductsController@detail',
    ]);

    Route::get('/show/{id}', [
        'as' => 'products.show',
        'uses' => 'App\Http\Controllers\ProductsController@show',
    ]);

    Route::get('/hide/{id}', [
        'as' => 'products.hide',
        'uses' => 'App\Http\Controllers\ProductsController@hide',
    ]);
    Route::get('/filter', [
        'uses' => 'App\Http\Controllers\ProductsController@filter',
        'as'   => 'products.filter'
    ]);

});

// Nha cung cap
Route::prefix('suppliers')->group(function () {
    Route::get('/', [
        'as' => 'suppliers.index',
        'uses' => 'App\Http\Controllers\SuppliersController@index',
    ]);
    Route::get('/create', [
        'as' => 'suppliers.create',
        'uses' => 'App\Http\Controllers\SuppliersController@create',
    ]);
        Route::post('/store', [
        'as' => 'suppliers.store',
        'uses' => 'App\Http\Controllers\SuppliersController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'suppliers.edit',
        'uses' => 'App\Http\Controllers\SuppliersController@edit',
    ]);
         Route::put('/update/{id}', [
        'as' => 'suppliers.update',
        'uses' => 'App\Http\Controllers\SuppliersController@update',
    ]);
        Route::get('/delete/{id}', [
        'as' => 'suppliers.delete',
        'uses' => 'App\Http\Controllers\SuppliersController@delete',
    ]);
        Route::get('/detail/{id}', [
        'as' => 'suppliers.detail',
        'uses' => 'App\Http\Controllers\SuppliersController@detail',
    ]);
});

// Don vi tinh
Route::prefix('product_units')->group(function () {
    Route::get('/', [
        'as' => 'product_units.index',
        'uses' => 'App\Http\Controllers\ProductUnitController@index',
    ]);
    Route::get('/create', [
        'as' => 'product_units.create',
        'uses' => 'App\Http\Controllers\ProductUnitController@create',
    ]);
        Route::post('/store', [
        'as' => 'product_units.store',
        'uses' => 'App\Http\Controllers\ProductUnitController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'product_units.edit',
        'uses' => 'App\Http\Controllers\ProductUnitController@edit',
    ]);
    Route::put('/update/{id}', [
        'as' => 'product_units.update',
        'uses' => 'App\Http\Controllers\ProductUnitController@update',
    ]);

        Route::get('/delete/{id}', [
        'as' => 'product_units.delete',
        'uses' => 'App\Http\Controllers\ProductUnitController@delete',
    ]);
        Route::get('/detail/{id}', [
        'as' => 'product_units.detail',
        'uses' => 'App\Http\Controllers\ProductUnitController@detail',
    ]);
});

// Danh muc san pham
Route::prefix('product_categories')->group(function () {
    Route::get('/', [
        'as' => 'product_categories.index',
        'uses' => 'App\Http\Controllers\ProductCategoryController@index',
    ]);
    Route::get('/create', [
        'as' => 'product_categories.create',
        'uses' => 'App\Http\Controllers\ProductCategoryController@create',
    ]);
        Route::post('/store', [
        'as' => 'product_categories.store',
        'uses' => 'App\Http\Controllers\ProductCategoryController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'product_categories.edit',
        'uses' => 'App\Http\Controllers\ProductCategoryController@edit',
    ]);
    Route::put('/update/{id}', [
        'as' => 'product_categories.update',
        'uses' => 'App\Http\Controllers\ProductCategoryController@update',
    ]);

        Route::get('/delete/{id}', [
        'as' => 'product_categories.delete',
        'uses' => 'App\Http\Controllers\ProductCategoryController@delete',
    ]);
        Route::get('/detail/{id}', [
        'as' => 'product_categories.detail',
        'uses' => 'App\Http\Controllers\ProductCategoryController@detail',
    ]);
});



// Kho
Route::prefix('warehouses')->group(function () {
    Route::get('/', [
        'as' => 'warehouses.index',
        'uses' => 'App\Http\Controllers\WarehouseController@index',
    ]);
    Route::get('/create', [
        'as' => 'warehouses.create',
        'uses' => 'App\Http\Controllers\WarehouseController@create',
    ]);
        Route::post('/store', [
        'as' => 'warehouses.store',
        'uses' => 'App\Http\Controllers\WarehouseController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'warehouses.edit',
        'uses' => 'App\Http\Controllers\WarehouseController@edit',
    ]);
    Route::put('/update/{id}', [
        'as' => 'warehouses.update',
        'uses' => 'App\Http\Controllers\WarehouseController@update',
    ]);

        Route::get('/delete/{id}', [
        'as' => 'warehouses.delete',
        'uses' => 'App\Http\Controllers\WarehouseController@delete',
    ]);
        Route::get('/detail/{id}', [
        'as' => 'warehouses.detail',
        'uses' => 'App\Http\Controllers\WarehouseController@detail',
    ]);
});

// Loai kho
Route::prefix('warehouse_categories')->group(function () {
    Route::get('/', [
        'as' => 'warehouse_categories.index',
        'uses' => 'App\Http\Controllers\WarehouseCategoriesController@index',
    ]);
    Route::get('/create', [
        'as' => 'warehouse_categories.create',
        'uses' => 'App\Http\Controllers\WarehouseCategoriesController@create',
    ]);
        Route::post('/store', [
        'as' => 'warehouse_categories.store',
        'uses' => 'App\Http\Controllers\WarehouseCategoriesController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'warehouse_categories.edit',
        'uses' => 'App\Http\Controllers\WarehouseCategoriesController@edit',
    ]);
    Route::put('/update/{id}', [
        'as' => 'warehouse_categories.update',
        'uses' => 'App\Http\Controllers\WarehouseCategoriesController@update',
    ]);

        Route::get('/delete/{id}', [
        'as' => 'warehouse_categories.delete',
        'uses' => 'App\Http\Controllers\WarehouseCategoriesController@delete',
    ]);
        Route::get('/detail/{id}', [
        'as' => 'warehouse_categories.detail',
        'uses' => 'App\Http\Controllers\WarehouseCategoriesController@detail',
    ]);
});

// Trang thai kho
Route::prefix('warehouse_statuses')->group(function () {
    Route::get('/', [
        'as' => 'warehouse_statuses.index',
        'uses' => 'App\Http\Controllers\WarehouseStatusController@index',
    ]);
    Route::get('/create', [
        'as' => 'warehouse_statuses.create',
        'uses' => 'App\Http\Controllers\WarehouseStatusController@create',
    ]);
        Route::post('/store', [
        'as' => 'warehouse_statuses.store',
        'uses' => 'App\Http\Controllers\WarehouseStatusController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'warehouse_statuses.edit',
        'uses' => 'App\Http\Controllers\WarehouseStatusController@edit',
    ]);
    Route::put('/update/{id}', [
        'as' => 'warehouse_statuses.update',
        'uses' => 'App\Http\Controllers\WarehouseStatusController@update',
    ]);

        Route::get('/delete/{id}', [
        'as' => 'warehouse_statuses.delete',
        'uses' => 'App\Http\Controllers\WarehouseStatusController@delete',
    ]);
        Route::get('/detail/{id}', [
        'as' => 'warehouse_statuses.detail',
        'uses' => 'App\Http\Controllers\WarehouseStatusController@detail',
    ]);
});

// Giao dien trang
Route::prefix('pages')->group(function () {
    Route::get('/', [
        'as' => 'pages.index',
        'uses' => 'App\Http\Controllers\PagesController@index',
    ]);
    Route::get('/create', [
        'as' => 'pages.create',
        'uses' => 'App\Http\Controllers\PagesController@create',
    ]);
        Route::post('/store', [
        'as' => 'pages.store',
        'uses' => 'App\Http\Controllers\PagesController@store',
    ]);
        Route::get('/edit/{id}', [
        'as' => 'pages.edit',
        'uses' => 'App\Http\Controllers\PagesController@edit',
    ]);
         Route::post('/update/{id}', [
        'as' => 'pages.update',
        'uses' => 'App\Http\Controllers\PagesController@update',
    ]);
        Route::get('/delete/{id}', [
        'as' => 'pages.delete',
        'uses' => 'App\Http\Controllers\PagesController@delete',
    ]);
});


Route::prefix('sections')->group(function () {
    Route::post('/store', [
        'as' => 'sections.store',
        'uses' => 'App\Http\Controllers\SectionsController@store',
    ]);

    Route::get('/show/{id}', [
        'as' => 'sections.show',
        'uses' => 'App\Http\Controllers\SectionsController@show',
    ]);

    Route::get('/edit/{page_id}/{section_id}', [
        'as' => 'sections.edit',
        'uses' => 'App\Http\Controllers\SectionsController@edit',
    ]);

    Route::put('/update/{page_id}/{section_id}', [
        'as' => 'sections.update',
        'uses' => 'App\Http\Controllers\SectionsController@update',
    ]);


    Route::get('/delete/{id}', [
        'as' => 'sections.delete',
        'uses' => 'App\Http\Controllers\SectionsController@delete',
    ]);
});

Route::group(['prefix' => 'orders'], function () { 

    Route::get('/', [
        'as' => 'orders.index',
        'uses' => 'App\Http\Controllers\OrderController@index', 
    ]); 

     Route::get('/search', [ 
        'as' => 'orders.search', 
        'uses' => 'App\Http\Controllers\OrderController@search', 
    ]); 
      Route::get('/create', [
        'as' => 'orders.create', 
        'uses' => 'App\Http\Controllers\OrderController@create', 
    ]); 
      Route::post('/store', [ 
        'as' => 'orders.store', 
        'uses' => 'App\Http\Controllers\OrderController@store', 
    ]); 
       Route::get('/show/{id}', [ 
        'as' => 'orders.show', 
        'uses' => 'App\Http\Controllers\OrderController@show', 
    ]);
       Route::get('/details/{id}', [ 
        'as' => 'orders.details', 
        'uses' => 'App\Http\Controllers\OrderController@details',
     ]); 

    Route::delete('/{id}/cancel', [ 
        'as' => 'orders.cancel',
        'uses' => 'App\Http\Controllers\OrderController@cancel', 
    ]); 

    Route::get('/lookup', [
        'as'   => 'orders.lookup',
        'uses' => 'App\Http\Controllers\OrderController@lookup',
    ]);

    Route::patch('/orders/{id}/confirm', [
        'uses' => 'App\Http\Controllers\OrderController@confirm',
        'as'   => 'orders.confirm',
    ]);

    Route::get('/edit/{id}', [
        'as' => 'orders.edit',
        'uses' => 'App\Http\Controllers\OrderController@edit',
    ]);

    Route::put('/update/{id}', [
        'as' => 'orders.update',
        'uses' => 'App\Http\Controllers\OrderController@update',
    ]);

});


Route::group(['prefix' => 'pages/products'], function () {
    // Danh sách sản phẩm cho khách hàng
    Route::get('/', [
        'as'   => 'pages.products.index',
        'uses' => 'App\Http\Controllers\ProductPageController@index',
    ]);

    // Chi tiết sản phẩm cho khách hàng
    Route::get('/{id}', [
        'as'   => 'pages.products.show',
        'uses' => 'App\Http\Controllers\ProductPageController@show',
    ]);
});



Route::prefix('cart')->group(function () {

    Route::get('/', [
        'as'   => 'cart.index',
        'uses' => 'App\Http\Controllers\CartController@index'
    ]);

    Route::post('/add', [
        'as'   => 'cart.add',
        'uses' => 'App\Http\Controllers\CartController@add'
    ]);

    Route::post('/update/{id}', [
        'as'   => 'cart.update',
        'uses' => 'App\Http\Controllers\CartController@update'
    ]);

    Route::delete('/remove/{id}', [
        'as'   => 'cart.remove',
        'uses' => 'App\Http\Controllers\CartController@remove'
    ]);

});

// Banner
Route::prefix('banner')->group(function () {

    // Danh sách banner
    Route::get('/', [
        'as'   => 'banner.index',
        'uses' => 'App\Http\Controllers\BannerController@index',
    ]);

    // Form tạo banner
    Route::get('/create', [
        'as'   => 'banner.create',
        'uses' => 'App\Http\Controllers\BannerController@create',
    ]);

    // Lưu banner
    Route::post('/store', [
        'as'   => 'banner.store',
        'uses' => 'App\Http\Controllers\BannerController@store',
    ]);

    // Form sửa banner
    Route::get('/edit/{id}', [
        'as'   => 'banner.edit',
        'uses' => 'App\Http\Controllers\BannerController@edit',
    ]);

    // Cập nhật banner
    Route::put('/update/{id}', [
        'as'   => 'banner.update',
        'uses' => 'App\Http\Controllers\BannerController@update',
    ]);

    // Xóa banner
    Route::delete('/delete/{id}', [
        'as'   => 'banner.destroy',
        'uses' => 'App\Http\Controllers\BannerController@destroy',
    ]);

    // Quản lý ảnh banner
    Route::get('/{bannerId}/images', [
        'as'   => 'banner.images.index',
        'uses' => 'App\Http\Controllers\BannerController@imagesIndex',
    ]);

    Route::get('/{bannerId}/images/create', [
        'as'   => 'banner.images.create',
        'uses' => 'App\Http\Controllers\BannerController@imagesCreate',
    ]);

    Route::post('/{bannerId}/images/store', [
        'as'   => 'banner.images.store',
        'uses' => 'App\Http\Controllers\BannerController@imagesStore',
    ]);

    Route::get('/images/edit/{imageId}', [
        'as'   => 'banner.images.edit',
        'uses' => 'App\Http\Controllers\BannerController@imagesEdit',
    ]);

    Route::put('/images/update/{imageId}', [
        'as'   => 'banner.images.update',
        'uses' => 'App\Http\Controllers\BannerController@imagesUpdate',
    ]);

    Route::delete('/images/delete/{imageId}', [
        'as'   => 'banner.images.destroy',
        'uses' => 'App\Http\Controllers\BannerController@imagesDestroy',
    ]);
});

// Company Info
Route::prefix('company-info')->group(function () {

    // Danh sách thông tin công ty (index)
    Route::get('/', [
        'as'   => 'company-info.index',
        'uses' => 'App\Http\Controllers\CompanyInfoController@index',
    ]);

    // Form tạo thông tin công ty
    Route::get('/create', [
        'as'   => 'company-info.create',
        'uses' => 'App\Http\Controllers\CompanyInfoController@create',
    ]);

    // Lưu thông tin công ty
    Route::post('/store', [
        'as'   => 'company-info.store',
        'uses' => 'App\Http\Controllers\CompanyInfoController@store',
    ]);

    // Form chỉnh sửa thông tin công ty
    Route::get('/edit', [
        'as'   => 'company-info.edit',
        'uses' => 'App\Http\Controllers\CompanyInfoController@edit',
    ]);

    // Cập nhật thông tin công ty
    Route::put('/update', [
        'as'   => 'company-info.update',
        'uses' => 'App\Http\Controllers\CompanyInfoController@update',
    ]);

    // Xóa thông tin công ty
    Route::delete('/destroy', [
        'as'   => 'company-info.destroy',
        'uses' => 'App\Http\Controllers\CompanyInfoController@destroy',
    ]);

    // Hiển thị chi tiết thông tin công ty
    Route::get('/show', [
        'as'   => 'company-info.show',
        'uses' => 'App\Http\Controllers\CompanyInfoController@show',
    ]);
});

Route::prefix('user-types')->group(function () {
    // Danh sách loại người dùng
    Route::get('/', [
        'uses' => 'App\Http\Controllers\UserController@userTypesIndex',
        'as'   => 'user_types.index'
    ]);

    // Form thêm mới loại người dùng
    Route::get('/create', [
        'uses' => 'App\Http\Controllers\UserController@userTypesCreate',
        'as'   => 'user_types.create'
    ]);

    // Lưu loại người dùng mới
    Route::post('/', [
        'uses' => 'App\Http\Controllers\UserController@userTypesStore',
        'as'   => 'user_types.store'
    ]);

    // Form sửa loại người dùng
    Route::get('/{id}/edit', [
        'uses' => 'App\Http\Controllers\UserController@userTypesEdit',
        'as'   => 'user_types.edit'
    ]);

    // Cập nhật loại người dùng
    Route::put('/{id}', [
        'uses' => 'App\Http\Controllers\UserController@userTypesUpdate',
        'as'   => 'user_types.update'
    ]);

    // Xóa loại người dùng
    Route::delete('/{id}', [
        'uses' => 'App\Http\Controllers\UserController@userTypesDestroy',
        'as'   => 'user_types.destroy'
    ]);
});


Route::prefix('users')->group(function () {
    // Danh sách người dùng
    Route::get('/', [
        'uses' => 'App\Http\Controllers\UserController@usersIndex',
        'as'   => 'users.index'
    ]);

    // Form thêm mới người dùng
    Route::get('/create', [
        'uses' => 'App\Http\Controllers\UserController@usersCreate',
        'as'   => 'users.create'
    ]);

    // Lưu người dùng mới
    Route::post('/', [
        'uses' => 'App\Http\Controllers\UserController@usersStore',
        'as'   => 'users.store'
    ]);

    // Form sửa người dùng
    Route::get('/{id}/edit', [
        'uses' => 'App\Http\Controllers\UserController@usersEdit',
        'as'   => 'users.edit'
    ]);

    // Cập nhật người dùng
    Route::put('/{id}', [
        'uses' => 'App\Http\Controllers\UserController@usersUpdate',
        'as'   => 'users.update'
    ]);

    // Xóa người dùng
    Route::delete('/{id}', [
        'uses' => 'App\Http\Controllers\UserController@usersDestroy',
        'as'   => 'users.destroy'
    ]);
});

Route::prefix('roles')->group(function () {
    Route::get('/', [
        'uses' => 'App\Http\Controllers\UserController@rolesList',
        'as'   => 'roles.index'
    ]);

    Route::get('/create', [
        'uses' => 'App\Http\Controllers\UserController@rolesCreateForm',
        'as'   => 'roles.create'
    ]);

    Route::post('/', [
        'uses' => 'App\Http\Controllers\UserController@rolesStoreData',
        'as'   => 'roles.store'
    ]);

    Route::get('/{id}/edit', [
        'uses' => 'App\Http\Controllers\UserController@rolesEditForm',
        'as'   => 'roles.edit'
    ]);

    Route::put('/{id}', [
        'uses' => 'App\Http\Controllers\UserController@rolesUpdateData',
        'as'   => 'roles.update'
    ]);

    Route::delete('/{id}', [
        'uses' => 'App\Http\Controllers\UserController@rolesRemove',
        'as'   => 'roles.destroy'
    ]);
});

// Bank Account
Route::prefix('bank-accounts')->group(function () {

    // Hiển thị danh sách tài khoản ngân hàng
    Route::get('/', [
        'as'   => 'bank-accounts.index',
        'uses' => 'App\Http\Controllers\BankAccountController@index',
    ]);

    // Form tạo
    Route::get('/create', [
        'as'   => 'bank-accounts.create',
        'uses' => 'App\Http\Controllers\BankAccountController@create',
    ]);

    // Lưu tài khoản mới
    Route::post('/store', [
        'as'   => 'bank-accounts.store',
        'uses' => 'App\Http\Controllers\BankAccountController@store',
    ]);

    // Form chỉnh sửa (cần id)
    Route::get('/edit/{id}', [
        'as'   => 'bank-accounts.edit',
        'uses' => 'App\Http\Controllers\BankAccountController@edit',
    ]);

    // Cập nhật thông tin (PUT với id)
    Route::put('/update/{id}', [
        'as'   => 'bank-accounts.update',
        'uses' => 'App\Http\Controllers\BankAccountController@update',
    ]);

    // Xóa (DELETE với id)
    Route::delete('/destroy/{id}', [
        'as'   => 'bank-accounts.destroy',
        'uses' => 'App\Http\Controllers\BankAccountController@destroy',
    ]);

    // Hiển thị chi tiết (cần id)
    Route::get('/show/{id}', [
        'as'   => 'bank-accounts.show',
        'uses' => 'App\Http\Controllers\BankAccountController@show',
    ]);
});

// BÌNH LUẬN BÀI VIẾT
Route::prefix('article_comments')->group(function () {

    // Frontend gửi bình luận
    Route::post('/store', [
        'as' => 'article_comments.store',
        'uses' => 'App\Http\Controllers\ArticleCommentsController@store'
    ]);

    // Admin xem danh sách
    Route::get('/', [
        'as' => 'article_comments.index',
        'uses' => 'App\Http\Controllers\ArticleCommentsController@index'
    ]);

    // Admin xem chi tiết
    Route::get('/detail/{id}', [
        'as' => 'article_comments.detail',
        'uses' => 'App\Http\Controllers\ArticleCommentsController@detail'
    ]);

    // Kích hoạt / ẩn comment
    Route::post('/active/{id}', [
        'as' => 'article_comments.active',
        'uses' => 'App\Http\Controllers\ArticleCommentsController@active'
    ]);

    Route::get('/warehouse', [
        'as' => 'article_comments.warehouse',
        'uses' => 'App\Http\Controllers\ArticleCommentsController@warehouse'
    ]);

    Route::get('/warehouse/detail/{id}', [
    'as' => 'article_comments.warehouse_detail',
    'uses' => 'App\Http\Controllers\ArticleCommentsController@warehouseDetail'
    ]);

    // ACTIVE (xác nhận phản hồi)
    Route::post('/warehouse/active/{id}', [
        'as' => 'article_comments.warehouse_active',
        'uses' => 'App\Http\Controllers\ArticleCommentsController@warehouseActive'
    ]);

    // DELETE
    Route::get('/warehouse/delete/{id}', [
        'as' => 'article_comments.warehouse_delete',
        'uses' => 'App\Http\Controllers\ArticleCommentsController@warehouseDelete'
    ]);

    // Xóa
    Route::get('/delete/{id}', [
        'as' => 'article_comments.delete',
        'uses' => 'App\Http\Controllers\ArticleCommentsController@delete'
    ]);
});


// BÌNH LUẬN SẢN PHẨM
Route::prefix('product_comments')->group(function () {

    // Frontend gửi bình luận
    Route::post('/store', [
        'as' => 'product_comments.store',
        'uses' => 'App\Http\Controllers\ProductCommentsController@store'
    ]);

    // Admin xem danh sách
    Route::get('/', [
        'as' => 'product_comments.index',
        'uses' => 'App\Http\Controllers\ProductCommentsController@index'
    ]);

    // Admin xem chi tiết
    Route::get('/detail/{id}', [
        'as' => 'product_comments.detail',
        'uses' => 'App\Http\Controllers\ProductCommentsController@detail'
    ]);

    // Active / Deactive
    Route::post('/active/{id}', [
        'as' => 'product_comments.active',
        'uses' => 'App\Http\Controllers\ProductCommentsController@active'
    ]);

    // Delete
    Route::get('/delete/{id}', [
        'as' => 'product_comments.delete',
        'uses' => 'App\Http\Controllers\ProductCommentsController@delete'
    ]);
});


// BÌNH LUẬN LIÊN HỆ / GÓP Ý
Route::prefix('contact_comments')->group(function () {

    // Người dùng gửi liên hệ
    Route::post('/store', [
        'as' => 'contact_comments.store',
        'uses' => 'App\Http\Controllers\ContactCommentsController@store'
    ]);

    // Admin xem danh sách liên hệ
    Route::get('/', [
        'as' => 'contact_comments.index',
        'uses' => 'App\Http\Controllers\ContactCommentsController@index'
    ]);

    // Admin xem chi tiết
    Route::get('/detail/{id}', [
        'as' => 'contact_comments.detail',
        'uses' => 'App\Http\Controllers\ContactCommentsController@detail'
    ]);

    // Đánh dấu đã xử lý (nếu có)
    Route::post('/active/{id}', [
        'as' => 'contact_comments.active',
        'uses' => 'App\Http\Controllers\ContactCommentsController@active'
    ]);

    // Xóa
    Route::get('/delete/{id}', [
        'as' => 'contact_comments.delete',
        'uses' => 'App\Http\Controllers\ContactCommentsController@delete'
    ]);
});
