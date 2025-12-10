<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PageSection;
use App\Models\Products;
use App\Models\Articles;
use App\Models\BannerImage;
use Illuminate\Support\Str;
use App\Models\GuestToken;
use Illuminate\Support\Facades\DB; 
class HomePagesController extends Controller
{
    public function show(Request $request)
    {   

        if (!$request->session()->has('guest_token')) {

            $token = Str::uuid();

            $guest = GuestToken::create([
                'token' => $token,
                'expires_at' => now()->addDays(7), 
            ]);

 
            $request->session()->put('guest_token', $token);
        } else {
   
            $token = $request->session()->get('guest_token');
            $guest = GuestToken::where('token', $token)->first();

  
            if (!$guest) {
                $token = Str::uuid();
                $guest = GuestToken::create([
                    'token' => $token,
                    'expires_at' => now()->addDays(7),
                ]);
                $request->session()->put('guest_token', $token);
            }
        }
        
        $products = Products::with(['category', 'unit'])->get();
                $articles = Articles::with(['category', 'tags', 'comments'])
        ->whereHas('category', function($query) {
            $query->whereNotIn('name', [
                'Giới thiệu công ty',
                'Dịch vụ thuê kho'
            ]);
        })
        ->get();

        $images = BannerImage::where('active', 1)
                             ->orderBy('order', 'asc')
                             ->get();
        $companyInfo = DB::table('company_info')->first();

        $intro_section = PageSection::with('sections')->whereHas('sections', function ($q) {
            $q->where('name', 'Giới thiệu công ty');
        })->first();

        $product_section = PageSection::with('sections')->whereHas('sections', function ($q) {
            $q->where('name', 'Sản phẩm nổi bật');
        })->first();
        
        $warehouse_section = PageSection::with('sections')->whereHas('sections', function ($q) {
            $q->where('name', 'Dịch vụ kho bãi');
        })->first();

        return view('pages.home.home',compact('intro_section','products','product_section','warehouse_section','articles','images','companyInfo'));
    }

}
// admin.layouts.admin