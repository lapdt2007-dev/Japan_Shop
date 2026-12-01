<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/** Thống kê cho admin (chuyển từ AdminStatsPage của bản React). */
class AdminStatsController extends Controller
{
    private const CHART_DAYS      = 7;
    private const LOW_STOCK_LIMIT = 5;
    private const TOP_PRODUCTS    = 5;

    public function index()
    {
        $from = now()->subDays(self::CHART_DAYS - 1)->startOfDay();

        // Doanh thu 7 ngày gần nhất (chỉ đơn đã hoàn thành)
        $byDay = Order::where('order_status', 'completed')
            ->where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as d, SUM(total_amount) as revenue, COUNT(*) as orders')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get()
            ->keyBy('d');

        $chart = [];
        for ($i = 0; $i < self::CHART_DAYS; $i++) {
            $date    = $from->copy()->addDays($i);
            $key     = $date->toDateString();
            $chart[] = [
                'label'   => $date->format('d/m'),
                'revenue' => (float) ($byDay[$key]->revenue ?? 0),
                'orders'  => (int) ($byDay[$key]->orders ?? 0),
            ];
        }

        $statusCounts = Order::selectRaw('order_status, COUNT(*) as c')
            ->groupBy('order_status')
            ->pluck('c', 'order_status')
            ->all();

        $deliveredRevenue  = (float) Order::where('order_status', 'completed')->sum('total_amount');
        $processingRevenue = (float) Order::whereIn('order_status', ['pending', 'processing', 'shipping'])->sum('total_amount');

        $topProducts = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.order_status', 'completed')
            ->selectRaw('order_items.product_name as name, SUM(order_items.quantity) as qty, SUM(order_items.price * order_items.quantity) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(self::TOP_PRODUCTS)
            ->get();

        $lowStock = Product::active()
            ->where('quantity', '<=', self::LOW_STOCK_LIMIT)
            ->orderBy('quantity')
            ->limit(10)
            ->get(['id', 'name', 'quantity']);

        return view('admin.stats.index', [
            'chart'             => $chart,
            'maxRevenue'        => max(1, max(array_column($chart, 'revenue'))),
            'statusCounts'      => $statusCounts,
            'totalOrders'       => array_sum($statusCounts),
            'deliveredRevenue'  => $deliveredRevenue,
            'processingRevenue' => $processingRevenue,
            'topProducts'       => $topProducts,
            'lowStock'          => $lowStock,
            'lowStockLimit'     => self::LOW_STOCK_LIMIT,
        ]);
    }
}
