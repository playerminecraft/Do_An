<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articles;
use App\Models\ArticleCategory;
use App\Models\ArticleTags;
use App\Models\Tags;
use App\Models\ProductCategory;
use App\Models\Suppliers;
use Illuminate\Support\Facades\DB;
use App\Models\Products;

class DirectController extends Controller
{
        public function store()
    {
        $categories = ProductCategory::all();
        $suppliers  = Suppliers::all();
        $products = Products::with(['category', 'unit', 'supplier'])->paginate(12);
        return view('pages.store.index', compact('products', 'categories', 'suppliers'));
    }

        public function articles()
    {
        $categories = ArticleCategory::all();
        $tags  = Tags::all();
        $articles = Articles::with(['category', 'tags', 'comments'])
        ->whereHas('category', function($query) {
            $query->whereNotIn('name', [
                'Giới thiệu công ty',
                'Dịch vụ thuê kho'
            ]);
        })
        ->paginate(12);        
        return view('pages.news.index', compact('articles', 'categories', 'tags'));
    }
    
        public function warehouse_service()
    {
        $categories = ArticleCategory::all();
        $tags  = ArticleTags::all();
        $articles = Articles::whereHas('category', function ($query) {
                $query->where('name', 'Dịch vụ thuê kho');
            })->with(['category', 'tags', 'comments'])->paginate(10); ;
        return view('pages.news.warehouse', compact('articles', 'categories', 'tags'));
    }
        public function contact()
    {
        return view('pages.contact.index');
    }

        public function intro()
    {
        $articles = Articles::whereHas('category', function ($query) {
                $query->where('name', 'Giới thiệu công ty');
            })->with(['category', 'tags', 'comments'])->paginate(10); ;
        return view('pages.introduce.index', compact('articles'));
    }

            public function show()
    {
        $articles = Articles::whereHas('category', function ($query) {
                $query->where('name', 'Giới thiệu công ty');
            })->with(['category', 'tags', 'comments'])->paginate(10); ;
        return view('pages.article.show', compact('articles'));
    }



public static function dashboard()
{
    

    // -------------------------
    // THỐNG KÊ CHÍNH
    // -------------------------
    $articlesCount = DB::table('articles')->count();
    $productsCount = DB::table('products')->count();
    $ordersCount   = DB::table('orders')->count();

    $ordersByStatus = DB::table('orders')
        ->select('status', DB::raw('COUNT(*) as total'))
        ->groupBy('status')
        ->get();

    $articlesByCategory = DB::table('articles')
        ->join('article_categories', 'articles.category_id', '=', 'article_categories.id')
        ->select('article_categories.name', DB::raw('COUNT(*) as total'))
        ->groupBy('article_categories.name')
        ->get();

    // -------------------------
    // THỐNG KÊ PHẢN HỒI
    // -------------------------
    $contactFeedback  = DB::table('contact_requests')->count();
    $productComments  = DB::table('product_comments')->count();
    $articleComments  = DB::table('articles_comments')
                            ->join('articles', 'articles_comments.article_id', '=', 'articles.id')
                            ->join('article_categories', 'articles.category_id', '=', 'article_categories.id')
                            ->where('article_categories.name', '!=', 'Dịch vụ thuê kho')
                            ->count();

    $warehouseComments = DB::table('articles_comments')
                            ->join('articles', 'articles_comments.article_id', '=', 'articles.id')
                            ->join('article_categories', 'articles.category_id', '=', 'article_categories.id')
                            ->where('article_categories.name', '=', 'Dịch vụ thuê kho')
                            ->count();

    $totalFeedback = $contactFeedback + $articleComments + $productComments + $warehouseComments;

    return view('admin.home', [

        'articlesCount'        => $articlesCount,
        'productsCount'        => $productsCount,
        'ordersCount'          => $ordersCount,
        'ordersByStatus'       => $ordersByStatus,
        'articlesByCategory'   => $articlesByCategory,

        // Thống kê phản hồi
        'totalFeedback'        => $totalFeedback,
        'articleComments'      => $articleComments,
        'productComments'      => $productComments,
        'warehouseComments'    => $warehouseComments,
        'contactFeedback'      => $contactFeedback,
    ]);
}


}
