<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý  banner - Japan Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f5f7; }
        .thumb { position: relative; width: 120px; }
        .thumb img { width: 120px; aspect-ratio: 16/9; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
        .thumb .form-check { position: absolute; top: 4px; left: 6px; background: rgba(255,255,255,.9); padding: 0 6px 0 22px; border-radius: 4px; font-size: .75rem; }
    </style>
</head>
<body>
<nav class="navbar bg-white border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger" href="{{ route('admin.orders.index') }}">Japan Shop</a>
        <div class="d-flex gap-3 small">
            <a href="{{ route('admin.products.index') }}" class="text-decoration-none">Sản phẩm</a>
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">Đơn hàng</a>
            <a href="{{ route('admin.stats.index') }}" class="text-decoration-none">Thống kê</a>
            <a href="{{ route('home') }}" class="text-decoration-none"><i class="fa-solid fa-house me-1"></i>Xem website</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <h4 class="fw-bold mb-1"><i class="fa-regular fa-images text-danger me-2"></i>Quản lý banner trang chủ</h4>
    <p class="text-muted small">4 ô banner hiển thị ở trang chủ. Mỗi ô có tối đa 6 ảnh (JPG/PNG/WEBP, dưới 2 MB) và tự chuyển ảnh.</p>

    @if(session('success'))
        <div class="alert alert-success"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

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
</body>
</html>
