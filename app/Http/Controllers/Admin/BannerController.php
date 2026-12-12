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
        return view('admin.banners.index', ['banners' => Banner::orderBy('sort')->get(), 'banner' => new Banner(['is_active' => true])]);
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('sort')->get(), 'banner' => $banner]);
    }

    public function store(Request $request)
    {
        Banner::create($this->payload($request));

        return redirect()->route('admin.banners.index')->with('success', 'بنر اضافه شد.');
    }

    public function update(Request $request, Banner $banner)
    {
        $banner->update($this->payload($request, $banner));

        return redirect()->route('admin.banners.index')->with('success', 'بنر ذخیره شد.');
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete($banner->image);
        $banner->delete();

        return back()->with('success', 'بنر حذف شد.');
    }

    private function payload(Request $request, ?Banner $banner = null): array
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'link' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'image' => [$banner ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort'] = $data['sort'] ?? 0;
        if ($request->hasFile('image')) {
            if ($banner) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $request->file('image')->store('banners', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
