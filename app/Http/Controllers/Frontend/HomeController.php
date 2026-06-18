<?php
 
namespace App\Http\Controllers\Frontend;
 
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Setting;
 
class HomeController extends Controller
{
    public function index()
    {
        $banners    = Banner::latest()->get();
        $categories = Category::take(8)->get();
        $featured = Product::with('category')
        ->where('status', 1)
        ->where('is_featured', 1)
        ->latest()
        ->take(8)
        ->get();
        $settings   = Setting::pluck('value', 'key')->all();
 
        return view('frontend.home', compact(
            'banners', 'categories', 'featured', 'settings'
        ));
    }
}
 