<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Invoice;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type', 'user');
        $filter = $request->input('filter', 'all'); // default to all
        $page = $request->input('page', 1);
        $data = [];

        if ($type === 'user') {
            $data['kpis'] = $this->getUserKPIs($filter);
            $data['table'] = $this->getUserTableData($filter, $page);
            $data['chart'] = $this->getUserChartData($filter);
            $data['filter'] = $filter;
        } elseif ($type === 'invoice') {
            $data['kpis'] = $this->getInvoiceKPIs($filter);
            $data['table'] = $this->getInvoiceTableData($filter, $page);
            $data['chart'] = $this->getInvoiceChartData($filter);
            $data['filter'] = $filter;

            // Add status summary
            $statusSummary = $this->getInvoiceStatusSummary($filter);
            $data['status_summary'] = $statusSummary;
        } elseif ($type === 'shop') {
            // KPIs
            $shops = \App\Models\Shop::with(['invoices'])->get();
            $total_active_shops = $shops->count();
            $total_invoices = 0;
            $gross_revenue = 0;
            $net_revenue = 0;
            $top_shop = null;
            $shop_stats = [];

            // Filter invoices by period (same as invoice)
            $filteredInvoices = $this->filterInvoicesByPeriod(\App\Models\Invoice::query(), $filter)->get();

            // Group invoices by shop
            $shopInvoices = [];
            foreach ($filteredInvoices as $inv) {
                $shopId = $inv->shop_id;
                if (!isset($shopInvoices[$shopId])) $shopInvoices[$shopId] = [];
                $shopInvoices[$shopId][] = $inv;
            }

            foreach ($shops as $shop) {
                $invoices = isset($shopInvoices[$shop->id]) ? $shopInvoices[$shop->id] : [];
                $invoice_count = count($invoices);
                $shop_gross = collect($invoices)->sum('subtotal');
                $shop_net = collect($invoices)->sum('total_price');
                $total_invoices += $invoice_count;
                $gross_revenue += $shop_gross;
                $net_revenue += $shop_net;
                $shop_stats[] = [
                    'name' => $shop->name,
                    'invoices' => $invoice_count,
                    'gross_revenue' => $shop_gross,
                    'net_revenue' => $shop_net,
                    'avg_invoice' => $invoice_count > 0 ? round($shop_gross / $invoice_count, 2) : 0,
                ];
            }

            // Top shop by revenue
            $top_shop_row = collect($shop_stats)->sortByDesc('gross_revenue')->first();
            $top_shop = $top_shop_row ? $top_shop_row['name'] : 'N/A';

            // Chart data
            $top10 = collect($shop_stats)->sortByDesc('gross_revenue')->take(10);
            $bar_labels = $top10->pluck('name')->values()->all();
            $bar_data = $top10->pluck('gross_revenue')->values()->all();

            // Pie chart: Top 5 shops, rest as "Others"
            $top5 = collect($shop_stats)->sortByDesc('gross_revenue')->take(5);
            $pie_labels = $top5->pluck('name')->values()->all();
            $pie_data = $top5->pluck('gross_revenue')->values()->all();
            $others_revenue = $gross_revenue - array_sum($pie_data);
            if ($others_revenue > 0) {
                $pie_labels[] = 'Others';
                $pie_data[] = $others_revenue;
            }

            // Bar chart: invoices grouped by period for Top 5 shops or overall
            $filter_period = $filter ?? 'all';
            $bar_period_labels = [];
            $bar_period_data = [];
            $shop_ids = $top5->pluck('name')->all();
            $period_format = 'Y-m-d';
            if ($filter_period === 'monthly') $period_format = 'Y-m';
            if ($filter_period === 'yearly') $period_format = 'Y';

            $grouped = [];
            foreach ($filteredInvoices as $inv) {
                $shop_name = $inv->shop ? $inv->shop->name : 'N/A';
                if (!in_array($shop_name, $shop_ids)) continue;
                $period = $inv->created_at->format($period_format);
                if (!isset($grouped[$shop_name])) $grouped[$shop_name] = [];
                if (!isset($grouped[$shop_name][$period])) $grouped[$shop_name][$period] = 0;
                $grouped[$shop_name][$period] += $inv->subtotal;
            }
            // Prepare bar chart data
            $all_periods = collect($grouped)->flatMap(function($periods){ return array_keys($periods); })->unique()->sort()->values()->all();
            $bar_period_labels = $all_periods;
            foreach ($shop_ids as $shop_name) {
                $data = [];
                foreach ($bar_period_labels as $period) {
                    $data[] = isset($grouped[$shop_name][$period]) ? $grouped[$shop_name][$period] : 0;
                }
                $bar_period_data[] = [
                    'label' => $shop_name,
                    'data' => $data,
                ];
            }

            // Pagination for shop table
            $page = $page ?? 1;
            $perPage = 10;
            $offset = ($page - 1) * $perPage;
            $paginated = array_slice($shop_stats, $offset, $perPage);
            $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
                $paginated,
                count($shop_stats),
                $perPage,
                $page,
                ['path' => url()->current(), 'query' => request()->query()]
            );

            $data['kpis'] = [
                'total_active_shops' => $total_active_shops,
                'total_invoices' => $total_invoices,
                'gross_revenue' => $gross_revenue,
                'net_revenue' => $net_revenue,
                'top_shop' => $top_shop,
            ];
            $data['table'] = $paginator;
            $data['chart'] = [
                'bar_labels' => $bar_labels,
                'bar_data' => $bar_data,
                'pie_labels' => $pie_labels,
                'pie_data' => $pie_data,
                'line_labels' => $bar_period_labels,
                'line_data' => $bar_period_data,
            ];
            $data['filter'] = $filter_period;
        }

        return view('admin.report', [
            'type' => $type,
            'data' => $data,
        ]);
    }

    // Get KPIs for users with filter
    protected function getUserKPIs($filter = 'all')
    {
        $user_count = User::where('role', 'user')->count();
        $admin_count = User::where('role', 'admin')->count();
        $total_active_users = $user_count + $admin_count;

        $invoiceQuery = $this->filterInvoicesByPeriod(Invoice::query(), $filter);
        $total_invoices_handled = $invoiceQuery->count();
        $total_revenue = $invoiceQuery->sum('advance');

        $top_user = User::with(['invoices' => function($q) use ($filter) {
                $this->filterInvoicesByPeriod($q, $filter);
            }])
            ->get()
            ->sortByDesc(function($user) {
                return $user->invoices->sum('advance');
            })->first();

        return [
            'total_active_users' => $total_active_users,
            'total_invoices_handled' => $total_invoices_handled,
            'total_revenue' => $total_revenue,
            'top_user' => $top_user ? $top_user->name : 'N/A',
        ];
    }

    // Get table data for users with filter and pagination
    protected function getUserTableData($filter = 'all', $page = 1)
    {
        $users = User::with(['invoices' => function($q) use ($filter) {
            $this->filterInvoicesByPeriod($q, $filter);
        }])->get();

        $table = [];
        foreach ($users as $user) {
            $invoice_count = $user->invoices->count();
            $total_revenue = $user->invoices->sum('advance');
            $avg_invoice = $invoice_count > 0 ? round($total_revenue / $invoice_count, 2) : 0;
            $table[] = [
                'name' => $user->name,
                'invoices' => $invoice_count,
                'revenue' => $total_revenue,
                'avg_invoice' => $avg_invoice,
            ];
        }
        // Manual pagination for array
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        $paginated = array_slice($table, $offset, $perPage);
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginated,
            count($table),
            $perPage,
            $page,
            ['path' => url()->current(), 'query' => request()->query()]
        );
        return $paginator;
    }

    // Get chart data for users with filter
    protected function getUserChartData($filter = 'all')
    {
        $users = User::with(['invoices' => function($q) use ($filter) {
            $this->filterInvoicesByPeriod($q, $filter);
        }])->get();
        $labels = [];
        $revenues = [];
        $invoice_counts = [];
        foreach ($users as $user) {
            $labels[] = $user->name;
            $revenues[] = $user->invoices->sum('advance');
            $invoice_counts[] = $user->invoices->count();
        }
        return [
            'labels' => $labels,
            'revenues' => $revenues,
            'invoice_counts' => $invoice_counts,
        ];
    }

    // Invoice KPIs
    protected function getInvoiceKPIs($filter = 'daily')
    {
        $invoiceQuery = $this->filterInvoicesByPeriod(Invoice::query(), $filter);
        $total_invoices = $invoiceQuery->count();
        $total_revenue = $invoiceQuery->sum('advance');
        $gross_revenue = $invoiceQuery->sum('subtotal');
        $net_revenue = $gross_revenue - $total_revenue;
        $avg_invoice_value = $total_invoices > 0 ? round($total_revenue / $total_invoices, 2) : 0;
        $top_invoice = $invoiceQuery->orderByDesc('advance')->first();

        return [
            'total_invoices' => $total_invoices,
            'total_revenue' => $total_revenue,
            'gross_revenue' => $gross_revenue,
            'net_revenue' => $net_revenue,
            'avg_invoice_value' => $avg_invoice_value,
            'top_invoice' => $top_invoice ? $top_invoice->invoice_number : 'N/A',
        ];
    }

    // Invoice Table Data
    protected function getInvoiceTableData($filter = 'all', $page = 1)
    {
        $invoices = $this->filterInvoicesByPeriod(Invoice::with(['user', 'shop']), $filter)->get();
        $table = [];
        foreach ($invoices as $invoice) {
            $table[] = [
                'id' => $invoice->invoice_number,
                'user' => $invoice->user ? $invoice->user->name : 'N/A',
                'shop' => $invoice->shop ? $invoice->shop->name : 'N/A',
                'date' => $invoice->created_at->toDateString(),
                'status' => ucfirst($invoice->status),
                'total' => $invoice->advance,
            ];
        }
        // Manual pagination for array
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        $paginated = array_slice($table, $offset, $perPage);
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginated,
            count($table),
            $perPage,
            $page,
            ['path' => url()->current(), 'query' => request()->query()]
        );
        return $paginator;
    }

    // Invoice Chart Data
    protected function getInvoiceChartData($filter = 'daily')
    {
        $invoices = $this->filterInvoicesByPeriod(Invoice::with(['user', 'shop']), $filter)->get();

        // Revenue trend by day (or week/month/year based on filter)
        $trend = [];
        foreach ($invoices as $invoice) {
            $dateKey = $invoice->created_at->toDateString();
            if (!isset($trend[$dateKey])) $trend[$dateKey] = 0;
            $trend[$dateKey] += $invoice->advance;
        }

        // Invoices by status
        $statusCounts = [
            'Completed' => 0,
            'Pending' => 0,
            'Partial' => 0,
        ];
        foreach ($invoices as $invoice) {
            $status = ucfirst($invoice->status);
            if (isset($statusCounts[$status])) $statusCounts[$status]++;
        }

        // Invoices by User/Shop
        $userShopCounts = [];
        foreach ($invoices as $invoice) {
            $label = ($invoice->user ? $invoice->user->name : 'N/A') . '/' . ($invoice->shop ? $invoice->shop->name : 'N/A');
            if (!isset($userShopCounts[$label])) $userShopCounts[$label] = 0;
            $userShopCounts[$label]++;
        }

        return [
            'trend_labels' => array_keys($trend),
            'trend_data' => array_values($trend),
            'status_labels' => array_keys($statusCounts),
            'status_data' => array_values($statusCounts),
            'user_shop_labels' => array_keys($userShopCounts),
            'user_shop_data' => array_values($userShopCounts),
        ];
    }

    // Helper to filter invoices by period
    protected function filterInvoicesByPeriod($query, $filter)
    {
        $now = now();
        if ($filter === 'daily') {
            $query->whereDate('created_at', $now->toDateString());
        } elseif ($filter === 'monthly') {
            $query->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year);
        } elseif ($filter === 'yearly') {
            $query->whereYear('created_at', $now->year);
        } elseif ($filter === 'all') {
            // No filter applied, return all invoices
        }
        return $query;
    }

    // Add this new method
    protected function getInvoiceStatusSummary($filter = 'all')
    {
        $invoiceQuery = $this->filterInvoicesByPeriod(\App\Models\Invoice::query(), $filter);
        $total = $invoiceQuery->count();

        $completed = (clone $invoiceQuery)->where('status', 'completed')->count();
        $pending = (clone $invoiceQuery)->where('status', 'pending')->count();
        $partial = (clone $invoiceQuery)->where('status', 'partial')->count();

        return [
            'total' => $total,
            'completed' => [
                'count' => $completed,
                'percent' => $total > 0 ? round($completed / $total * 100, 2) : 0,
            ],
            'pending' => [
                'count' => $pending,
                'percent' => $total > 0 ? round($pending / $total * 100, 2) : 0,
            ],
            'partial' => [
                'count' => $partial,
                'percent' => $total > 0 ? round($partial / $total * 100, 2) : 0,
            ],
        ];
    }
}

