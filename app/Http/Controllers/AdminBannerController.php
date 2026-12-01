<?php

namespace App\Http\Controllers;

use App\Models\HomeBanner;
use App\Models\SiteSetting;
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

        $homeVideo = SiteSetting::mediaUrl(SiteSetting::get('home_video'));

        return view('admin.banners.index', compact('banners', 'homeVideo'));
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

    /** Đổi / xóa video bên phải trang chủ (MP4, dưới 20 MB). */
    public function updateVideo(Request $request)
    {
        $request->validate([
            'video' => ['nullable', 'file', 'mimetypes:video/mp4', 'max:20480'],
        ], [
            'video.mimetypes' => 'Video phải là file MP4.',
            'video.max'       => 'Video cần nhỏ hơn 20 MB.',
            'video.uploaded'  => 'Không tải được video (file có thể vượt giới hạn upload của máy chủ).',
        ]);

        $old = SiteSetting::get('home_video');

        if ($request->boolean('remove_video')) {
            SiteSetting::put('home_video', null);
            $this->deleteStoredVideo($old);

            return redirect()->route('admin.banners.index')->with('success', 'Đã xóa video trang chủ.');
        }

        if (!$request->hasFile('video')) {
            return back()->withErrors(['video' => 'Vui lòng chọn file video MP4.']);
        }

        $path = $request->file('video')->store('videos', 'public');
        SiteSetting::put('home_video', $path);
        $this->deleteStoredVideo($old);

        return redirect()->route('admin.banners.index')->with('success', 'Đã cập nhật video trang chủ.');
    }

    /** Chỉ xóa file do admin upload (đường dẫn trên disk public), không đụng video mặc định /videos/... */
    private function deleteStoredVideo(?string $path): void
    {
        if ($path && !str_starts_with($path, '/') && !filter_var($path, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($path);
        }
    }
}
