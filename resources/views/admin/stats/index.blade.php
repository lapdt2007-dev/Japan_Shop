@extends('layouts.admin')

@section('title', 'Thống kê')

@push('styles')
<style>
        .chart { display: flex; align-items: flex-end; gap: 12px; height: 200px; padding-top: 8px; }
        .chart-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; min-width: 0; }
        .chart-bar { width: 100%; max-width: 48px; min-height: 2px; background: #e2231a; border-radius: 6px 6px 0 0; }
        .chart-val { font-size: .7rem; color: #666; margin-bottom: 2px; white-space: nowrap; }
        .chart-lbl { font-size: .75rem; color: #888; margin-top: 6px; }
    </style>
@endpush

@section('content')
@php
    $money = fn ($n) => number_format($n, 0, ',', '.') . 'đ';
    $compact = function ($n) {
        if ($n >= 1000000) return rtrim(rtrim(number_format($n / 1000000, 1, ',', '.'), '0'), ',') . ' tr';
        if ($n >= 1000) return round($n / 1000) . 'k';
        return (string) round($n);
    };
    $statusLabel = [
        'pending' => 'Chờ xử lý', 'processing' => 'Đang xử lý', 'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy',
    ];
@endphp


<div class="admin-page">
    <h4 class="fw-bold mb-3"><i class="fa-solid fa-chart-column text-danger me-2"></i>Thống kê cửa hàng</h4>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Doanh thu đã giao</div>
            <div class="fs-5 fw-bold text-success">{{ $money($deliveredRevenue) }}</div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Đang xử lý / giao</div>
            <div class="fs-5 fw-bold text-warning">{{ $money($processingRevenue) }}</div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Tổng số đơn</div>
            <div class="fs-5 fw-bold">{{ $totalOrders }}</div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Sản phẩm sắp hết hàng</div>
            <div class="fs-5 fw-bold text-danger">{{ $lowStock->count() }}</div>
        </div></div></div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <h6 class="fw-bold mb-3">Doanh thu 7 ngày gần nhất <span class="text-muted fw-normal small">(đơn hoàn thành)</span></h6>
                <div class="chart">
                    @foreach($chart as $day)
                        <div class="chart-col" title="{{ $day['orders'] }} đơn">
                            <div class="chart-val">{{ $day['revenue'] > 0 ? $compact($day['revenue']) : '' }}</div>
                            <div class="chart-bar" data-height="{{ round($day['revenue'] / $maxRevenue * 100) }}"></div>
                            <div class="chart-lbl">{{ $day['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div></div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <h6 class="fw-bold mb-3">Đơn hàng theo trạng thái</h6>
                <table class="table table-sm mb-0">
                    @foreach($statusLabel as $key => $label)
                        <tr>
                            <td>{{ $label }}</td>
                            <td class="text-end fw-semibold">{{ $statusCounts[$key] ?? 0 }}</td>
                        </tr>
                    @endforeach
                </table>
            </div></div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <h6 class="fw-bold mb-3">Top sản phẩm bán chạy</h6>
                @if($topProducts->isEmpty())
                    <p class="text-muted small mb-0">Chưa có đơn hoàn thành nào.</p>
                @else
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Sản phẩm</th><th class="text-end">Đã bán</th><th class="text-end">Doanh thu</th></tr></thead>
                        @foreach($topProducts as $p)
                            <tr>
                                <td class="text-truncate" style="max-width: 280px">{{ $p->name }}</td>
                                <td class="text-end">{{ (int) $p->qty }}</td>
                                <td class="text-end">{{ $money($p->revenue) }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </div></div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <h6 class="fw-bold mb-3">Sắp hết hàng <span class="text-muted fw-normal small">(còn ≤ {{ $lowStockLimit }})</span></h6>
                @if($lowStock->isEmpty())
                    <p class="text-muted small mb-0">Tồn kho ổn định.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($lowStock as $p)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <a href="{{ route('admin.products.edit', $p->id) }}" class="text-decoration-none text-dark text-truncate me-2">{{ $p->name }}</a>
                                <span class="badge {{ $p->quantity == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">{{ $p->quantity == 0 ? 'Hết hàng' : 'Còn ' . $p->quantity }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.chart-bar[data-height]').forEach(function (bar) {
        bar.style.height = bar.dataset.height + '%';
    });
</script>
@endpush
