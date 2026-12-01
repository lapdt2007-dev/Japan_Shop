@extends('layouts.admin')

@section('title', 'Banner & video')

@push('styles')
<style>
        .thumb { position: relative; width: 120px; }
        .thumb img { width: 120px; aspect-ratio: 16/9; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
        .thumb .form-check { position: absolute; top: 4px; left: 6px; background: rgba(255,255,255,.9); padding: 0 6px 0 22px; border-radius: 4px; font-size: .75rem; }
    </style>
@endpush

@section('content')
<div class="admin-page">
    <h4 class="fw-bold mb-1"><i class="fa-regular fa-images text-danger me-2"></i>Banner &amp; video trang chủ</h4>
    <p class="text-muted small">4 ô banner hiển thị ở trang chủ. Mỗi ô có tối đa 6 ảnh (JPG/PNG/WEBP, dưới 2 MB) và tự chuyển ảnh.</p>


    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-1"><i class="fa-solid fa-circle-play text-danger me-2"></i>Video bên phải trang chủ</h6>
            <p class="text-muted small mb-3">File MP4, dưới 20 MB. Video tự phát, tắt tiếng và lặp lại.</p>
            <div class="row g-3 align-items-start">
                <div class="col-sm-4 col-md-3">
                    @if($homeVideo)
                        <video src="{{ $homeVideo }}" muted controls preload="metadata" style="width:100%; aspect-ratio: 9/16; object-fit: cover; border-radius: 10px; background:#111;"></video>
                    @else
                        <div class="d-grid text-muted bg-light rounded-3" style="aspect-ratio: 9/16; place-items:center;"><i class="fa-solid fa-circle-play fa-2x"></i></div>
                    @endif
                </div>
                <div class="col-sm-8 col-md-9">
                    <form action="{{ route('admin.banners.video') }}" method="POST" enctype="multipart/form-data" class="mb-2">
                        @csrf
                        @method('PUT')
                        <label class="form-label small fw-semibold">Chọn video mới</label>
                        <input type="file" name="video" class="form-control mb-2" accept="video/mp4" required>
                        <button type="submit" class="btn btn-danger fw-semibold px-4"><i class="fa-solid fa-upload me-1"></i>Tải lên</button>
                    </form>
                    @if($homeVideo)
                        <form action="{{ route('admin.banners.video') }}" method="POST" onsubmit="return confirm('Xóa video khỏi trang chủ?');">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="remove_video" value="1">
                            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="fa-regular fa-trash-can me-1"></i>Xóa video</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <h6 class="fw-bold mb-2"><i class="fa-regular fa-images text-danger me-2"></i>4 ô banner</h6>
    <div class="row g-3">
        @foreach($banners as $banner)
            <div class="col-lg-6">
                <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data"
                      class="card border-0 shadow-sm h-100">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="fw-bold text-muted small mb-2">Ô số {{ $banner->sort_order }}</div>

                        <label class="form-label small fw-semibold">Tiêu đề</label>
                        <input type="text" name="title" class="form-control mb-2" maxlength="60" required
                               value="{{ $banner->title }}">

                        <label class="form-label small fw-semibold">Link khi bấm vào</label>
                        <input type="text" name="link" class="form-control mb-1"
                               placeholder="/?category=do-choi#products-section" value="{{ $banner->link }}">
                        <div class="form-text mb-3">Bắt đầu bằng "/" (trong web) hoặc "https://".</div>

                        <label class="form-label small fw-semibold">Ảnh hiện tại (tick để xóa)</label>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @forelse($banner->images ?? [] as $i => $path)
                                <div class="thumb">
                                    <img src="{{ $banner->image_urls[$i] }}" alt="">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="delete_images[]"
                                               value="{{ $path }}" id="del-{{ $banner->id }}-{{ $i }}">
                                        <label class="form-check-label" for="del-{{ $banner->id }}-{{ $i }}">Xóa</label>
                                    </div>
                                </div>
                            @empty
                                <span class="text-muted small">Chưa có ảnh.</span>
                            @endforelse
                        </div>

                        <label class="form-label small fw-semibold">Thêm ảnh mới</label>
                        <input type="file" name="new_images[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <button type="submit" class="btn btn-danger fw-semibold px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i>Lưu
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>

    @if($banners->isEmpty())
        <div class="alert alert-warning mt-3">Chưa có banner nào. Chạy <code>php artisan db:seed --class=HomeBannerSeeder</code>.</div>
    @endif
</div>
@endsection
