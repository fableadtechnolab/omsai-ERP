<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Product;
use App\Models\PurchaseInvoice;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function signin(Request $request)
    {
        return view('signin', [
            'loginRole' => $request->query('role'),
        ]);
    }

    public function staffSignin()
    {
        return view('signin', [
            'loginRole' => 'staff',
        ]);
    }
    public function forgetpassword()
    {

        return view('forgetpassword');
    }
    public function subadmin_session(Request $request)
    {
        // dd($request->all());
        $subAdminId = $request->input('subAdminId');
        session(['selectedSubAdminId' => $subAdminId]);
        return response()->json(['status' => 'success']);
    }

    public function dashboard()
    {
        $user = auth()->user();

        
        $BranchID = $this->resolveBranchIdForUser($user);

        $currentYear  = Carbon::now()->year;
        $previousYear = $currentYear - 1;
        $currentMonth = Carbon::now()->month;

        // ✅ Charts
        $salesChartThisMonth    = $this->getSalesDataByMonth($currentMonth, $BranchID);
        $purchaseChartThisMonth = $this->getPurchaseDataByMonth($currentMonth, $BranchID);

        $salesChartthisyear     = $this->getSalesDataByYear($currentYear, $BranchID);
        $salesChartpreviousyear = $this->getSalesDataByYear($previousYear, $BranchID);

        $purchaseChartthisyear     = $this->getPurchaseDataByYear($currentYear, $BranchID);
        $purchaseChartpreviousyear = $this->getPurchaseDataByYear($previousYear, $BranchID);

        // ✅ Totals (branch-wise)
        $totalPurchaseAmount = PurchaseInvoice::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->sum('grand_total');

        $totalSalesAmount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('entry_type', 'package')
            ->sum('total_amount');

        $totalExpenseAmount = Expense::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->sum('amount');

        // ✅ Counts
        $customerCount = User::where('role', 'customer')
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();

        $vendorCount = User::where('role', 'vendor')
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();

        $purchaseInvoiceCount = PurchaseInvoice::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->count();

        $salesInvoiceCount = Order::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('entry_type', 'package')
            ->count();

        // ✅ Recent products (branch-wise)
        $recentProducts = Product::where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->latest()
            ->take(4)
            ->get();

        // ✅ Latest Sales (Package Bills only)
        $latestSales = DB::table('orders')
            ->where('orders.isDeleted', '!=', 1)
            ->where('orders.branch_id', $BranchID)
            ->where('orders.entry_type', 'package')

        // join ONE order item per order
            ->joinSub(
                DB::table('order_items')
                    ->selectRaw('MIN(id) as id, order_id')
                    ->where('isDeleted', '!=', 1)
                    ->groupBy('order_id'),
                'oi',
                function ($join) {
                    $join->on('orders.id', '=', 'oi.order_id');
                }
            )

            ->join('order_items', 'order_items.id', '=', 'oi.id')
            ->leftJoin('users as u', 'orders.user_id', '=', 'u.id')

            ->join('products', function ($join) {
                $join->on('order_items.product_id', '=', 'products.id')
                    ->where('products.isDeleted', '!=', 1);
            })
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')

            ->select(
                'orders.id as order_id',
                'orders.order_number',
                'orders.created_at as order_date',
                'orders.total_amount',
                'orders.payment_method',
                'u.name as customer_name',

                'products.id as product_id',
                'products.name as product_name',
                'products.SKU as product_code',
                'products.images',

                'brands.name as brand_name',
                'categories.name as category_name'
            )
            ->orderBy('orders.created_at', 'desc')
            ->limit(4)
            ->get();

        $latestPurchases = DB::table('purchase_invoice as pi')
            ->where('pi.isDeleted', '!=', 1)
            ->where('pi.branch_id', '=', $BranchID)

            // join ONE purchase item per invoice
            ->joinSub(
                DB::table('purchases')
                    ->selectRaw('MIN(id) as id, invoice_id')
                    ->where('isDeleted', '!=', 1)
                    ->groupBy('invoice_id'),
                'p',
                function ($join) {
                    $join->on('pi.id', '=', 'p.invoice_id');
                }
            )

            ->join('purchases as pur', 'pur.id', '=', 'p.id')
            ->leftJoin('users as u', 'pi.vendor_id', '=', 'u.id')

            ->leftJoin('products as pr', function ($join) {
                $join->on('pr.id', '=', 'pur.item')
                    ->where('pr.isDeleted', '!=', 1);
            })
            ->leftJoin('brands as br', 'pr.brand_id', '=', 'br.id')
            ->leftJoin('categories as cat', 'pr.category_id', '=', 'cat.id')

            ->select(
                'pi.id as invoice_id',
                'pi.invoice_number',
                'pi.bill_no',
                'pi.grand_total',
                'pi.created_at as purchase_date',
                'u.name as vendor_name',

                'pr.id as product_id',
                'pr.name as product_name',
                'pr.SKU as product_code',
                'pr.images',

                'br.name as brand_name',
                'cat.name as category_name'
            )
            ->orderBy('pi.created_at', 'desc')
            ->limit(4)
            ->get();

        // ✅ Monthly Sales Chart (Package Bills only)
        $salesData = DB::table('order_items')
            ->join('orders', function ($join) use ($BranchID) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', '=', $BranchID)
                    ->where('orders.entry_type', '=', 'package');
            })
            ->where('order_items.isDeleted', '!=', 1)
            ->select(DB::raw("MONTH(order_items.created_at) as month"), DB::raw("SUM(order_items.total_amount) as total"))
            ->groupBy(DB::raw("MONTH(order_items.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        // ✅ Monthly Purchase Chart
        $purchasesData = DB::table('purchases')
            ->leftJoin('purchase_invoice', function ($join) use ($BranchID) {
                $join->on('purchase_invoice.id', '=', 'purchases.invoice_id')
                    ->where('purchase_invoice.isDeleted', '!=', 1)
                    ->where('purchase_invoice.branch_id', '=', $BranchID);
            })
            ->where('purchases.isDeleted', '!=', 1)
            ->select(DB::raw("MONTH(purchases.created_at) as month"), DB::raw("SUM(purchases.amount_total) as total"))
            ->groupBy(DB::raw("MONTH(purchases.created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $salesChart    = [];
        $purchaseChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $salesChart[]    = (float) ($salesData[$m] ?? 0);
            $purchaseChart[] = (float) ($purchasesData[$m] ?? 0);
        }

        // ✅ Package data from order_items
        $today = Carbon::today()->format('Y-m-d');
        
        // Active packages: start_date <= today AND end_date >= today
        $activePackagesQuery = DB::table('order_items as oi')
            ->join('products as p', 'oi.product_id', '=', 'p.id')
            ->join('users as u', 'oi.user_id', '=', 'u.id')
            ->join('orders as o', 'oi.order_id', '=', 'o.id')
            ->where('oi.isDeleted', '!=', 1)
            ->where('p.is_plan', 1)
            ->where('o.isDeleted', '!=', 1)
            ->where('o.entry_type', 'package')
            ->where(function ($query) {
                $query->whereNull('o.quotation_status')
                    ->orWhere('o.quotation_status', '!=', 'quotation');
            })
            ->where('oi.branch_id', $BranchID)
            ->where('oi.start_date', '<=', $today)
            ->where('oi.end_date', '>=', $today);

        // For staff users, filter by staff_id
        if ($user->role === 'staff') {
            $activePackagesQuery->where('o.staff_id', $user->id);
        }

        $activePackagesCount = (clone $activePackagesQuery)->count();

        $activePackages = $activePackagesQuery->select(
            'oi.id',
            'oi.start_date',
            'oi.end_date',
            'p.name as package_name',
            'u.name as customer_name',
            'u.username as customer_username'
        )
            ->orderBy('oi.end_date', 'asc')
            ->limit(10)
            ->get();

        // Expired packages: end_date < today
        $expiredPackagesQuery = DB::table('order_items as oi')
            ->join('products as p', 'oi.product_id', '=', 'p.id')
            ->join('users as u', 'oi.user_id', '=', 'u.id')
            ->join('orders as o', 'oi.order_id', '=', 'o.id')
            ->where('oi.isDeleted', '!=', 1)
            ->where('p.is_plan', 1)
            ->where('o.isDeleted', '!=', 1)
            ->where('o.entry_type', 'package')
            ->where(function ($query) {
                $query->whereNull('o.quotation_status')
                    ->orWhere('o.quotation_status', '!=', 'quotation');
            })
            ->where('oi.branch_id', $BranchID)
            ->where('oi.end_date', '<', $today);

        // For staff users, filter by staff_id
        if ($user->role === 'staff') {
            $expiredPackagesQuery->where('o.staff_id', $user->id);
        }

        $expiredPackagesCount = (clone $expiredPackagesQuery)->count();

        $expiredPackages = $expiredPackagesQuery->select(
            'oi.id',
            'oi.product_id',
            'oi.start_date',
            'oi.end_date',
            'p.name as package_name',
            'u.id as customer_id',
            'u.name as customer_name',
            'u.username as customer_username'
        )
            ->orderBy('oi.end_date', 'desc')
            ->limit(10)
            ->get();

        $expiringSoonData = $this->getExpiringSoonPackagesData($BranchID, $user);
        $expiringTomorrowPackagesCount = $expiringSoonData['count'];
        $expiringTomorrowPackages = $expiringSoonData['packages'];
        // ✅ Staff monthly attendance summary (current month)
        $staffMonthlyPresent = 0;
        $staffMonthlyLeave   = 0;
        if ($user->role === 'staff') {
            $staffMonthlyPresent = \App\Models\Attendance::where('user_id', $user->id)
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', Carbon::now()->year)
                ->whereIn('status', ['P', 'H', 'HP'])
                ->count();

            $staffMonthlyLeave = \App\Models\Attendance::where('user_id', $user->id)
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', Carbon::now()->year)
                ->whereIn('status', ['A', 'L'])
                ->count();
        }

        // ✅ Staff-specific: Material Out & Material In data
        $latestMaterialOut      = collect();
        $latestMaterialIn       = collect();
        $totalMaterialOutCount  = 0;
        $totalMaterialInAmount  = 0;
        $totalAttendanceCount   = 0;
        $totalLeaveCount        = 0;
        $staffCanViewMaterialOut = false;
        $staffCanViewMaterialIn  = false;

        if ($user->role === 'staff') {
            // Check user_permissions for Material Out (module_id=2) and Material In (module_id=3)
            $matOutPermission = DB::table('user_permissions')
                ->where('user_id', $user->id)
                ->where('module_id', 2)
                ->first();
            $matInPermission = DB::table('user_permissions')
                ->where('user_id', $user->id)
                ->where('module_id', 3)
                ->first();

            $staffCanViewMaterialOut = (int) ($matOutPermission->view ?? 0) === 1;
            $staffCanViewMaterialIn  = (int) ($matInPermission->view ?? 0) === 1;

            // Total Material Out count (entry_type = 'material', assigned to logged-in staff)
            if ($staffCanViewMaterialOut) {
                $totalMaterialOutCount = DB::table('orders')
                    ->where('isDeleted', '!=', 1)
                    ->where('branch_id', $BranchID)
                    ->where('entry_type', 'material')
                    ->where('staff_id', $user->id)
                    ->count();

                // Latest Material Out (entry_type = 'material', assigned to logged-in staff)
                $latestMaterialOut = DB::table('orders')
                    ->where('orders.isDeleted', '!=', 1)
                    ->where('orders.branch_id', $BranchID)
                    ->where('orders.entry_type', 'material')
                    ->where('orders.staff_id', $user->id)
                    ->joinSub(
                        DB::table('order_items')
                            ->selectRaw('MIN(id) as id, order_id')
                            ->where('isDeleted', '!=', 1)
                            ->groupBy('order_id'),
                        'oi',
                        function ($join) {
                            $join->on('orders.id', '=', 'oi.order_id');
                        }
                    )
                    ->join('order_items', 'order_items.id', '=', 'oi.id')
                    ->leftJoin('users as u', 'orders.user_id', '=', 'u.id')
                    ->leftJoin('products', function ($join) {
                        $join->on('order_items.product_id', '=', 'products.id')
                            ->where('products.isDeleted', '!=', 1);
                    })
                    ->select(
                        'orders.id as order_id',
                        'orders.order_number',
                        'orders.created_at as order_date',
                        'orders.total_amount',
                        'u.name as customer_name',
                        'products.id as product_id',
                        'products.name as product_name',
                        'products.images'
                    )
                    ->orderBy('orders.created_at', 'desc')
                    ->limit(4)
                    ->get();
            }

            // Total Material In amount (purchase_invoice created by logged-in staff)
            if ($staffCanViewMaterialIn) {
                $totalMaterialInAmount = PurchaseInvoice::where('isDeleted', '!=', 1)
                    ->where('branch_id', $BranchID)
                    ->where('created_by', $user->id)
                    ->sum('grand_total');

                // Latest Material In (purchase_invoice created by logged-in staff)
                $latestMaterialIn = DB::table('purchase_invoice as pi')
                    ->where('pi.isDeleted', '!=', 1)
                    ->where('pi.branch_id', '=', $BranchID)
                    ->where('pi.created_by', '=', $user->id)
                    ->joinSub(
                        DB::table('purchases')
                            ->selectRaw('MIN(id) as id, invoice_id')
                            ->where('isDeleted', '!=', 1)
                            ->groupBy('invoice_id'),
                        'p',
                        function ($join) {
                            $join->on('pi.id', '=', 'p.invoice_id');
                        }
                    )
                    ->join('purchases as pur', 'pur.id', '=', 'p.id')
                    ->leftJoin('users as u', 'pi.vendor_id', '=', 'u.id')
                    ->leftJoin('products as pr', function ($join) {
                        $join->on('pr.id', '=', 'pur.item')
                            ->where('pr.isDeleted', '!=', 1);
                    })
                    ->select(
                        'pi.id as invoice_id',
                        'pi.bill_no',
                        'pi.grand_total',
                        'pi.created_at as purchase_date',
                        'u.name as vendor_name',
                        'pr.id as product_id',
                        'pr.name as product_name',
                        'pr.images'
                    )
                    ->orderBy('pi.created_at', 'desc')
                    ->limit(4)
                    ->get();
            }

            // Staff attendance summary — current month only (HP = half day = 0.5)
            $attendanceRecords = Attendance::where('user_id', $user->id)
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', Carbon::now()->year)
                ->whereIn('status', ['P', 'H', 'HP'])
                ->get(['status']);

            $totalAttendanceCount = $attendanceRecords->sum(function ($record) {
                return in_array($record->status, ['H', 'HP']) ? 0.5 : 1;
            });

            $totalLeaveCount = Attendance::where('user_id', $user->id)
                ->whereMonth('date', $currentMonth)
                ->whereYear('date', Carbon::now()->year)
                ->whereIn('status', ['A', 'L'])
                ->count();
        }

        // ✅ Branch-specific settings
        $settings         = DB::table('settings')->where('branch_id', $BranchID)->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        return view('index', compact(
            'totalPurchaseAmount',
            'totalSalesAmount',
            'totalExpenseAmount',
            'customerCount',
            'vendorCount',
            'purchaseInvoiceCount',
            'salesInvoiceCount',
            'recentProducts',
            'latestSales',
            'latestPurchases',
            'salesChart',
            'purchaseChart',
            'currencySymbol',
            'currencyPosition',
            'salesChartthisyear',
            'salesChartpreviousyear',
            'purchaseChartthisyear',
            'purchaseChartpreviousyear',
            'salesChartThisMonth',
            'purchaseChartThisMonth',
            'activePackages',
            'expiredPackages',
            'activePackagesCount',
            'expiredPackagesCount',
            'expiringTomorrowPackages',
            'expiringTomorrowPackagesCount',
            'staffMonthlyPresent',
            'staffMonthlyLeave',
            'latestMaterialOut',
            'latestMaterialIn',
            'totalMaterialOutCount',
            'totalMaterialInAmount',
            'totalAttendanceCount',
            'totalLeaveCount',
            'staffCanViewMaterialOut',
            'staffCanViewMaterialIn',
        ));
    }

    public function getExpiringSoonPackages(Request $request)
    {
        $user = auth()->user();
        $BranchID = $this->resolveBranchIdForUser($user);
        $expiringSoonData = $this->getExpiringSoonPackagesData($BranchID, $user);

        return response()->json([
            'status' => true,
            'count' => $expiringSoonData['count'],
            'packages' => $expiringSoonData['packages'],
        ]);
    }

    private function resolveBranchIdForUser($user)
    {
        $selectedSubAdminId = session('selectedSubAdminId');

        if (! empty($selectedSubAdminId)) {
            return $selectedSubAdminId;
        }

        if ($user->role === 'staff' && $user->branch_id) {
            return $user->branch_id;
        }

        return $user->id;
    }

    private function getExpiringSoonPackagesData($BranchID, $user)
    {
        $query = $this->buildExpiringSoonPackagesQuery($BranchID, $user);

        $count = (clone $query)->count();
        $packages = $query->select(
            'oi.id',
            'oi.start_date',
            'oi.end_date',
            'p.name as package_name',
            'u.name as customer_name',
            'u.username as customer_username',
            'u.phone as customer_phone'
        )
            ->orderBy('u.name', 'asc')
            ->limit(20)
            ->get();

        return [
            'count' => $count,
            'packages' => $packages,
        ];
    }

    private function buildExpiringSoonPackagesQuery($BranchID, $user)
    {
        $today = Carbon::today()->format('Y-m-d');
        $tomorrow = Carbon::tomorrow()->format('Y-m-d');

        $query = DB::table('order_items as oi')
            ->join('products as p', 'oi.product_id', '=', 'p.id')
            ->join('users as u', 'oi.user_id', '=', 'u.id')
            ->join('orders as o', 'oi.order_id', '=', 'o.id')
            ->where('oi.isDeleted', '!=', 1)
            ->where('p.is_plan', 1)
            ->where('o.isDeleted', '!=', 1)
            ->where('o.entry_type', 'package')
            ->where(function ($innerQuery) {
                $innerQuery->whereNull('o.quotation_status')
                    ->orWhere('o.quotation_status', '!=', 'quotation');
            })
            ->where('oi.branch_id', $BranchID)
            ->where('oi.start_date', '<=', $today)
            ->whereDate('oi.end_date', '>=', $today)
            ->whereDate('oi.end_date', '<=', $tomorrow);

        if ($user->role === 'staff') {
            $query->where('o.staff_id', $user->id);
        }

        return $query;
    }

    private function getSalesDataByMonth($month, $BranchID)
    {
        $salesData = DB::table('orders')
            ->whereMonth('created_at', $month)
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('entry_type', 'package')
            ->select(
                DB::raw("DAY(created_at) as day"),
                DB::raw("SUM(total_amount) as total")
            )
            ->groupBy(DB::raw("DAY(created_at)"))
            ->pluck('total', 'day')
            ->toArray();

        $chartData = [];
        for ($d = 1; $d <= 31; $d++) {
            $chartData[] = (float) ($salesData[$d] ?? 0);
        }
        return $chartData;
    }

    private function getPurchaseDataByMonth($month, $BranchID)
    {
        $purchaseData = DB::table('purchase_invoice')
            ->whereMonth('created_at', $month)
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->select(
                DB::raw("DAY(created_at) as day"),
                DB::raw("SUM(grand_total) as total")
            )
            ->groupBy(DB::raw("DAY(created_at)"))
            ->pluck('total', 'day')
            ->toArray();

        $chartData = [];
        for ($d = 1; $d <= 31; $d++) {
            $chartData[] = (float) ($purchaseData[$d] ?? 0);
        }
        return $chartData;
    }

    private function getSalesDataByYear($year, $BranchID)
    {
        $salesData = DB::table('orders')
            ->whereYear('created_at', $year)
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->where('entry_type', 'package')
            ->select(
                DB::raw("MONTH(created_at) as month"),
                DB::raw("SUM(total_amount) as total")
            )
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[] = (float) ($salesData[$m] ?? 0);
        }
        return $chart;
    }

    private function getPurchaseDataByYear($year, $BranchID)
    {
        $purchaseData = DB::table('purchase_invoice')
            ->whereYear('created_at', $year)
            ->where('isDeleted', '!=', 1)
            ->where('branch_id', $BranchID)
            ->select(
                DB::raw("MONTH(created_at) as month"),
                DB::raw("SUM(grand_total) as total")
            )
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $chart = [];
        for ($m = 1; $m <= 12; $m++) {
            $chart[] = (float) ($purchaseData[$m] ?? 0);
        }
        return $chart;
    }

    public function profile()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }
    public function taxrates()
    {

        return view('taxrates');
    }
    public function currency()
    {
        return view('currency');
    }
    public function ajaxSearch(Request $request)
    {
        $query = $request->get('query');
        $entryType = strtolower((string) $request->get('entry_type', ''));

        $authUser = auth()->user();
        $selectedSubAdminId = session('selectedSubAdminId');

        if (! empty($selectedSubAdminId)) {
            $BranchID = $selectedSubAdminId;
        } elseif ($authUser && $authUser->role === 'staff' && $authUser->branch_id) {
            $BranchID = $authUser->branch_id;
        } elseif ($authUser) {
            $BranchID = $authUser->id;
        } else {
            $BranchID = null;
        }

        $settings = $BranchID
            ? DB::table('settings')->where('branch_id', $BranchID)->first()
            : DB::table('settings')->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        // Search users with role customer or vendor
        $users = User::where('name', 'LIKE', "%{$query}%")
            ->whereIn('role', ['customer', 'vendor'])
            ->when($BranchID, function ($q) use ($BranchID) {
                $q->where('branch_id', $BranchID);
            })
            ->take(10)
            ->get(['id', 'name', 'email', 'profile_image', 'role']);

        // Search products by name/barcode/SKU/serial
        $products = Product::where(function ($q) use ($query, $entryType) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('SKU', 'LIKE', "%{$query}%")
                    ->orWhere('barcode', 'LIKE', "%{$query}%")
                    ->orWhere('serial_no', 'LIKE', "%{$query}%");

                if ($entryType === 'material') {
                    $q->orWhere('serial_no', 'like', '%"' . addcslashes($query, '"\\') . '"%');
                }
            })
            ->where('isDeleted', '!=', 1)
            ->where('status', 'active')
            ->when($entryType === 'package', function ($q) {
                $q->where('is_plan', 1);
            })
            ->when($entryType === 'material', function ($q) {
                $q->where('is_plan', 0);
            })
            ->take(10)
            ->get(['id', 'name', 'price', 'quantity', 'serial_no', 'images', 'category_id', 'gst_option', 'product_gst', 'is_plan', 'plan_duration_days', 'start_date', 'end_date']);

        $usedSerialsByProduct = [];
        if ($entryType === 'material' && $products->isNotEmpty()) {
            $usedRows = DB::table('order_items as oi')
                ->join('orders as o', 'o.id', '=', 'oi.order_id')
                ->whereIn('oi.product_id', $products->pluck('id')->all())
                ->where('o.entry_type', 'material')
                ->where('o.isDeleted', '!=', 1)
                ->where('oi.isDeleted', '!=', 1)
                ->where(function ($q) {
                    $q->whereNull('o.quotation_status')
                        ->orWhere('o.quotation_status', '!=', 'quotation');
                })
                ->whereNotNull('oi.serial_no')
                ->where('oi.serial_no', '!=', '')
                ->select('oi.product_id', 'oi.serial_no')
                ->get();

            foreach ($usedRows as $row) {
                $serial = trim((string) $row->serial_no);
                if ($serial !== '') {
                    $usedSerialsByProduct[(int) $row->product_id][strtolower($serial)] = $serial;
                }
            }
        }

        // Search orders by order number or customer name
        $orders = Order::with('user:id,name')
            ->where('order_number', 'LIKE', "%{$query}%")
            ->orWhereHas('user', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->take(10)
            ->get(['id', 'order_number', 'user_id', 'total_amount', 'payment_status']);

        // Search purchase invoices
        $purchaseInvoices = PurchaseInvoice::where('invoice_number', 'LIKE', "%{$query}%")
            ->take(10)
            ->get(['id', 'invoice_number', 'grand_total']);

        // Helper to format amount
        $formatCurrency = function ($amount) use ($currencySymbol, $currencyPosition) {
            return $currencyPosition === 'left'
                ? $currencySymbol . number_format($amount, 2)
                : number_format($amount, 2) . $currencySymbol;
        };

        $results = [
            'users'             => $users->map(function ($user) {
                return [
                    'id'            => $user->id,
                    'name'          => $user->name,
                    'email'         => $user->email,
                    'profile_image' => $user->profile_image
                        ? asset(env('ImagePath') . 'storage/' . $user->profile_image)
                        : asset(env('ImagePath') . 'admin/assets/img/customer/default.jpg'),
                    'role'          => $user->role,
                ];
            }),
            'products'          => $products->map(function ($product) use ($formatCurrency, $entryType, $usedSerialsByProduct) {
                $imageFileName = null;
                if (! empty($product->images)) {
                    $imagesArray = json_decode($product->images, true);
                    if (is_array($imagesArray) && count($imagesArray) > 0) {
                        $imageFileName = $imagesArray[0];
                    }
                }

                $productSerials = [];
                if (is_array($product->serial_no)) {
                    $productSerials = $product->serial_no;
                } elseif (is_string($product->serial_no) && trim($product->serial_no) !== '') {
                    $decodedSerials = json_decode($product->serial_no, true);
                    if (is_array($decodedSerials)) {
                        $productSerials = $decodedSerials;
                    }
                }

                $productSerials = collect($productSerials)
                    ->map(fn($serial) => trim((string) $serial))
                    ->filter(fn($serial) => $serial !== '')
                    ->unique()
                    ->values()
                    ->all();

                $availableSerialNumbers = $productSerials;
                if ($entryType === 'material') {
                    $usedLookup = $usedSerialsByProduct[(int) $product->id] ?? [];
                    $availableSerialNumbers = collect($productSerials)
                        ->filter(fn($serial) => !isset($usedLookup[strtolower($serial)]))
                        ->values()
                        ->all();
                }

                return [
                    'id'          => $product->id,
                    'name'        => $product->name,
                    'price'       => (float) $product->price,
                    'price_formatted' => $formatCurrency($product->price),
                    'quantity'    => (float) ($product->quantity ?? 0),
                    'category_id' => $product->category_id,
                    'gst_option'  => $product->gst_option,
                    'product_gst' => $product->product_gst,
                    'is_plan'     => (int) ($product->is_plan ?? 0),
                    'plan_duration_days' => $product->plan_duration_days,
                    'start_date'  => $product->start_date,
                    'end_date'    => $product->end_date,
                    'available_serial_numbers' => $availableSerialNumbers,
                    'image'       => $imageFileName ? asset(env('ImagePath') . 'storage/' . $imageFileName) : asset(env('ImagePath') . 'admin/assets/img/product/noimage.png'),
                ];
            })->filter(function ($product) use ($entryType) {
                if ($entryType !== 'material') {
                    return true;
                }

                if ((int) ($product['is_plan'] ?? 0) === 1) {
                    return true;
                }

                return !empty($product['available_serial_numbers']);
            })->values(),
            'orders'            => $orders->map(function ($order) use ($formatCurrency) {
                return [
                    'id'             => $order->id,
                    'order_number'   => $order->order_number,
                    'total_amount'   => $formatCurrency($order->total_amount), // formatted total
                    'payment_status' => $order->payment_status,
                    'user_name'      => $order->user ? $order->user->name : 'N/A',
                ];
            }),
            'purchase_invoices' => $purchaseInvoices->map(function ($invoice) use ($formatCurrency) {
                return [
                    'id'             => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'grand_total'    => $formatCurrency($invoice->grand_total),
                ];
            }),
        ];

        return response()->json($results);
    }

}
