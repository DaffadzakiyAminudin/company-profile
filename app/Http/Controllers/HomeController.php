<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class HomeController extends Controller
{
    public function index(): View
    {
        $profile = CompanyProfile::first();
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(8)
            ->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('public.home', compact('profile', 'featuredProducts', 'categories'));
    }

    public function sitemap(): Response
    {
        $products = Product::where('is_active', true)->orderBy('updated_at', 'desc')->get();

        return response()
            ->view('public.sitemap', compact('products'))
            ->header('Content-Type', 'application/xml');
    }
}
