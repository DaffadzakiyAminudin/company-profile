<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $profile = CompanyProfile::first();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $query = Product::with('category')->where('is_active', true)->orderBy('sort_order');

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($category) => $category->where('slug', $request->string('kategori')));
        }

        if ($request->filled('q')) {
            $keyword = $request->string('q');
            $query->where(function ($builder) use ($keyword): void {
                $builder->where('name', 'like', "%{$keyword}%")
                    ->orWhere('tag', 'like', "%{$keyword}%")
                    ->orWhere('short_description', 'like', "%{$keyword}%");
            });
        }

        $products = $query->paginate(9)->withQueryString();

        return view('public.products.index', compact('profile', 'products', 'categories'));
    }

    public function show(Product $product): View
    {
        abort_if(! $product->is_active, 404);

        $profile = CompanyProfile::first();
        $relatedProducts = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($query) => $query->where('category_id', $product->category_id))
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('public.products.show', compact('profile', 'product', 'relatedProducts'));
    }
}
