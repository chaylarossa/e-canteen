<?php

namespace App\Http\Controllers\Penjual;

use App\Exports\OrdersExport;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $seller = Auth::user();
        if (!$seller->stand_id) {
            abort(403, 'Anda tidak memiliki stand.');
        }

        // 1. Date Filtering
        $from = $request->input('from') ? Carbon::parse($request->input('from'))->startOfDay() : Carbon::now()->startOfMonth();
        $to = $request->input('to') ? Carbon::parse($request->input('to'))->endOfDay() : Carbon::now()->endOfDay();

        // 2. Base Query for the Stand
        $baseQuery = Order::where('stand_id', $seller->stand_id)
            ->whereNotIn('order_status', ['expired']); // Exclude expired/cancelled if needed

        // 3. Metrics (Independent of date filter, usually current stats)
        $todayUsers = (clone $baseQuery)->whereDate('created_at', Carbon::today())->count();
        $metrics = [
            'pendapatan_hari_ini' => (clone $baseQuery)->whereDate('created_at', Carbon::today())->sum('total_price'),
            'pendapatan_mingguan' => (clone $baseQuery)->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total_price'),
            'pendapatan_bulanan' => (clone $baseQuery)->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('total_price'),
            'total_transaksi' => (clone $baseQuery)->count(), // Total all time or filtered? Usually total all time for dashboard stats. Let's make it filtered for the report context.
        ];
        
        // Use filtered query for table and chart
        $filteredQuery = (clone $baseQuery)->whereBetween('created_at', [$from, $to]);
        
        // Update metric 'total_transaksi' to reflect filtered range?
        // The view shows "Total Pesanan" in the card. It might be better to show filtered total there.
        $metrics['total_transaksi'] = (clone $filteredQuery)->count();


        // 4. Orders List (Filtered)
        $orders = (clone $filteredQuery)
            ->with(['user', 'items.menu'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // 5. Chart Data (Daily aggregation for selected range)
        $dailyStats = (clone $filteredQuery)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_price) as revenue'),
                DB::raw('COUNT(*) as orders_count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Fill missing dates
        $chartData = [
            'labels' => [],
            'sales' => [],
            'orders' => []
        ];
        
        $period = \Carbon\CarbonPeriod::create($from, $to);
        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $stat = $dailyStats->get($dateStr);
            
            $chartData['labels'][] = $date->format('d M');
            $chartData['sales'][] = $stat ? $stat->revenue : 0;
            $chartData['orders'][] = $stat ? $stat->orders_count : 0;
        }

        // 6. Top Menus
        $topMenus = OrderItem::whereHas('order', function ($q) use ($seller, $from, $to) {
                $q->where('stand_id', $seller->stand_id)
                  ->whereNotIn('order_status', ['expired'])
                  ->whereBetween('created_at', [$from, $to]);
            })
            ->select('menu_id', DB::raw('SUM(quantity) as sold'), DB::raw('SUM(price * quantity) as revenue'))
            ->groupBy('menu_id')
            ->orderByDesc('sold')
            ->take(5)
            ->with('menu')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->menu->name ?? 'Menu Terhapus',
                    'sold' => $item->sold,
                    'revenue' => $item->revenue,
                ];
            });

        return view('penjual.reports.index', compact('orders', 'metrics', 'seller', 'chartData', 'topMenus'));
    }

    public function exportPdf(Request $request)
    {
        $seller = Auth::user();
        $orders = $this->filteredOrders($seller->stand_id, $request)->get();
        // Assume view 'penjual.reports.pdf' exists or create it. Existing code referenced it.
        $pdf = Pdf::loadView('penjual.reports.pdf', compact('orders', 'seller'))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-pesanan.pdf');
    }

    public function exportExcel(Request $request)
    {
        $seller = Auth::user();
        $orders = $this->filteredOrders($seller->stand_id, $request)->with('user')->get();
        return Excel::download(new OrdersExport($orders), 'laporan-pesanan.xlsx');
    }

    private function filteredOrders(int $standId, Request $request)
    {
        $from = $request->input('from') ? Carbon::parse($request->input('from'))->startOfDay() : Carbon::now()->startOfMonth();
        $to = $request->input('to') ? Carbon::parse($request->input('to'))->endOfDay() : Carbon::now()->endOfDay();

        return Order::with(['user', 'items.menu'])
            ->where('stand_id', $standId)
            ->whereNotIn('order_status', ['expired'])
            ->whereBetween('created_at', [$from, $to])
            ->latest();
    }
}
