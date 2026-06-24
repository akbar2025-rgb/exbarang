<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\EscrowTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Financial report for sellers — Laporan Keuangan
     */
    public function financial(Request $request)
    {
        $user = auth()->user();
        $year = $request->get('year', now()->year);

        // --- Check if seller has real data ---
        $hasRealData = Order::where('seller_id', $user->id)->exists();

        if ($hasRealData) {
            // === REAL DATA ===
            $grossRevenue    = Order::where('seller_id', $user->id)->where('order_status', 'completed')->sum('amount');
            $totalCommission = Order::where('seller_id', $user->id)->where('order_status', 'completed')->sum('commission');
            $netIncome       = $grossRevenue - $totalCommission;
            $totalShipping   = Order::where('seller_id', $user->id)->where('order_status', 'completed')->sum('shipping_cost');
            $pendingFunds    = Order::where('seller_id', $user->id)->whereIn('order_status', ['processing', 'shipped'])->sum('amount');
            $releasedFunds   = Order::where('seller_id', $user->id)->where('order_status', 'completed')->sum('amount');

            $monthlyData = Order::where('seller_id', $user->id)
                ->where('order_status', 'completed')
                ->whereYear('created_at', $year)
                ->selectRaw('MONTH(created_at) as month, SUM(amount) as revenue, SUM(commission) as commission, COUNT(*) as orders')
                ->groupBy('month')->orderBy('month')->get()->keyBy('month');

            $months = $revenueData = $commissionData = $netData = [];
            for ($m = 1; $m <= 12; $m++) {
                $months[] = date('M', mktime(0, 0, 0, $m, 1));
                $data = $monthlyData->get($m);
                $rev  = $data ? (float) $data->revenue : 0;
                $comm = $data ? (float) $data->commission : 0;
                $revenueData[]    = $rev;
                $commissionData[] = $comm;
                $netData[]        = $rev - $comm;
            }

            $transactions = Order::with(['product.images', 'buyer', 'escrow'])
                ->where('seller_id', $user->id)->latest()->paginate(15);

            $escrowTransactions = EscrowTransaction::whereHas('order', fn($q) => $q->where('seller_id', $user->id))
                ->with('order.product')->latest()->limit(10)->get();

            $isDummy = false;
        } else {
            // === DUMMY DATA ===
            $isDummy = true;

            // Seed random based on user id so numbers are consistent per user
            mt_srand($user->id * 7);

            $grossRevenue    = mt_rand(18_000_000, 45_000_000);
            $totalCommission = (int) ($grossRevenue * 0.07);
            $totalShipping   = mt_rand(800_000, 2_500_000);
            $netIncome       = $grossRevenue - $totalCommission;
            $pendingFunds    = mt_rand(2_000_000, 8_000_000);
            $releasedFunds   = $grossRevenue;

            // Monthly dummy chart data — simulate realistic curve
            $baseRevenues = [1_200_000, 1_800_000, 2_400_000, 3_100_000, 2_700_000, 3_500_000,
                             4_200_000, 3_800_000, 4_600_000, 5_100_000, 4_300_000, 5_400_000];
            $months = $revenueData = $commissionData = $netData = [];
            for ($m = 1; $m <= 12; $m++) {
                $months[] = date('M', mktime(0, 0, 0, $m, 1));
                $jitter   = mt_rand(-300_000, 300_000);
                $rev      = max(0, $baseRevenues[$m - 1] + $jitter);
                $comm     = (int) ($rev * 0.07);
                $revenueData[]    = $rev;
                $commissionData[] = $comm;
                $netData[]        = $rev - $comm;
            }

            // Dummy transaction rows
            $dummyProducts = [
                'iPhone 13 Pro — 128GB Space Grey',
                'Samsung Galaxy S22 — 256GB Phantom Black',
                'MacBook Air M1 — 8GB/256GB Silver',
                'Sony WH-1000XM4 Headphone',
                'iPad Air Gen 5 — 64GB Blue',
                'Canon EOS M50 Mark II Kit',
                'Nintendo Switch OLED White',
                'DJI Mini 3 Drone',
                'Kindle Paperwhite Gen 11',
                'Apple Watch Series 7 — 45mm',
                'GoPro Hero 11 Black',
                'Logitech MX Master 3 Mouse',
            ];
            $dummyBuyers  = ['Reza A.', 'Sinta M.', 'Fajar H.', 'Dewi R.', 'Budi S.', 'Nisa K.', 'Andi P.', 'Luna W.'];
            $statuses     = ['completed', 'completed', 'completed', 'completed', 'shipped', 'processing', 'cancelled'];
            $couriers     = ['J&T Express', 'JNE', 'SiCepat', 'AnterAja', 'Pos Indonesia'];
            $payMethods   = ['transfer_bank', 'dompet_digital', 'transfer_bank', 'dompet_digital'];

            $dummyOrders = collect();
            $baseDate    = now()->subMonths(11);
            for ($i = 0; $i < 15; $i++) {
                mt_srand($user->id * 13 + $i);
                $productTitle  = $dummyProducts[$i % count($dummyProducts)];
                $amount        = mt_rand(350_000, 8_500_000);
                $commission    = (int) ($amount * 0.07);
                $shippingCost  = mt_rand(9_000, 45_000);
                $statusKey     = $statuses[$i % count($statuses)];
                $orderDate     = $baseDate->copy()->addDays($i * 8 + mt_rand(0, 5));

                $dummyOrders->push((object) [
                    'order_number'  => 'EXB-' . $orderDate->format('Ymd') . '-' . strtoupper(substr(md5($i . $user->id), 0, 6)),
                    'product_title' => $productTitle,
                    'buyer_name'    => $dummyBuyers[$i % count($dummyBuyers)],
                    'amount'        => $amount,
                    'commission'    => $commission,
                    'shipping_cost' => $shippingCost,
                    'order_status'  => $statusKey,
                    'payment_method'=> $payMethods[$i % count($payMethods)],
                    'courier'       => $couriers[$i % count($couriers)],
                    'created_at'    => $orderDate,
                    'net'           => $amount - $commission,
                    'status_label'  => match($statusKey) {
                        'completed'  => 'Selesai',
                        'shipped'    => 'Dikirim',
                        'processing' => 'Diproses',
                        'cancelled'  => 'Dibatalkan',
                        default      => $statusKey,
                    },
                ]);
            }

            $transactions       = $dummyOrders;
            $escrowTransactions = collect();
        }

        return view('pages.seller.financial-report', compact(
            'user', 'grossRevenue', 'totalCommission', 'netIncome', 'totalShipping',
            'pendingFunds', 'releasedFunds', 'months', 'revenueData', 'commissionData',
            'netData', 'transactions', 'escrowTransactions', 'year', 'isDummy'
        ));
    }

    /**
     * Sales report — Laporan Penjualan
     */
    public function sales(Request $request)
    {
        $user = auth()->user();
        $year = $request->get('year', now()->year);

        // Total sales count
        $totalSales = Order::where('seller_id', $user->id)
            ->where('order_status', 'completed')
            ->count();

        // Total revenue
        $totalRevenue = Order::where('seller_id', $user->id)
            ->where('order_status', 'completed')
            ->sum('amount');

        // Average order value
        $avgOrderValue = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        // Sales by month
        $monthlySales = Order::where('seller_id', $user->id)
            ->whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count, SUM(amount) as revenue')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $salesMonths = [];
        $salesCountData = [];
        $salesRevenueData = [];
        for ($m = 1; $m <= 12; $m++) {
            $salesMonths[] = date('M', mktime(0, 0, 0, $m, 1));
            $data = $monthlySales->get($m);
            $salesCountData[] = $data ? $data->count : 0;
            $salesRevenueData[] = $data ? (float) $data->revenue : 0;
        }

        // Top selling products
        $topProducts = Product::where('user_id', $user->id)
            ->where('status', 'sold')
            ->withCount(['orders' => function ($q) {
                $q->where('order_status', 'completed');
            }])
            ->with(['images', 'category'])
            ->having('orders_count', '>', 0)
            ->orderByDesc('orders_count')
            ->limit(5)
            ->get();

        // Sales by category
        $salesByCategory = Order::where('seller_id', $user->id)
            ->where('order_status', 'completed')
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category, COUNT(*) as count, SUM(orders.amount) as revenue')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('revenue')
            ->get();

        // Order status distribution
        $statusDist = Order::where('seller_id', $user->id)
            ->selectRaw('order_status, COUNT(*) as count')
            ->groupBy('order_status')
            ->pluck('count', 'order_status');

        // Recent orders
        $recentOrders = Order::with(['product.images', 'buyer'])
            ->where('seller_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('pages.seller.sales-report', compact(
            'user', 'totalSales', 'totalRevenue', 'avgOrderValue',
            'salesMonths', 'salesCountData', 'salesRevenueData',
            'topProducts', 'salesByCategory', 'statusDist', 'recentOrders', 'year'
        ));
    }

    /**
     * Shipping tracking for buyers — Track Pengiriman
     */
    public function tracking(Request $request)
    {
        $user = auth()->user();

        if ($request->filled('order_number')) {
            $order = Order::with(['product.images', 'seller', 'escrow'])
                ->where('buyer_id', $user->id)
                ->where('order_number', 'LIKE', '%' . $request->order_number . '%')
                ->first();

            if (!$order) {
                return back()->with('error', 'Pesanan tidak ditemukan. Periksa kembali nomor pesanan Anda.');
            }

            return redirect()->route('tracking.detail', $order->id);
        }

        // Show all buyer orders (all have shipping_status, defaults to 'waiting')
        $trackableOrders = Order::with(['product.images', 'seller'])
            ->where('buyer_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('pages.orders.tracking', compact('trackableOrders'));
    }

    /**
     * Tracking detail for a specific order
     */
    public function trackingDetail($id)
    {
        $user = auth()->user();

        $order = Order::with(['product.images', 'seller', 'escrow'])
            ->where('buyer_id', $user->id)
            ->findOrFail($id);

        // Build tracking timeline
        $timeline = [];

        $timeline[] = [
            'step' => 'order_placed',
            'title' => 'Pesanan Dibuat',
            'description' => 'Pesanan Anda telah dibuat dan menunggu pembayaran.',
            'icon' => 'fa-shopping-cart',
            'completed' => true,
            'date' => $order->created_at,
        ];

        $timeline[] = [
            'step' => 'payment_confirmed',
            'title' => 'Pembayaran Dikonfirmasi',
            'description' => 'Pembayaran berhasil. Dana ditahan di escrow.',
            'icon' => 'fa-shield-alt',
            'completed' => $order->paid_at !== null,
            'date' => $order->paid_at,
        ];

        $timeline[] = [
            'step' => 'processing',
            'title' => 'Pesanan Diproses',
            'description' => 'Penjual sedang menyiapkan barang untuk dikirim.',
            'icon' => 'fa-box',
            'completed' => in_array($order->order_status, ['processing', 'shipped', 'completed']),
            'date' => $order->paid_at,
        ];

        $timeline[] = [
            'step' => 'shipped',
            'title' => 'Barang Dikirim',
            'description' => 'Barang telah dikirim via ' . $order->shipping_courier . ($order->tracking_number ? ' (Resi: ' . $order->tracking_number . ')' : ''),
            'icon' => 'fa-truck',
            'completed' => in_array($order->order_status, ['shipped', 'completed']),
            'date' => $order->shipped_at,
        ];

        $timeline[] = [
            'step' => 'in_transit',
            'title' => 'Dalam Perjalanan',
            'description' => 'Paket sedang dalam perjalanan ke alamat tujuan.',
            'icon' => 'fa-route',
            'completed' => in_array($order->shipping_status, ['in_transit', 'delivered']) || $order->order_status === 'completed',
            'date' => $order->shipped_at ? $order->shipped_at->addHours(rand(6, 24)) : null,
        ];

        $timeline[] = [
            'step' => 'delivered',
            'title' => 'Paket Diterima',
            'description' => 'Paket telah sampai di tujuan. Silakan konfirmasi penerimaan.',
            'icon' => 'fa-home',
            'completed' => $order->order_status === 'completed',
            'date' => $order->delivered_at,
        ];

        // Calculate estimated delivery
        $estimatedDelivery = null;
        if ($order->shipped_at && $order->order_status !== 'completed') {
            $estimatedDelivery = $order->shipped_at->addDays(rand(2, 5));
        }

        // Simulated courier tracking checkpoints
        $courierCheckpoints = [];
        if ($order->shipped_at) {
            $courierCheckpoints = [
                ['time' => $order->shipped_at->format('d M Y, H:i'), 'location' => $order->seller->city ?? 'Gudang', 'status' => 'Paket diterima oleh kurir ' . $order->shipping_courier],
                ['time' => $order->shipped_at->addHours(rand(3, 8))->format('d M Y, H:i'), 'location' => 'Sorting Center', 'status' => 'Paket dalam proses sortir'],
                ['time' => $order->shipped_at->addHours(rand(12, 24))->format('d M Y, H:i'), 'location' => 'Transit Hub', 'status' => 'Paket diteruskan ke kota tujuan'],
                ['time' => $order->shipped_at->addDays(rand(1, 3))->format('d M Y, H:i'), 'location' => $user->city ?? 'Kota Tujuan', 'status' => 'Paket tiba di kota tujuan'],
            ];

            if ($order->order_status === 'completed') {
                $courierCheckpoints[] = [
                    'time' => $order->delivered_at?->format('d M Y, H:i') ?? now()->format('d M Y, H:i'),
                    'location' => $user->city ?? 'Alamat Tujuan',
                    'status' => 'Paket berhasil diterima',
                ];
            }
        }

        // Map coordinates for Leaflet.js
        $mapCoordinates = $this->getMapCoordinates($order, $user);

        return view('pages.orders.tracking-detail', compact(
            'order', 'timeline', 'estimatedDelivery', 'courierCheckpoints', 'mapCoordinates'
        ));
    }

    /**
     * Generate map coordinates for tracking visualization
     */
    private function getMapCoordinates($order, $user): array
    {
        // Indonesian city coordinates (simulated)
        $cityCoords = [
            'Jakarta' => [-6.2088, 106.8456],
            'Bandung' => [-6.9175, 107.6191],
            'Surabaya' => [-7.2575, 112.7521],
            'Medan' => [3.5952, 98.6722],
            'Semarang' => [-6.9666, 110.4196],
            'Makassar' => [-5.1477, 119.4327],
            'Palembang' => [-2.9761, 104.7754],
            'Yogyakarta' => [-7.7956, 110.3695],
            'Denpasar' => [-8.6500, 115.2167],
            'Malang' => [-7.9666, 112.6326],
            'Bekasi' => [-6.2349, 106.9896],
            'Tangerang' => [-6.1702, 106.6403],
            'Depok' => [-6.4025, 106.7942],
            'Bogor' => [-6.5971, 106.8060],
        ];

        $sellerCity = $order->seller->city ?? 'Jakarta';
        $buyerCity = $user->city ?? 'Bandung';

        $origin = $cityCoords[$sellerCity] ?? [-6.2088, 106.8456];
        $destination = $cityCoords[$buyerCity] ?? [-6.9175, 107.6191];

        // Calculate current position based on order status
        $progress = match($order->order_status) {
            'processing' => 0.1,
            'shipped' => 0.5,
            'completed' => 1.0,
            default => 0.0,
        };

        // Generate intermediate checkpoint coordinates
        $sortingCenter = [
            ($origin[0] + $destination[0]) * 0.35 + $origin[0] * 0.65 - $origin[0],
            ($origin[1] + $destination[1]) * 0.35 + $origin[1] * 0.65 - $origin[1],
        ];
        $sortingCenter = [
            $origin[0] + ($destination[0] - $origin[0]) * 0.3,
            $origin[1] + ($destination[1] - $origin[1]) * 0.3 + 0.05,
        ];

        $transitHub = [
            $origin[0] + ($destination[0] - $origin[0]) * 0.65,
            $origin[1] + ($destination[1] - $origin[1]) * 0.65 - 0.03,
        ];

        $currentLat = $origin[0] + ($destination[0] - $origin[0]) * $progress;
        $currentLng = $origin[1] + ($destination[1] - $origin[1]) * $progress;

        $points = [
            [
                'lat' => $origin[0],
                'lng' => $origin[1],
                'label' => 'Pengirim — ' . $sellerCity,
                'status' => 'Paket diambil kurir ' . ($order->shipping_courier ?? 'J&T'),
                'is_current' => false,
            ],
            [
                'lat' => $sortingCenter[0],
                'lng' => $sortingCenter[1],
                'label' => 'Sorting Center',
                'status' => 'Paket dalam proses sortir',
                'is_current' => false,
            ],
        ];

        if ($progress >= 0.5) {
            $points[] = [
                'lat' => $transitHub[0],
                'lng' => $transitHub[1],
                'label' => 'Transit Hub',
                'status' => 'Paket diteruskan ke kota tujuan',
                'is_current' => $progress < 0.8,
            ];
        }

        if ($progress > 0 && $progress < 1.0) {
            $points[] = [
                'lat' => $currentLat,
                'lng' => $currentLng,
                'label' => '📦 Posisi Paket Saat Ini',
                'status' => 'Dalam perjalanan ke ' . $buyerCity,
                'is_current' => true,
            ];
        }

        $points[] = [
            'lat' => $destination[0],
            'lng' => $destination[1],
            'label' => 'Tujuan — ' . $buyerCity,
            'status' => $order->order_status === 'completed' ? 'Paket telah diterima ✅' : 'Menunggu kedatangan paket',
            'is_current' => $order->order_status === 'completed',
        ];

        return $points;
    }
}
