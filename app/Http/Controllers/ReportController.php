<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
     public function index()
    {
        $articlesCount = DB::table('articles')->count();
        $productsCount = DB::table('products')->count();
        $ordersCount   = DB::table('orders')->count();

        $ordersByStatus = DB::table('orders')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $contactRequestsCount = DB::table('contact_requests')->count();

        $visibleProducts = DB::table('products')
            ->where('status', 'visible')
            ->count();

        $articlesByCategory = DB::table('articles')
            ->join('article_categories', 'articles.category_id', '=', 'article_categories.id')
            ->select('article_categories.name', DB::raw('COUNT(*) as total'))
            ->groupBy('article_categories.name')
            ->get();
        dd($articlesByCategory );
        // Trả về view admin
        return view('admin.home.home', compact(
            'articlesCount',
            'productsCount',
            'ordersCount',
            'ordersByStatus',
            'contactRequestsCount',
            'visibleProducts',
            'articlesByCategory'
        ));
    }
}
