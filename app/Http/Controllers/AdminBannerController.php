<?php

namespace App\Http\Controllers;

use App\Models\HomeBanner;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBannerController extends Controller
{
    private const MAX_IMAGES = 6;

    public function __construct(private ImageService $images)
    {
    }

    public function index()
    {
        $banners = HomeBanner::orderBy('sort_order')->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function update(Request $request, HomeBanner $banner)
    {
        $data = $request->validate([
            'title'           => ['required', 'string', 'max:60'],
            'link'            => ['nullable', 'string', 'max:255', 'regex:#^(/|https?://)#'],
            'delete_images'   => ['nullable', 'array'],
            'delete_images.*' => ['string'],
            'new_images'      => ['nullable', 'array'],
            'new_images.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required'     => 'Vui lòng nhập tiêu đề banner.',
            'title.max'          => 'Tiêu đề tối đa 60 ký tự.',
            'link.regex'         => 'Link phải bắt đầu bằng "/" hoặc "http(s)://".',
            'new_images.*.image' => 'Tệp tải lên phải là ảnh.',
            'new_images.*.mimes' => 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.',
            'new_images.*.max'   => 'Mỗi ảnh cần nhỏ hơn 2 MB.',
        ]);

        $current = $banner->images ?? [];
        $delete  = $data['delete_images'] ?? [];
        $kept    = array_values(array_diff($current, $delete));
        $uploads = $request->file('new_images', []);

        if (count($kept) + count($uploads) > self::MAX_IMAGES) {
            return back()->withInput()->withErrors([
                'new_images' => 'Mỗi banner tối đa ' . self::MAX_IMAGES . ' ảnh.',
            ]);
        }

        foreach ($uploads as $file) {
            $path = $this->images->store($file, 'banners', 1280);

            if ($path === false) {
                return back()->withInput()->withErrors(['new_images' => 'Không lưu được ảnh, vui lòng thử lại.']);
            }

            $kept[] = $path;
        }

        $banner->update([
            'title'  => $data['title'],
            'link'   => $data['link'] ?? null,
            'images' => $kept,
        ]);

        // Chỉ xóa file thật nếu là ảnh admin đã upload (không đụng ảnh mặc định /images/...)
        foreach (array_intersect($current, $delete) as $path) {
            if (!str_starts_with($path, '/') && !filter_var($path, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()->route('admin.banners.index')->with('success', 'Đã cập nhật banner "' . $banner->title . '".');
    }
}
