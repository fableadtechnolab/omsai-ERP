<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ProductController extends Controller
{
    /* -------------------------------------------------
     | 🔹 Helpers
     -------------------------------------------------*/

    private function resolveBranchId()
    {
        $user       = auth()->user();
        $role       = strtolower($user->role ?? '');
        $subAdminId = session('selectedSubAdminId');

        return match ($role) {
            'sub-admin' => $user->id,
            'staff'     => $user->branch_id,
            'admin'     => $subAdminId ?: $user->id,
            default     => $user->id,
        };
    }

    private function getCategoriesData($branchId)
    {
        return [
            'categories' => Category::where('isDeleted', 0)
                ->where('branch_id', $branchId)
                ->get(),
        ];
    }

    /* -------------------------------------------------
     | 🔹 Product List
     -------------------------------------------------*/
    public function product_list()
    {
        $branchId = $this->resolveBranchId();
        $data     = $this->getCategoriesData($branchId);

        return view('product/productlist', $data);
    }

    /* -------------------------------------------------
     | 🔹 Add Product
     -------------------------------------------------*/
    public function add_product()
    {
        $branchId = $this->resolveBranchId();
        $data     = $this->getCategoriesData($branchId);
        $units    = Unit::where('is_delete', 0)
            ->where('created_by', $branchId)
            ->get();

        return view('product/addproduct', compact('units') + $data);
    }

    /* -------------------------------------------------
     | 🔹 Edit Product
     -------------------------------------------------*/
    public function plan_list()
    {
        return view('plans.planlist');
    }

    public function add_plan()
    {
        return view('plans.addplan');
    }

    public function edit_plan($id)
    {
        return view('plans.editplan', [
            'view_id' => $id,
        ]);
    }

    public function edit_product($id)
    {
        $product = Product::with(['category', 'brand'])->findOrFail($id);

        $branchId = $this->resolveBranchId();
        $data     = $this->getCategoriesData($branchId);
        $units = Unit::where('is_delete', 0)
            ->where('created_by', $branchId)
            ->get();
        return view('product/editproduct', array_merge(
            ['product' => $product, 'units' => $units],
            $data
        ));
    }

    /* -------------------------------------------------
     | 🔹 Product Detail (legacy)
     -------------------------------------------------*/
    public function product_detail($id)
    {
        return view('product/product-details', [
            'view_id' => $id,
        ]);
    }

    /* -------------------------------------------------
     | 🔹 Product Import
     -------------------------------------------------*/
    public function product_import()
    {
        return view('product/importproduct');
    }

    public function download_product_import_sample(string $format)
    {
        $format = strtolower($format);
        $allowedFormats = ['csv', 'txt', 'xlsx'];

        if (!in_array($format, $allowedFormats, true)) {
            abort(404);
        }

        $headers = [
            'Material Name',
            'Category',
            'HSN Code',
            'GST Option',
            'Product GST',
            'Quantity',
            'Unit',
            'Price',
            'Status',
            'Availability',
            'Barcode',
            'Description',
        ];

        $sampleRows = [
            [
                'Sample Material',
                'Cable',
                'HSN001',
                'without_gst',
                '',
                10,
                'pcs',
                150.75,
                'active',
                'in_stock',
                'PRD10001',
                'Sample product description',
            ],
            [
                'Router Battery',
                'Battery',
                'HSN002',
                'with_gst',
                '18',
                5,
                'pcs',
                799,
                'active',
                'in_stock',
                'PRD10002',
                'Sample with GST by rate',
            ],
        ];

        if ($format === 'xlsx') {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->fromArray(array_merge([$headers], $sampleRows), null, 'A1');

            foreach (range('A', 'L') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }

            return response()->streamDownload(function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            }, 'Product_Import_Sample.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        $delimiter = $format === 'txt' ? "\t" : ',';
        $fileName = $format === 'txt' ? 'Product_Import_Sample.txt' : 'Product_Import_Sample.csv';

        return response()->streamDownload(function () use ($headers, $sampleRows, $delimiter) {
            $output = fopen('php://output', 'w');
            fputcsv($output, $headers, $delimiter);
            foreach ($sampleRows as $row) {
                fputcsv($output, $row, $delimiter);
            }
            fclose($output);
        }, $fileName, [
            'Content-Type' => $format === 'txt' ? 'text/plain' : 'text/csv',
        ]);
    }

    /* -------------------------------------------------
     | 🔹 Product View
     -------------------------------------------------*/
    public function product_view($id)
    {
        $product = Product::with(['category', 'brand', 'unit'])->findOrFail($id);

        return view('product/product_view', [
            'product' => $product,
            'view_id' => $id,
        ]);
    }
     public function profitLossReportIndex(Request $request)
    {
        $branchId = $this->resolveBranchId();

        $products = Product::where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->orderBy('name')
            ->get();

        $categories = Category::where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->orderBy('name')
            ->get();

        $vendors = User::where('role', 'vendor')
            ->where('branch_id', $branchId)
            ->where('isDeleted', 0)
            ->orderBy('name')
            ->get();

        $customers = User::where('role', 'customer')
            ->where('branch_id', $branchId)
            ->where('isDeleted', 0)
            ->orderBy('name')
            ->get();

        return view('reports.profit-loss-report', compact('products', 'categories', 'vendors', 'customers'));
    }
}
