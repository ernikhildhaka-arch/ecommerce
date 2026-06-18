<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\TeaType;
use App\Models\SpiceType;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'subCategory', 'brand', 'teaType', 'spiceType'])
            ->latest()
            ->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories   = Category::all();
        $subcategories = SubCategory::all();
        $brands       = Brand::all();
        $teaTypes     = TeaType::all();
        $spiceTypes   = SpiceType::all();

        return view('admin.products.create', compact('categories', 'subcategories', 'brands', 'teaTypes', 'spiceTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'price'            => 'required|numeric|min:0',
            'sale_price'       => 'nullable|numeric|min:0|lt:price',
            'category_id'      => 'required|exists:categories,id',
            'sub_category_id'  => 'nullable|exists:sub_categories,id',
            'brand_id'         => 'nullable|exists:brands,id',
            'tea_type_id'      => 'nullable|exists:tea_types,id',
            'spice_type_id'    => 'nullable|exists:spice_types,id',
            'sku'              => 'required|string|unique:products,sku',
            'stock'            => 'required|integer|min:0',
            'weight'           => 'nullable|string|max:50',
            'main_image'       => 'nullable|image|max:2048',
            'short_description'=> 'nullable|string',
            'description'      => 'nullable|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('main_image')) {
            $file      = $request->file('main_image');
            $filename  = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/products'), $filename);
            $imagePath = 'products/' . $filename;
        }

        Product::create([
            'name'             => $request->name,
            'slug'             => Str::slug($request->name),
            'price'            => $request->price,
            'sale_price'       => $request->sale_price,
            'category_id'      => $request->category_id,
            'sub_category_id'  => $request->sub_category_id,
            'brand_id'         => $request->brand_id,
            'tea_type_id'      => $request->tea_type_id,
            'spice_type_id'    => $request->spice_type_id,
            'sku'              => $request->sku,
            'stock'            => $request->stock,
            'weight'           => $request->weight,
            'main_image'       => $imagePath,
            'short_description'=> $request->short_description,
            'description'      => $request->description,
            'is_featured'      => $request->has('is_featured') ? 1 : 0,
            'status'           => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully');
    }

    public function edit($id)
    {
        $product          = Product::findOrFail($id);
        $categories       = Category::all();
        $subcategories    = SubCategory::where('category_id', $product->category_id)->get();
        $allSubcategories = SubCategory::all();
        $brands           = Brand::all();
        $teaTypes         = TeaType::all();
        $spiceTypes       = SpiceType::all();

        return view('admin.products.edit', compact(
            'product', 'categories', 'subcategories',
            'allSubcategories', 'brands', 'teaTypes', 'spiceTypes'
        ));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'             => 'required|string|max:255',
            'price'            => 'required|numeric|min:0',
            'sale_price'       => 'nullable|numeric|min:0|lt:price',
            'category_id'      => 'required|exists:categories,id',
            'sub_category_id'  => 'nullable|exists:sub_categories,id',
            'brand_id'         => 'nullable|exists:brands,id',
            'tea_type_id'      => 'nullable|exists:tea_types,id',
            'spice_type_id'    => 'nullable|exists:spice_types,id',
            'sku'              => 'required|string|unique:products,sku,' . $id,
            'stock'            => 'required|integer|min:0',
            'weight'           => 'nullable|string|max:50',
            'main_image'       => 'nullable|image|max:2048',
            'short_description'=> 'nullable|string',
            'description'      => 'nullable|string',
        ]);

        $imagePath = $product->main_image ?: null;
        if ($request->hasFile('main_image')) {
            // Delete old image if exists
            if ($imagePath && file_exists(public_path('storage/' . $imagePath))) {
                unlink(public_path('storage/' . $imagePath));
            }
            $file      = $request->file('main_image');
            $filename  = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/products'), $filename);
            $imagePath = 'products/' . $filename;
        }

        $product->update([
            'name'             => $request->name,
            'slug'             => Str::slug($request->name),
            'price'            => $request->price,
            'sale_price'       => $request->sale_price,
            'category_id'      => $request->category_id,
            'sub_category_id'  => $request->sub_category_id,
            'brand_id'         => $request->brand_id,
            'tea_type_id'      => $request->tea_type_id,
            'spice_type_id'    => $request->spice_type_id,
            'sku'              => $request->sku,
            'stock'            => $request->stock,
            'weight'           => $request->weight,
            'main_image'       => $imagePath,
            'short_description'=> $request->short_description,
            'description'      => $request->description,
            'is_featured'      => $request->has('is_featured') ? 1 : 0,
            'status'           => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->main_image && file_exists(public_path('storage/' . $product->main_image))) {
            unlink(public_path('storage/' . $product->main_image));
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }
}