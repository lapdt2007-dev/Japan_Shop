<?php

namespace Database\Seeders;

use App\Models\HomeBanner;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class HomeBannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['title' => 'Deal hot', 'link' => '/#products-section', 'images' => [
                '/images/banners/1796026445440-6919c8.png',
                '/images/banners/1796026507728-xhc4gq.jpg',
                '/images/banners/1796026538967-ddvgxh.jpg',
            ]],
            ['title' => 'Giảm giá đậm', 'link' => '/?category=van-phong-pham#products-section', 'images' => [
                '/images/banners/1796026619891-rjtmry.webp',
                '/images/banners/1796026633800-x8hxp1.webp',
                '/images/banners/1796026836303-hc4lkl.jpg',
            ]],
            ['title' => 'Sản phẩm hot', 'link' => '/?category=do-choi#products-section', 'images' => [
                '/images/banners/1796026659185-r7js7z.png',
                '/images/banners/1796026683181-n02tjc.webp',
                '/images/banners/1796026775873-jtz40w.jpg',
            ]],
            ['title' => 'Ưu đãi trong tuần', 'link' => '/?category=manga#products-section', 'images' => [
                '/images/banners/1796026488761-6ugc39.jpg',
                '/images/banners/1796026523564-3xslf0.jpg',
                '/images/banners/1796026529745-k3bdzm.jpg',
            ]],
        ];

        foreach ($banners as $i => $banner) {
            HomeBanner::updateOrCreate(['sort_order' => $i + 1], $banner + ['sort_order' => $i + 1]);
        }

        // Video dọc bên phải trang chủ (chỉ đặt mặc định nếu admin chưa chọn video)
        if (!SiteSetting::get('home_video')) {
            SiteSetting::put('home_video', '/videos/1796028682749-7u0tkq.mp4');
        }
    }
}
