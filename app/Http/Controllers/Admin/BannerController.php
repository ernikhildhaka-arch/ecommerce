<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banners.index', compact('banners'));
    }

public function store(Request $request)
{
    $request->validate([
        'title'    => 'required|string|max:255',
        'subtitle' => 'nullable|string|max:255',
        'image'    => 'required|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'link'     => 'nullable|string|max:255',
    ]);

    $file     = $request->file('image');
    $filename = time() . '.' . $file->extension();
    
    // Manual move karo
    $file->move(public_path('storage/banners'), $filename);
    $imagePath = 'banners/' . $filename;

    Banner::create([
        'title'    => $request->title,
        'subtitle' => $request->subtitle,
        'image'    => $imagePath,
        'link'     => $request->link,
        'status'   => $request->has('status') ? 1 : 0,
    ]);

    return back()->with('success', 'Banner added successfully!');
}

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }
        $banner->delete();
        return back()->with('success', 'Banner deleted successfully');
    }
}
