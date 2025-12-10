<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\BannerImage;

class BannerController extends Controller
{
    /* =============================
        HÀM UPLOAD FILE CHUNG
    ==============================*/
    private function uploadFile(Request $request, $field = 'image_url', $oldFile = null)
    {
        if ($request->hasFile($field)) {
            $file = $request->file($field);
            $extension = $file->getClientOriginalExtension();
            $file_name = time() . '_' . uniqid() . '.' . $extension;

            // Lưu vào storage/app/public/images
            $path = $file->storeAs('images', $file_name, 'public');

            return "/storage/" . $path;
        }
        return $oldFile;
    }

    /* =============================
        BANNER CRUD
    ==============================*/

    public function index()
    {
        $banners = Banner::all();
        return view('admin.banner.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banner.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'page'      => 'required|string',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image_url = $this->uploadFile($request, 'image_url');

        Banner::create([
            'title'     => $request->title,
            'page'      => $request->page,
            'image_url' => $image_url,
        ]);

        return redirect()->route('banner.index')->with('success', 'Đã tạo banner');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banner.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'page'      => 'required|string',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $banner = Banner::findOrFail($id);
        $image_url = $this->uploadFile($request, 'image_url', $banner->image_url);

        $banner->update([
            'title'     => $request->title,
            'page'      => $request->page,
            'image_url' => $image_url,
        ]);

        return redirect()->route('banner.index')->with('success', 'Đã cập nhật banner');
    }

    public function destroy($id)
    {
        Banner::findOrFail($id)->delete();
        return redirect()->route('banner.index')->with('success', 'Đã xóa banner');
    }

    /* =============================
        BANNER IMAGE CRUD
    ==============================*/

    public function imagesIndex($bannerId)
    {
        $banner = Banner::findOrFail($bannerId);
        $images = BannerImage::where('banner_id', $bannerId)->get();

        return view('admin.banner.images.index', compact('banner', 'images'));
    }

    public function imagesCreate($bannerId)
    {
        $banner = Banner::findOrFail($bannerId);
        return view('admin.banner.images.create', compact('banner'));
    }

    public function imagesStore(Request $request, $bannerId)
    {
        $request->validate([
            'image_url' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'caption'   => 'nullable|string|max:255',
            'order'     => 'nullable|integer',
            'active'    => 'nullable|boolean',
        ]);

        $image_url = $this->uploadFile($request, 'image_url');

        BannerImage::create([
            'banner_id' => $bannerId,
            'image_url' => $image_url,
            'caption'   => $request->caption,
            'order'     => $request->order ?? 0,
            'active'    => $request->active ?? 1,
        ]);

        return redirect()->route('banner.images.index', $bannerId)->with('success', 'Đã thêm ảnh');
    }

    public function imagesEdit($imageId)
    {
        $image = BannerImage::findOrFail($imageId);
        return view('admin.banner.images.edit', compact('image'));
    }

    public function imagesUpdate(Request $request, $imageId)
    {
        $request->validate([
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'caption'   => 'nullable|string|max:255',
            'order'     => 'nullable|integer',
            'active'    => 'nullable|boolean',
        ]);

        $image = BannerImage::findOrFail($imageId);
        $image_url = $this->uploadFile($request, 'image_url', $image->image_url);

        $image->update([
            'image_url' => $image_url,
            'caption'   => $request->caption,
            'order'     => $request->order ?? $image->order,
            'active'    => $request->active ?? $image->active,
        ]);

        return redirect()->route('banner.images.index', $image->banner_id)->with('success', 'Đã cập nhật ảnh');
    }

    public function imagesDestroy($imageId)
    {
        $image = BannerImage::findOrFail($imageId);
        $bannerId = $image->banner_id;
        $image->delete();

        return redirect()->route('banner.images.index', $bannerId)->with('success', 'Đã xóa ảnh');
    }
}
