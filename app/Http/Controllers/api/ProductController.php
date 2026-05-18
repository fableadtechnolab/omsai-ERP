<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Purchases;
use App\Models\TaxRate;
use App\Models\Unit;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Milon\Barcode\DNS1D;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private function normalizePlanDateValue($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);
        if ($value === '' || strtolower($value) === 'null') {
            return null;
        }

        foreach (['Y-m-d', 'd/m/Y'] as $format) {
            try {
                $date = Carbon::createFromFormat($format, $value);
                return $date->format('Y-m-d');
            } catch (\Throwable $e) {
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getAllProduct(Request $request)
    {
        $user = Auth::guard('api')->user();

        $branchId = match (strtolower($user->role)) {
            'admin'     => $request->sub_branch_id ?: $user->id,
            'sub-admin' => $user->id,
            'staff'     => $user->branch_id,
            default     => $user->id,
        };

        $perPage = (int) $request->input('per_page', 10);
        $page = (int) $request->input('page', 1);
        $search = trim((string) $request->input('search', ''));
        $shouldPaginate = $request->has('page') || $request->has('per_page') || $request->filled('search');

        $query = Product::query()
            ->select([
                'id',
                'name',
                'SKU',
                'price',
                'quantity',
                'unit_id',
                'category_id',
                'brand_id',
                'branch_id',
                'images',
            ])
            ->with([
                'category:id,name',
                'brand:id,name',
                'unit:id,unit_name',
            ])
            ->where('isDeleted', 0)
            ->where('is_plan', 0)
            // ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->unit_id, fn($q) => $q->where('unit_id', $request->unit_id))
            ->when($request->brand_id, fn($q) => $q->where('brand_id', $request->brand_id))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('SKU', 'LIKE', "%{$search}%")
                        ->orWhere('barcode', 'LIKE', "%{$search}%");
                });
            });

        $pagination = null;

        if ($shouldPaginate) {
            $paginatedProducts = $query
                ->latest('id')
                ->paginate($perPage, ['*'], 'page', $page);

            $products = $paginatedProducts->items();

            $pagination = [
                'current_page' => $paginatedProducts->currentPage(),
                'last_page' => $paginatedProducts->lastPage(),
                'per_page' => $paginatedProducts->perPage(),
                'total' => $paginatedProducts->total(),
                'next_page_url' => $paginatedProducts->nextPageUrl(),
                'prev_page_url' => $paginatedProducts->previousPageUrl(),
            ];
        } else {
            $products = $query
                ->latest('id')
                ->get();
        }

        $settingsQuery = DB::table('settings')
            ->select('low_stock', 'currency_symbol', 'currency_position');

        if ($branchId) {
            $settingsQuery->where('branch_id', $branchId);
        }

        $settings = $settingsQuery->first();

        if (! $settings) {
            $settings = DB::table('settings')
                ->select('low_stock', 'currency_symbol', 'currency_position')
                ->first();
        }

        return response()->json([
            'status'            => true,
            'data'              => $products,
            'pagination'        => $pagination,
            'currencySymbol'    => $settings->currency_symbol ?? '₹',
            'currencyPosition'  => $settings->currency_position ?? 'left',
            'lowStockThreshold' => $settings->low_stock ?? 0,
        ]);
    }

    public function export_product(Request $request)
    {
        $user = Auth::guard('api')->user();

        /* -------------------------------------------------
     | 1️⃣ Resolve Branch ID (single, clean logic)
     -------------------------------------------------*/
        $branchId = match ($user->role) {
            'staff' => $user->branch_id,
            'admin' => $request->selectedSubAdminId ?: $user->id,
            default => $user->id,
        };

        /* -------------------------------------------------
     | 2️⃣ Fetch Products
     -------------------------------------------------*/
        $products = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('units','products.unit_id', '=', 'units.id')
            ->select([
                'products.name as product_name',
                'products.SKU',
                'products.barcode',
                'products.price',
                'products.quantity',
                'products.description',
                'products.created_at',
                'categories.name as category_name',
                'brands.name as brand_name',
                'units.unit_name'
            ])
            ->where('products.isDeleted', 0)
            ->where('products.branch_id', $branchId)
            ->when(
                $request->category_id,
                fn($q) =>
                $q->where('products.category_id', $request->category_id)
            )
            ->when(
                $request->brand_id,
                fn($q) =>
                $q->where('products.brand_id', $request->brand_id)
            )
            ->when(
                $request->unit_id,
                fn($q) =>
                $q->where('products.unit_id', $request->unit_id)
            )
            ->latest('products.id')
            ->get();

        /* -------------------------------------------------
     | 3️⃣ Currency Settings
     -------------------------------------------------*/
        $settings = DB::table('settings')
            ->where('branch_id', $branchId)
            ->first();

        $currencySymbol = trim(
            html_entity_decode($settings->currency_symbol ?? '₹', ENT_QUOTES | ENT_HTML5, 'UTF-8')
        );
        $currencyPosition = $settings->currency_position ?? 'left';

            // Helper function for Indian number formatting
    $formatIndianCurrency = function($amount) {
        if ($amount === null || $amount === '-') return '-';

        $amount = (float)$amount;
        $amount = number_format($amount, 2, '.', '');

        // Split into whole and decimal parts
        $parts = explode('.', $amount);
        $whole = $parts[0];
        $decimal = $parts[1];

        // Indian numbering system formatting
        $lastThree = substr($whole, -3);
        $otherNumbers = substr($whole, 0, -3);

        if ($otherNumbers != '') {
            $otherNumbers = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $otherNumbers);
            $formattedWhole = $otherNumbers . ',' . $lastThree;
        } else {
            $formattedWhole = $lastThree;
        }

        return $formattedWhole . '.' . $decimal;
    };


        /* -------------------------------------------------
     | 4️⃣ Create Excel
     -------------------------------------------------*/
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        // Headers
        $headers = [
            'A1' => 'Materials Name',
            // 'B1' => 'SKU',
            // 'C1' => 'Barcode',
            'B1' => 'Category',
            // 'C1' => 'Brand',
            'C1' => 'Quantity',
            'D1' => 'Unit',
            'E1' => 'Price',
            'F1' => 'Description',
            'G1' => 'Created At',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

          // Set column widths for better readability
    $sheet->getColumnDimension('A')->setWidth(30); // Product Name
    // $sheet->getColumnDimension('B')->setWidth(15); // SKU
    // $sheet->getColumnDimension('C')->setWidth(15); // Barcode
    $sheet->getColumnDimension('B')->setWidth(15); // Category
    // $sheet->getColumnDimension('C')->setWidth(15); // Brand
    $sheet->getColumnDimension('C')->setWidth(12); // Quantity
    $sheet->getColumnDimension('D')->setWidth(12); // Unit
    $sheet->getColumnDimension('E')->setWidth(18); // Price
    $sheet->getColumnDimension('F')->setWidth(30); // Description
    $sheet->getColumnDimension('G')->setWidth(15); // Created At

        // Data
        $row = 2;
        foreach ($products as $product) {
             // Format price with Indian number system
        $formattedPrice = $formatIndianCurrency($product->price);

              $price = $currencyPosition === 'left'
            ? "{$currencySymbol}{$formattedPrice}"
            : "{$formattedPrice}{$currencySymbol}";

            $sheet->fromArray([
                $product->product_name,
                // $product->SKU,
                // $product->barcode,
                $product->category_name ?? '-',
                // $product->brand_name ?? '-',
                $product->quantity ?? '-',
                $product->unit_name ?? '-',
                $price,
                $product->description ?? '-',
                \Carbon\Carbon::parse($product->created_at)->format('d-m-Y'),
            ], null, "A{$row}");
             // Set the price column as text to preserve formatting
        $sheet->getStyle('G' . $row)->getNumberFormat()
              ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

            $row++;
        }

        /* -------------------------------------------------
     | 5️⃣ Save File
     -------------------------------------------------*/
        $fileName     = 'Materials_' . now()->format('Ymd_His') . '.xlsx';
        $folder       = 'product-exports';
        $relativePath = "{$folder}/{$fileName}";

        Storage::disk('public')->makeDirectory($folder);

        $writer = new Xlsx($spreadsheet);
        $writer->save(storage_path("app/public/{$relativePath}"));

        $fileUrl = asset(env('ImagePath') . 'storage/' . $relativePath);

        /* -------------------------------------------------
     | 6️⃣ Response
     -------------------------------------------------*/
        return response()->json([
            'status'    => true,
            'message'   => 'Materials Excel exported successfully.',
            'file_url'  => $fileUrl,
            'file_name' => $fileName,
        ]);
    }

    public function export_product_pdf(Request $request)
    {
        $user = Auth::guard('api')->user();

        /* -------------------------------------------------
     | 1️⃣ Resolve Branch ID (single source of truth)
     -------------------------------------------------*/
        $branchId = match ($user->role) {
            'staff' => $user->branch_id,
            'admin' => $request->selectedSubAdminId ?: $user->id,
            default => $user->id,
        };

        /* -------------------------------------------------
     | 2️⃣ Build Product Query
     -------------------------------------------------*/
        $products = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('units','products.unit_id', '=', 'units.id')
            ->select([
                'products.id',
                'products.name as product_name',
                'products.SKU',
                'products.barcode',
                'products.price',
                'products.quantity',
                'products.description',
                'products.created_at',
                'categories.name as category_name',
                'brands.name as brand_name',
                'units.unit_name'
            ])
            ->where('products.isDeleted', 0)
            ->where('products.branch_id', $branchId)
            ->when(
                $request->category_id,
                fn($q) =>
                $q->where('products.category_id', $request->category_id)
            )
            ->when(
                $request->brand_id,
                fn($q) =>
                $q->where('products.brand_id', $request->brand_id)
            )
            ->latest('products.id')
            ->get();
    // dd($products);
        /* -------------------------------------------------
     | 3️⃣ Settings (currency, GST, branding)
     -------------------------------------------------*/
        $settings = DB::table('settings')
            ->where('branch_id', $branchId)
            ->first();

        $currencySymbol = trim(
            html_entity_decode($settings->currency_symbol ?? '₹', ENT_QUOTES | ENT_HTML5, 'UTF-8')
        );

        /* -------------------------------------------------
     | 4️⃣ PDF Generation
     -------------------------------------------------*/
        $pdf = Pdf::loadView('product.product_pdf', [
            'products'         => $products,
            'currencySymbol'   => $currencySymbol,
            'currencyPosition' => $settings->currency_position ?? 'left',
            'settings'         => $settings,
            'userName'         => $user->name ?? 'N/A',
            'gstNum'           => $user->gst_number ?? 'N/A',
        ])->setPaper('A4', 'portrait');

        /* -------------------------------------------------
     | 5️⃣ Store PDF
     -------------------------------------------------*/
        $fileName     = 'Materials_' . now()->format('Ymd_His') . '.pdf';
        $folder       = 'all-products';
        $relativePath = "{$folder}/{$fileName}";

        Storage::disk('public')->makeDirectory($folder);
        Storage::disk('public')->put($relativePath, $pdf->output());

        $fileUrl = asset(env('ImagePath') . 'storage/' . $relativePath);

        /* -------------------------------------------------
     | 6️⃣ Response
     -------------------------------------------------*/
        return response()->json([
            'status'    => true,
            'message'   => 'Materials PDF generated successfully.',
            'file_url'  => $fileUrl,
            'file_name' => $fileName,
        ]);
    }

    public function getProductById($id)
    {
        $product = Product::with(['category', 'brand'])->find($id);
        if ($product) {
            return response()->json(['status' => true, 'product' => $product], 200);
        } else {
            return response()->json(['status' => false, 'error' => 'Product not found'], 404);
        }
    }

    private function resolvePlanBranchId(Request $request)
    {
        $user = Auth::guard('api')->user();

        $branchId = match (strtolower($user->role ?? '')) {
            'sub-admin' => $user->id,
            'staff' => $user->branch_id,
            'admin' => $request->branch_id ?? $request->selectedSubAdminId ?? $user->id,
            default => $user->id,
        };

        if (!empty($request->sub_admin_id) && strtolower($user->role ?? '') !== 'staff') {
            $branchId = $request->sub_admin_id;
        }

        return $branchId;
    }

    public function getPlans(Request $request)
    {
        $branchId = $this->resolvePlanBranchId($request);
        $perPage = (int) $request->input('per_page', 10);
        $search = trim((string) $request->input('search', ''));

        $query = Product::query()
            ->where('isDeleted', 0)
            ->where('is_plan', 1)
            ->where('branch_id', $branchId)
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->latest('id');

        $plans = $query->paginate($perPage);

        return response()->json([
            'status' => true,
            'data' => $plans->items(),
            'pagination' => [
                'current_page' => $plans->currentPage(),
                'last_page' => $plans->lastPage(),
                'per_page' => $plans->perPage(),
                'total' => $plans->total(),
                'from' => $plans->firstItem() ?? 0,
                'to' => $plans->lastItem() ?? 0,
            ],
        ]);
    }

    public function storePlan(Request $request)
    {
        $user = Auth::guard('api')->user();
        $branchId = $this->resolvePlanBranchId($request);

        $request->merge([
            'start_date' => $this->normalizePlanDateValue($request->input('start_date')),
            'end_date' => $this->normalizePlanDateValue($request->input('end_date')),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'plan_duration_days' => 'nullable|integer|min:1',
            'price' => 'required|numeric|gt:0',
            'hsn_code' => 'nullable|string|max:255',
            'located_in' => 'nullable|in:village,city',
            'gst_option' => 'nullable|in:with_gst,without_gst',
            'product_gst' => 'nullable|array',
            'product_gst.*' => 'nullable|numeric|exists:taxes,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ], [], [
            'plan_duration_days' => 'duration',
            'hsn_code' => 'HSN code',
            'located_in' => 'located in',
            'gst_option' => 'GST option',
            'product_gst' => 'GST rates',
            'start_date' => 'start date',
            'end_date' => 'end date',
        ]);

        $validator->after(function ($validator) use ($request) {
            if ($request->gst_option === 'with_gst') {
                $productGst = $request->product_gst;
                if (empty($productGst) || !is_array($productGst) || count(array_filter($productGst)) === 0) {
                    $validator->errors()->add('product_gst', 'Please select at least one GST rate when "With GST" is selected.');
                }
            }
        });

        $validated = $validator->validate();

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('img/product', 'public');
            }
        }

        $gstData = [];
        if (!empty($validated['product_gst']) && is_array($validated['product_gst'])) {
            foreach ($validated['product_gst'] as $taxId) {
                $tax = TaxRate::find($taxId);
                if ($tax) {
                    $gstData[] = [
                        'tax_id' => $taxId,
                        'tax_name' => $tax->tax_name,
                        'tax_rate' => $tax->tax_rate,
                    ];
                }
            }
        }

        $plan = Product::create([
            'vendor_id' => 1,
            'branch_id' => $branchId,
            'name' => $validated['name'],
            'price' => $validated['price'],
            'hsn_code' => $validated['hsn_code'] ?? null,
            'quantity' => 1,
            'availablility' => 'in_stock',
            'status' => 'active',
            'gst_option' => $validated['gst_option'] ?? 'without_gst',
            'product_gst' => !empty($gstData) ? json_encode($gstData) : null,
            'images' => json_encode($imagePaths),
            'is_plan' => 1,
            'plan_duration_days' => $validated['plan_duration_days'] ?? null,
            'located_in' => $validated['located_in'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'created_by' => $user->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'packages created successfully',
            'data' => $plan->fresh(),
        ]);
    }

    public function showPlan(Request $request, $id)
    {
        $branchId = $this->resolvePlanBranchId($request);

        $plan = Product::where('id', $id)
            ->where('is_plan', 1)
            ->where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->first();

        if (!$plan) {
            return response()->json([
                'status' => false,
                'message' => 'Package not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $plan,
        ]);
    }

    public function updatePlan(Request $request, $id)
    {
        $branchId = $this->resolvePlanBranchId($request);

        $request->merge([
            'start_date' => $this->normalizePlanDateValue($request->input('start_date')),
            'end_date' => $this->normalizePlanDateValue($request->input('end_date')),
        ]);

        $plan = Product::where('id', $id)
            ->where('is_plan', 1)
            ->where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->first();

        if (!$plan) {
            return response()->json([
                'status' => false,
                'message' => 'Package not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'plan_duration_days' => 'nullable|integer|min:1',
            'price' => 'required|numeric|gt:0',
            'hsn_code' => 'nullable|string|max:255',
            'located_in' => 'nullable|in:village,city',
            'gst_option' => 'nullable|in:with_gst,without_gst',
            'product_gst' => 'nullable|array',
            'product_gst.*' => 'nullable|numeric|exists:taxes,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ], [], [
            'plan_duration_days' => 'duration',
            'hsn_code' => 'HSN code',
            'located_in' => 'located in',
            'gst_option' => 'GST option',
            'product_gst' => 'GST rates',
            'start_date' => 'start date',
            'end_date' => 'end date',
        ]);

        $validator->after(function ($validator) use ($request) {
            if ($request->gst_option === 'with_gst') {
                $productGst = $request->product_gst;
                if (empty($productGst) || !is_array($productGst) || count(array_filter($productGst)) === 0) {
                    $validator->errors()->add('product_gst', 'Please select at least one GST rate when "With GST" is selected.');
                }
            }
        });

        $validated = $validator->validate();

        $existingImages = json_decode($plan->images, true) ?? [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $existingImages[] = $image->store('img/product', 'public');
            }
        }

        $gstData = [];
        if (!empty($validated['product_gst']) && is_array($validated['product_gst'])) {
            foreach ($validated['product_gst'] as $taxId) {
                $tax = TaxRate::find($taxId);
                if ($tax) {
                    $gstData[] = [
                        'tax_id' => $taxId,
                        'tax_name' => $tax->tax_name,
                        'tax_rate' => $tax->tax_rate,
                    ];
                }
            }
        }

        $plan->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'hsn_code' => $validated['hsn_code'] ?? null,
            'quantity' => 1,
            'availablility' => 'in_stock',
            'status' => $plan->status ?? 'active',
            'gst_option' => $validated['gst_option'] ?? 'without_gst',
            'product_gst' => !empty($gstData) ? json_encode($gstData) : null,
            'images' => json_encode($existingImages),
            'is_plan' => 1,
            'plan_duration_days' => $validated['plan_duration_days'] ?? null,
            'located_in' => $validated['located_in'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Package updated successfully',
            'data' => $plan->fresh(),
        ]);
    }

    public function deletePlan(Request $request, $id)
    {
        $branchId = $this->resolvePlanBranchId($request);

        $plan = Product::where('id', $id)
            ->where('is_plan', 1)
            ->where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->first();

        if (!$plan) {
            return response()->json([
                'status' => false,
                'message' => 'Package not found',
            ], 404);
        }

        $plan->update([
            'isDeleted' => 1,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Package deleted successfully',
        ]);
    }

    public function createProduct(Request $request)
    {
        /* -------------------------------------------------
     | 1️⃣ Validation
     -------------------------------------------------*/

        $user = Auth::guard('api')->user();

        $branchId = match (strtolower($user->role)) {
            'sub-admin' => $user->id,
            'staff'     => $user->branch_id,
            'admin'     => $request->branch_id ?? $user->id,
            default     => $user->id,
        };

        // Optional override
        if (! empty($request->sub_admin_id) && strtolower($user->role) !== 'staff') {
            $branchId = $request->sub_admin_id;
        }

        $rules = [
            'vendor_id'     => 'nullable|numeric',
            'category_id'   => 'required|numeric',
            'brand_id'      => 'nullable|numeric',
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|gt:0',
            // 'SKU' => [
            //     'nullable',
            //     'string',

            //     Rule::unique('products', 'SKU')
            //         ->where(function ($q) use ($branchId) {
            //             return $q->where('branch_id', $branchId)
            //                     ->where('isDeleted', 0); // 👈 IMPORTANT
            //         }),
            // ],
            'hsn_code' => ['required', 'string', 'max:255', Rule::unique('products', 'hsn_code')->where(fn($q) => $q->where('branch_id', $branchId)),],
            // 'hsn_code' => 'required|string|max:255',
            'barcode' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'barcode')
                    ->where(function ($q) use ($branchId) {
                        return $q->where('branch_id', $branchId)
                                ->where('isDeleted', 0);
                    }),
            ],
            'quantity'      => 'required|gt:0',
            'unit_id' => 'required|numeric',
            'status'        => 'nullable|in:active,inactive',
            'availablility' => 'nullable|in:in_stock,out_stock',
            'gst_option'    => 'nullable|in:with_gst,without_gst',
            'product_gst'   => 'nullable|array',
            'product_gst.*' => 'nullable|numeric|exists:taxes,id',
            'images'        => 'nullable|array',
            'images.*'      => 'image|mimes:jpeg,png,jpg,gif,webp',
            'branch_id'     => 'nullable|numeric',
            'sub_admin_id'  => 'nullable|numeric',
        ];

        $validator = Validator::make($request->all(), $rules, [], [
            'category_id'   => 'category',
            'brand_id'      => 'brand',
            // 'SKU'           => 'SKU',
            'hsn_code'      => 'HSN Code',
            'availablility' => 'availability',
            'gst_option'    => 'GST option',
            'product_gst'   => 'GST rates',
            'unit_id'          => 'unit',
        ]);

        $validator->after(function ($validator) use ($request) {
            if ($request->gst_option === 'with_gst') {
                $productGst = $request->product_gst;
                if (empty($productGst) || !is_array($productGst) || count(array_filter($productGst)) === 0) {
                    $validator->errors()->add('product_gst', 'Please select at least one GST rate when "With GST" is selected.');
                }
            }
        });

        $validated = $validator->validate();

        /* -------------------------------------------------
     | 2️⃣ Upload Images
     -------------------------------------------------*/
        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('img/product', 'public');
            }
        }

        /* -------------------------------------------------
     | 3️⃣ Resolve Branch ID (clean & safe)
     -------------------------------------------------*/
        $user = Auth::guard('api')->user();

        $branchId = match (strtolower($user->role)) {
            'sub-admin' => $user->id,
            'staff'     => $user->branch_id,
            'admin'     => $validated['branch_id'] ?? $user->id,
            default     => $user->id,
        };

        // Optional override (admin / sub-admin only)
        if (! empty($validated['sub_admin_id']) && strtolower($user->role) !== 'staff') {
            $branchId = $validated['sub_admin_id'];
        }

        /* -------------------------------------------------
     | 4️⃣ Availability Logic
     -------------------------------------------------*/
        $availability = $validated['quantity'] == 0
            ? 'out_stock'
            : ($validated['availablility'] ?? 'in_stock');

        /* -------------------------------------------------
     | 5️⃣ Create Product
     -------------------------------------------------*/
        $gstData = [];
        if (!empty($validated['product_gst']) && is_array($validated['product_gst'])) {
            foreach ($validated['product_gst'] as $taxId) {
                $tax = TaxRate::find($taxId);
                if ($tax) {
                    $gstData[] = [
                        'tax_id'   => $taxId,
                        'tax_name' => $tax->tax_name,
                        'tax_rate' => $tax->tax_rate,
                    ];
                }
            }
        }

        $product = Product::create([
            'vendor_id'     => $validated['vendor_id'] ?? 1,
            'category_id'   => $validated['category_id'],
            'brand_id'      => $validated['brand_id'] ?? null,
            'branch_id'     => $branchId,
            'name'          => $validated['name'],
            'description'   => $validated['description'] ?? null,
            'price'         => $validated['price'],
            // 'SKU'           => $validated['SKU'],
            'hsn_code'      => $validated['hsn_code'],
            'barcode'       => $validated['barcode'] ?? null,
            'quantity'      => $validated['quantity'],
            'unit_id'       => $validated['unit_id'],
            'status'        => $validated['status'] ?? 'active',
            'availablility' => $availability,
            'gst_option'    => $validated['gst_option'] ?? 'without_gst',
            'product_gst'   => !empty($gstData) ? json_encode($gstData) : null,
            'images'        => json_encode($imagePaths),
        ]);

        /* -------------------------------------------------
     | 6️⃣ Inventory Log
     -------------------------------------------------*/
        ProductInventory::create([
            'product_id'    => $product->id,
            'initial_stock' => $validated['quantity'],
            'current_stock' => $validated['quantity'],
            'branch_id'     => $branchId,
            'create_by'     => $user->id,
            'type'          => 'Create',
            'date'          => now(),
        ]);

        /* -------------------------------------------------
     | 7️⃣ Response
     -------------------------------------------------*/
        return response()->json([
            'status'  => true,
            'message' => 'Product created successfully',
            'product' => $product->fresh(),
        ], 200);
    }

    public function updateProduct(Request $request)
    {
        /* -------------------------------------------------
     | 1️⃣ Validation
     -------------------------------------------------*/

        $user = Auth::guard('api')->user();

        $product = Product::findOrFail($request->product_id);

        $branchId = match (strtolower($user->role)) {
            'sub-admin' => $user->id,
            'admin'     => $request->branch_id ?? $product->branch_id,
            'staff'     => $product->branch_id,
            default     => $product->branch_id,
        };

        $rules = [
            'product_id'    => 'required|exists:products,id',
            'vendor_id'     => 'nullable|numeric',
            'category_id'   => 'required|numeric',
            'brand_id'      => 'nullable|numeric',
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|gt:0',
            // 'SKU' => [
            //     'nullable',
            //     'max:255',
            //     Rule::unique('products', 'SKU')
            //         ->where(function ($q) use ($branchId) {
            //             return $q->where('branch_id', $branchId)
            //                     ->where('isDeleted', 0); // 👈 ADD THIS
            //         })
            //         ->ignore($request->product_id),
            // ],
            'hsn_code' => ['required', 'string', 'max:255', Rule::unique('products', 'hsn_code')->where(fn($q) => $q->where('branch_id', $branchId))->ignore($request->product_id),],
            // 'hsn_code' => 'nullable',
            'barcode' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'barcode')
                    ->where(function ($q) use ($branchId) {
                        return $q->where('branch_id', $branchId)
                                ->where('isDeleted', 0); // 👈 ADD THIS
                    })
                    ->ignore($request->product_id),
            ],
            'quantity'      => 'required|gt:0',
            'unit_id' => 'required|numeric',
            'status'        => 'nullable|in:active,inactive',
            'availablility' => 'nullable|in:in_stock,out_stock',
            'gst_option'    => 'nullable|in:with_gst,without_gst',
            'product_gst'   => 'nullable|array',
            'product_gst.*' => 'nullable|numeric|exists:taxes,id',
            'images'        => 'nullable|array',
            'images.*'      => 'image|mimes:jpeg,png,jpg,gif,webp',
            'capacity'      => 'nullable|string',
            'voltage'       => 'nullable|string',
            'warranty'      => 'nullable|string',
            'expiry_date'   => 'nullable|date',
        ];

        $validator = Validator::make($request->all(), $rules, [], [
            'category_id'   => 'category',
            'brand_id'      => 'brand',
            // 'SKU'           => 'SKU',
            'hsn_code'      => 'HSN Code',
            'availablility' => 'availability',
            'gst_option'    => 'GST option',
            'product_gst'   => 'GST rates',
            'unit_id'       => 'unit',
        ]);

        $validator->after(function ($validator) use ($request) {
            if ($request->gst_option === 'with_gst') {
                $productGst = $request->product_gst;
                if (empty($productGst) || !is_array($productGst) || count(array_filter($productGst)) === 0) {
                    $validator->errors()->add('product_gst', 'Please select at least one GST rate when "With GST" is selected.');
                }
            }
        });

        $validated = $validator->validate();

        /* -------------------------------------------------
     | 2️⃣ Fetch Product
     -------------------------------------------------*/
        // $product = Product::findOrFail($validated['product_id']);

        /* -------------------------------------------------
     | 3️⃣ Handle Images
     -------------------------------------------------*/
        $existingImages = json_decode($product->images, true) ?? [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $existingImages[] = $image->store('img/product', 'public');
            }
        }

        /* -------------------------------------------------
     | 4️⃣ Resolve Branch ID
     -------------------------------------------------*/
        $user = Auth::guard('api')->user();

        $branchId = match ($user->role) {
            'sub-admin' => $user->id,
            'admin'     => $request->branch_id ?? $product->branch_id,
            default     => $product->branch_id,
        };

        /* -------------------------------------------------
     | 5️⃣ Availability Auto-Logic
     -------------------------------------------------*/
        $availability = $validated['quantity'] == 0
            ? 'out_stock'
            : ($validated['availablility'] ?? 'in_stock');

        /* -------------------------------------------------
     | 6️⃣ Prepare GST Data
     -------------------------------------------------*/
        $gstData = [];
        if (!empty($validated['product_gst']) && is_array($validated['product_gst'])) {
            foreach ($validated['product_gst'] as $taxId) {
                $tax = TaxRate::find($taxId);
                if ($tax) {
                    $gstData[] = [
                        'tax_id'   => $taxId,
                        'tax_name' => $tax->tax_name,
                        'tax_rate' => $tax->tax_rate,
                    ];
                }
            }
        }

        /* -------------------------------------------------
     | 7️⃣ Update Product
     -------------------------------------------------*/
        $product->update([
            'vendor_id'     => $validated['vendor_id'] ?? 1,
            'category_id'   => $validated['category_id'],
            'brand_id'      => $validated['brand_id'] ?? null,
            'branch_id'     => $branchId,
            'name'          => $validated['name'],
            'description'   => $validated['description'] ?? null,
            'price'         => $validated['price'],
            // 'SKU'           => $validated['SKU'],
            'hsn_code'      => $validated['hsn_code'],
            'barcode'       => $validated['barcode'] ?? null,
            'quantity'      => $validated['quantity'],
            'unit_id'       => $validated['unit_id'],
            'status'        => $validated['status'] ?? $product->status,
            'availablility' => $availability,
            'gst_option'    => $validated['gst_option'] ?? 'without_gst',
            'product_gst'   => !empty($gstData) ? json_encode($gstData) : null,
            'images'        => json_encode($existingImages),
            'capacity'      => $validated['capacity'] ?? null,
            'voltage'       => $validated['voltage'] ?? null,
            'warranty'      => $validated['warranty'] ?? null,
            'expiry_date'   => $validated['expiry_date'] ?? null,
        ]);

        /* -------------------------------------------------
     | 8️⃣ Inventory Log
     -------------------------------------------------*/
        ProductInventory::create([
            'product_id'    => $product->id,
            'initial_stock' => $validated['quantity'],
            'current_stock' => $validated['quantity'],
            'branch_id'     => $branchId,
            'create_by'     => $user->id,
            'type'          => 'Edit',
            'date'          => now(),
        ]);

        /* -------------------------------------------------
     | 9️⃣ Response
     -------------------------------------------------*/
        return response()->json([
            'status'  => true,
            'message' => 'Product updated successfully',
            'product' => $product->fresh(),
        ], 200);
    }

    public function deleteProduct($id)
    {
        $product = Product::find($id);

        if (! $product) {
            return response()->json(['status' => false, 'error' => 'Product not found'], 404);
        }

        $orderItemExists = OrderItem::where('product_id', $id)->where('isDeleted', 0)->exists();
        $purchaseExists  = Purchases::where('item', $id)->where('isDeleted', 0)->exists();

        if ($orderItemExists) {
            return response()->json([
                'status' => false,
                'error'  => 'Material is associated with existing orders and cannot be deleted.',
            ], 409);
        }

        if ($purchaseExists) {
            return response()->json([
                'status' => false,
                'error'  => 'Material is associated with existing purchases and cannot be deleted.',
            ], 409);
        }

        // Soft delete: mark isDeleted as 1
        $product->isDeleted = 1;
        $product->save();

        return response()->json(['status' => true, 'message' => 'Material deleted successfully'], 200);
    }

    public function removeProductImage(Request $request)
    {
        $product = Product::find($request->product_id);

        if (! $product) {
            return response()->json(["success" => false, "message" => "Product not found"]);
        }

        $images = json_decode($product->images, true);

        // Check if image exists
        if (($key = array_search($request->image, $images)) !== false) {
            // Remove image from storage
            Storage::delete("storage/img/product" . $request->image);

            // Remove image from array and update database
            unset($images[$key]);
            $product->images = json_encode(array_values($images)); // Re-index array
            $product->save();

            return response()->json(["success" => true, "message" => "Image deleted"]);
        }

        return response()->json(["success" => false, "message" => "Image not found"]);
    }

    public function importProducts(Request $request)
    {
        $request->validate([
            'import_file' => 'required_without:csv_file|file|mimes:csv,txt,xls,xlsx|max:10240',
            'csv_file'    => 'required_without:import_file|file|mimes:csv,txt,xls,xlsx|max:10240',
        ]);

        $file = $request->file('import_file') ?? $request->file('csv_file');
        if (!$file) {
            return response()->json([
                'status'  => false,
                'message' => 'Please upload a valid import file.',
            ], 422);
        }

        $user = Auth::guard('api')->user();
        $branchId = match (strtolower($user->role ?? '')) {
            'sub-admin' => $user->id,
            'staff'     => $user->branch_id,
            'admin'     => $request->sub_admin_id ?? $request->sub_branch_id ?? $user->id,
            default     => $user->id,
        };

        if (!empty($request->sub_admin_id) && strtolower($user->role ?? '') !== 'staff') {
            $branchId = $request->sub_admin_id;
        }

        $rows = $this->parseProductImportFile($file);
        if (empty($rows)) {
            return response()->json([
                'status'  => false,
                'message' => 'The uploaded file is empty.',
            ], 422);
        }

        $headerRow = array_shift($rows);
        $normalizedHeader = array_map(fn($value) => $this->normalizeImportKey($value), $headerRow);
        $knownHeaderKeys = [
            'material_name',
            'product_name',
            'name',
            'category',
            'category_name',
            'hsn_code',
            'hsn',
            'gst_option',
            'product_gst',
            'gst',
            'gst_rate',
            'quantity',
            'materials_quantity',
            'qty',
            'unit',
            'unit_name',
            'price',
            'material_price',
            'status',
            'materials_status',
            'availablility',
            'availability',
            'materials_availability',
            'barcode',
            'description',
        ];
        $hasMappedHeaders = count(array_intersect($normalizedHeader, $knownHeaderKeys)) >= 2;

        $insertedCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;

            if (count(array_filter($row, fn($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $getValue = function (array $keys, ?int $fallbackIndex = null) use ($row, $normalizedHeader, $hasMappedHeaders) {
                foreach ($keys as $key) {
                    $matchedIndex = array_search($this->normalizeImportKey($key), $normalizedHeader, true);
                    if ($matchedIndex !== false) {
                        return trim((string) ($row[$matchedIndex] ?? ''));
                    }
                }

                if (!$hasMappedHeaders && $fallbackIndex !== null) {
                    return trim((string) ($row[$fallbackIndex] ?? ''));
                }

                return '';
            };

            $name = $getValue(['material_name', 'product_name', 'name'], 0);
            $categoryName = $getValue(['category', 'category_name'], 1);
            $hsnCode = $getValue(['hsn_code', 'hsn'], 2);
            $gstOption = strtolower($getValue(['gst_option'], 3) ?: 'without_gst');
            $productGstRaw = $getValue(['product_gst', 'gst', 'gst_rate'], 4);
            $quantityRaw = $getValue(['quantity', 'materials_quantity', 'qty'], 5);
            $unitName = $getValue(['unit', 'unit_name'], 6);
            $priceRaw = $getValue(['price', 'material_price'], 7);
            $status = strtolower($getValue(['status', 'materials_status'], 8) ?: 'active');
            $availability = strtolower($getValue(['availablility', 'availability', 'materials_availability'], 9));
            $barcode = $getValue(['barcode'], 10);
            $description = $getValue(['description'], 11);

            if ($name === '' || $categoryName === '' || $hsnCode === '' || $quantityRaw === '' || $unitName === '' || $priceRaw === '') {
                $errors[] = "Row {$line}: name, category, hsn_code, quantity, unit and price are required.";
                $skippedCount++;
                continue;
            }

            if (!is_numeric($quantityRaw) || (float) $quantityRaw < 0) {
                $errors[] = "Row {$line}: quantity must be a non-negative number.";
                $skippedCount++;
                continue;
            }

            if (!is_numeric($priceRaw) || (float) $priceRaw <= 0) {
                $errors[] = "Row {$line}: price must be greater than 0.";
                $skippedCount++;
                continue;
            }

            $quantity = (float) $quantityRaw;
            $price = (float) $priceRaw;

            if (!in_array($status, ['active', 'inactive'], true)) {
                $errors[] = "Row {$line}: status must be active or inactive.";
                $skippedCount++;
                continue;
            }

            if (!in_array($gstOption, ['with_gst', 'without_gst'], true)) {
                $errors[] = "Row {$line}: gst_option must be with_gst or without_gst.";
                $skippedCount++;
                continue;
            }

            if ($availability !== '' && !in_array($availability, ['in_stock', 'out_stock'], true)) {
                $errors[] = "Row {$line}: availability must be in_stock or out_stock.";
                $skippedCount++;
                continue;
            }

            $category = Category::firstOrCreate(
                ['name' => trim($categoryName), 'branch_id' => $branchId],
                ['isDeleted' => 0]
            );

            $unit = Unit::firstOrCreate(
                ['unit_name' => trim($unitName), 'created_by' => $branchId],
                ['is_delete' => 0]
            );

            $gstData = [];
            if ($gstOption === 'with_gst') {
                $gstData = $this->resolveImportGstData($productGstRaw, $branchId);
                if (empty($gstData)) {
                    $errors[] = "Row {$line}: product_gst is required when gst_option is with_gst.";
                    $skippedCount++;
                    continue;
                }
            }

            $product = Product::where('branch_id', $branchId)
                ->where('hsn_code', $hsnCode)
                ->where('isDeleted', 0)
                ->first();

            if ($barcode !== '') {
                $barcodeExists = Product::where('branch_id', $branchId)
                    ->where('barcode', $barcode)
                    ->where('isDeleted', 0)
                    ->when($product, fn($q) => $q->where('id', '!=', $product->id))
                    ->exists();

                if ($barcodeExists) {
                    $errors[] = "Row {$line}: barcode '{$barcode}' already exists for another product.";
                    $skippedCount++;
                    continue;
                }
            }

            $finalAvailability = $availability !== ''
                ? $availability
                : ($quantity > 0 ? 'in_stock' : 'out_stock');

            $payload = [
                'vendor_id'     => 1,
                'category_id'   => $category->id,
                'branch_id'     => $branchId,
                'name'          => trim($name),
                'hsn_code'      => trim($hsnCode),
                'quantity'      => $quantity,
                'unit_id'       => $unit->id,
                'price'         => $price,
                'status'        => $status,
                'availablility' => $finalAvailability,
                'gst_option'    => $gstOption,
                'product_gst'   => !empty($gstData) ? json_encode($gstData) : null,
                'barcode'       => $barcode !== '' ? $barcode : null,
                'description'   => $description !== '' ? $description : null,
                'images'        => $product?->images ?? json_encode([]),
            ];

            if ($product) {
                $product->update($payload);
                $updatedCount++;
            } else {
                Product::create($payload);
                $insertedCount++;
            }
        }

        $status = $insertedCount > 0 || $updatedCount > 0;

        return response()->json([
            'status'         => $status,
            'message'        => $status
                ? 'Import completed.'
                : 'No products were imported.',
            'inserted_count' => $insertedCount,
            'updated_count'  => $updatedCount,
            'skipped_count'  => $skippedCount,
            'errors'         => array_slice($errors, 0, 50),
            'error_count'    => count($errors),
        ], $status ? 200 : 422);
    }

    private function parseProductImportFile($file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if (in_array($extension, ['xls', 'xlsx'], true)) {
            $spreadsheet = IOFactory::load($path);
            $rows = $spreadsheet->getActiveSheet()->toArray(null, false, false, false);

            return array_values(array_filter($rows, fn($row) => is_array($row)));
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES);
        if (!$lines) {
            return [];
        }

        $delimiterCandidates = [',', ';', "\t", '|'];
        $delimiter = ',';
        $firstLine = $lines[0] ?? '';
        $maxCount = -1;

        foreach ($delimiterCandidates as $candidate) {
            $count = substr_count($firstLine, $candidate);
            if ($count > $maxCount) {
                $maxCount = $count;
                $delimiter = $candidate;
            }
        }

        $rows = [];
        foreach ($lines as $line) {
            $rows[] = str_getcsv($line, $delimiter);
        }

        return $rows;
    }

    private function normalizeImportKey($value): string
    {
        $key = strtolower(trim((string) $value));
        $key = preg_replace('/[^a-z0-9]+/', '_', $key);

        return trim((string) $key, '_');
    }

    private function resolveImportGstData(string $rawValue, int $branchId): array
    {
        $tokens = array_values(array_filter(array_map(
            fn($item) => trim((string) $item),
            preg_split('/[,\|]/', $rawValue)
        )));

        if (empty($tokens)) {
            return [];
        }

        $result = [];
        foreach ($tokens as $token) {
            $tax = null;

            if (is_numeric($token)) {
                $tax = TaxRate::where('branch_id', $branchId)
                    ->where('id', (int) $token)
                    ->where('isDeleted', 0)
                    ->first();

                if (!$tax) {
                    $tax = TaxRate::where('branch_id', $branchId)
                        ->where('tax_rate', (float) $token)
                        ->where('isDeleted', 0)
                        ->first();
                }
            } else {
                $tax = TaxRate::where('branch_id', $branchId)
                    ->whereRaw('LOWER(tax_name) = ?', [strtolower($token)])
                    ->where('isDeleted', 0)
                    ->first();
            }

            if ($tax && !isset($result[$tax->id])) {
                $result[$tax->id] = [
                    'tax_id'   => $tax->id,
                    'tax_name' => $tax->tax_name,
                    'tax_rate' => $tax->tax_rate,
                ];
            }
        }

        return array_values($result);
    }

    public function getProductDetails($id)
    {
        $product = Product::with(['category', 'brand', 'unit'])->findOrFail($id);

        // Fetch currency settings
        $settings         = DB::table('settings')->first();
        $currencySymbol   = $settings->currency_symbol ?? '₹';
        $currencyPosition = $settings->currency_position ?? 'left';

        $barcodeGenerator = new DNS1D();
        $barcodeHtml      = null;

        if (! empty($product->barcode)) {
            $barcodeHtml = $barcodeGenerator->getBarcodeHTML($product->barcode, 'C128');
        }

        return response()->json([
            'product'          => $product,
            'currencySymbol'   => $currencySymbol,
            'currencyPosition' => $currencyPosition,
            'barcode_html'     => $barcodeHtml,
        ]);
    }

    public function getQuantityHistory($productId)
    {
        $product = Product::find($productId);
        if (! $product) {
            return response()->json(['status' => false, 'message' => 'Product not found.']);
        }

        $history = [];

        // Initial stock (e.g., when product added)
        $history[] = [
            'type'     => 'Added',
            'quantity' => $product->quantity,
            'note'     => 'Initial stock on product creation',
            'date'     => $product->created_at->format('d-M-Y h:i A'),
        ];

        // Sales data (reduce quantity)
        $orderItems = OrderItem::with('order')->where('product_id', $productId)->get();
        foreach ($orderItems as $item) {
            $orderNumber = $item->order ? $item->order->order_number : 'N/A';

            $history[] = [
                'type'     => 'Sold',
                'quantity' => $item->quantity,
                'note'     => 'Sold in order #' . $orderNumber,
                'date'     => $item->created_at->format('d-M-Y h:i A'),
            ];
        }

        return response()->json([
            'status'  => true,
            'product' => $product->name,
            'history' => $history,
        ]);
    }

    public function getCategory(Request $request)
    {
        $user = Auth::guard('api')->user();

        // Agar request me sub_branch_id aaya hai to use karo, warna logged-in user ka branch_id lo
        $branchId = $request->sub_branch_id ?? $user->id;
        if ($user->role == 'staff') {
            $branchId = $user->branch_id;
        }
        $categories = Category::where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->get();
        // dd($categories);

        return response()->json([
            'status' => true,
            'data'   => $categories,
        ], 200);
    }

    public function getBrand(Request $request)
    {
        $user = Auth::guard('api')->user();

        // Branch ID decide karna (agar sub_branch_id aaya hai to use karo, otherwise user ka branch_id)
        $branchId = $request->sub_branch_id ?? $user->id;

        // Categories fetch
        if ($user->role == 'staff') {
            $branchId = $user->branch_id;
        }
        $Brands = Brand::where('isDeleted', 0)
            ->where('branch_id', $branchId)
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $Brands,
        ], 200);
    }

    public function getTaxRates(Request $request)
    {
        $user = Auth::guard('api')->user();

        $branchId = $request->sub_branch_id ?? $user->id;

        if ($user->role == 'staff') {
            $branchId = $user->branch_id;
        }

        $taxRates = TaxRate::where('isDeleted', 0)
            ->where('status', 'active')
            ->where('branch_id', $branchId)
            ->get(['id', 'tax_name', 'tax_rate']);

        return response()->json([
            'status' => true,
            'data'   => $taxRates,
        ], 200);
    }

    public function getUnits(Request $request)
    {
        $user = Auth::guard('api')->user();

        $branchId = $request->sub_branch_id ?? $user->id;

        if ($user->role == 'staff') {
            $branchId = $user->branch_id;
        }

        $units = Unit::where('is_delete', 0)
            ->where('created_by', $branchId)
            ->get(['id', 'unit_name']);

        return response()->json([
            'status' => true,
            'data'   => $units,
        ], 200);
    }

    public function edit_product(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        // dd($product);
        // $units = Unit::find($product->unit_id);

        // dd($units);
        return response()->json([
            'status'  => true,
            'product' => $product,
            // 'units'    => $units,
        ]);
    }
    private function resolveProfitLossDateRange($timePeriod)
    {
        return match ($timePeriod) {
            'this_week' => [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()],
            'this_month' => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            'last_6_months' => [now()->subMonths(5)->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            'this_year' => [now()->startOfYear()->toDateString(), now()->endOfYear()->toDateString()],
            'previous_year' => [now()->subYear()->startOfYear()->toDateString(), now()->subYear()->endOfYear()->toDateString()],
            default => [null, null],
        };
    }

    private function applyDateFilters($query, $column, $startDate = null, $endDate = null, $year = null, $month = null)
    {
        if ($startDate) {
            $query->whereDate($column, '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate($column, '<=', $endDate);
        }

        if ($year) {
            $query->whereYear($column, $year);
        }

        if ($month) {
            $query->whereMonth($column, $month);
        }

        return $query;
    }

    private function getProfitLossReportData($branchId, $productId = null, $vendorId = null, $customerId = null, $startDate = null, $endDate = null, $year = null, $month = null, $timePeriod = 'all_time')
    {
        $allowedProductIds = null;

        if ($productId) {
            $allowedProductIds = [(int) $productId];
        }

        if ($vendorId) {
            $vendorProductIds = DB::table('purchases')
                ->join('purchase_invoice', 'purchases.invoice_id', '=', 'purchase_invoice.id')
                ->where('purchases.isDeleted', 0)
                ->where('purchase_invoice.isDeleted', 0)
                ->where('purchase_invoice.branch_id', $branchId)
                ->where('purchase_invoice.vendor_id', $vendorId);

            $this->applyDateFilters(
                $vendorProductIds,
                DB::raw('COALESCE(purchase_invoice.purchase_date, purchase_invoice.created_at)'),
                $startDate,
                $endDate,
                $year,
                $month
            );

            $vendorProductIds = $vendorProductIds->distinct()->pluck('purchases.item')->map(fn($id) => (int) $id)->all();
            $allowedProductIds = is_array($allowedProductIds)
                ? array_values(array_intersect($allowedProductIds, $vendorProductIds))
                : $vendorProductIds;
        }

        if ($customerId) {
            $customerProductIds = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->where('orders.isDeleted', 0)
                ->where('products.isDeleted', 0)
                ->where('orders.payment_status', 'completed')
                ->where('products.branch_id', $branchId)
                ->where('orders.user_id', $customerId);

            $this->applyDateFilters($customerProductIds, 'orders.created_at', $startDate, $endDate, $year, $month);

            $customerProductIds = $customerProductIds->distinct()->pluck('products.id')->map(fn($id) => (int) $id)->all();
            $allowedProductIds = is_array($allowedProductIds)
                ? array_values(array_intersect($allowedProductIds, $customerProductIds))
                : $customerProductIds;
        }

        $salesQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.isDeleted', 0)
            ->where('products.isDeleted', 0)
            ->where('orders.payment_status', 'completed')
            ->where('products.branch_id', $branchId)
            ->select(
                'products.id as product_id',
                'products.name as product_name',
                'order_items.quantity',
                'order_items.total_amount as sales_amount',
                'orders.created_at as transaction_date'
            );

        if ($customerId) {
            $salesQuery->where('orders.user_id', $customerId);
        }

        if (is_array($allowedProductIds)) {
            if (empty($allowedProductIds)) {
                $salesQuery->whereRaw('1 = 0');
            } else {
                $salesQuery->whereIn('products.id', $allowedProductIds);
            }
        }

        $this->applyDateFilters($salesQuery, 'orders.created_at', $startDate, $endDate, $year, $month);
        $salesRows = $salesQuery->get();

        $purchaseQuery = DB::table('purchases')
            ->join('purchase_invoice', 'purchases.invoice_id', '=', 'purchase_invoice.id')
            ->join('products', 'purchases.item', '=', 'products.id')
            ->where('purchases.isDeleted', 0)
            ->where('purchase_invoice.isDeleted', 0)
            ->where('products.isDeleted', 0)
            ->where('purchase_invoice.branch_id', $branchId)
            ->select(
                'products.id as product_id',
                'products.name as product_name',
                'purchases.quantity',
                'purchases.price as purchase_rate',
                DB::raw('COALESCE(NULLIF(purchases.amount_total, 0), purchases.price * purchases.quantity) as purchase_amount'),
                DB::raw('COALESCE(purchase_invoice.purchase_date, purchase_invoice.created_at) as transaction_date')
            );

        if ($vendorId) {
            $purchaseQuery->where('purchase_invoice.vendor_id', $vendorId);
        }

        if (is_array($allowedProductIds)) {
            if (empty($allowedProductIds)) {
                $purchaseQuery->whereRaw('1 = 0');
            } else {
                $purchaseQuery->whereIn('products.id', $allowedProductIds);
            }
        }

        $this->applyDateFilters(
            $purchaseQuery,
            DB::raw('COALESCE(purchase_invoice.purchase_date, purchase_invoice.created_at)'),
            $startDate,
            $endDate,
            $year,
            $month
        );

        $purchaseRows = $purchaseQuery->get();

        $productBreakdown = [];
        $periodProfit = [];
        $rowMap = [];
        $dayMode = (! empty($year) && ! empty($month)) || in_array($timePeriod, ['this_week', 'this_month'], true);

        foreach ($salesRows as $row) {
            $productKey = (string) $row->product_id;
            $salesAmount = (float) $row->sales_amount;
            $quantity = (float) $row->quantity;

            if (! isset($productBreakdown[$productKey])) {
                $productBreakdown[$productKey] = [
                    'product_id' => (int) $row->product_id,
                    'name' => $row->product_name,
                    'sales' => 0.0,
                    'purchase' => 0.0,
                    'profit' => 0.0,
                    'sales_qty' => 0.0,
                    'purchase_qty' => 0.0,
                    'latest_date' => $row->transaction_date,
                ];
            }

            $productBreakdown[$productKey]['sales'] += $salesAmount;
            $productBreakdown[$productKey]['sales_qty'] += $quantity;
            $productBreakdown[$productKey]['latest_date'] = max($productBreakdown[$productKey]['latest_date'], $row->transaction_date);

            $dt = \Carbon\Carbon::parse($row->transaction_date);
            $periodKey = $dayMode ? $dt->format('Y-m-d') : $dt->format('Y-m');
            $periodLabel = $dayMode ? $dt->format('d M Y') : $dt->format('M Y');

            if (! isset($periodProfit[$periodKey])) {
                $periodProfit[$periodKey] = ['label' => $periodLabel, 'profit' => 0.0];
            }
            $periodProfit[$periodKey]['profit'] += $salesAmount;

            $rowMap[$productKey] = true;
        }

        foreach ($purchaseRows as $row) {
            $productKey = (string) $row->product_id;
            $purchaseAmount = (float) $row->purchase_amount;
            $purchaseRate = (float) $row->purchase_rate;
            $quantity = (float) $row->quantity;

            if (! isset($productBreakdown[$productKey])) {
                $productBreakdown[$productKey] = [
                    'product_id' => (int) $row->product_id,
                    'name' => $row->product_name,
                    'sales' => 0.0,
                    'purchase' => 0.0,
                    'profit' => 0.0,
                    'sales_qty' => 0.0,
                    'purchase_qty' => 0.0,
                    'latest_date' => $row->transaction_date,
                ];
            }

            $productBreakdown[$productKey]['purchase'] += $purchaseAmount;
            $productBreakdown[$productKey]['purchase_qty'] += $quantity;
            $productBreakdown[$productKey]['latest_date'] = max($productBreakdown[$productKey]['latest_date'], $row->transaction_date);

            $dt = \Carbon\Carbon::parse($row->transaction_date);
            $periodKey = $dayMode ? $dt->format('Y-m-d') : $dt->format('Y-m');
            $periodLabel = $dayMode ? $dt->format('d M Y') : $dt->format('M Y');

            if (! isset($periodProfit[$periodKey])) {
                $periodProfit[$periodKey] = ['label' => $periodLabel, 'profit' => 0.0];
            }
            $periodProfit[$periodKey]['profit'] -= $purchaseAmount;

            if (! isset($rowMap[$productKey])) {
                $rowMap[$productKey] = true;
            }
        }

        foreach ($productBreakdown as &$item) {
            $item['profit'] = $item['sales'] - $item['purchase'];
            $item['purchase_rate'] = $item['purchase_qty'] > 0
                ? $item['purchase'] / $item['purchase_qty']
                : 0.0;
            unset($item['sales_qty'], $item['purchase_qty']);
        }
        unset($item);

        usort($productBreakdown, fn($a, $b) => strcmp($a['name'], $b['name']));

        ksort($periodProfit);
        $labels = array_values(array_map(fn($item) => $item['label'], $periodProfit));
        $profitValues = array_values(array_map(fn($item) => round($item['profit'], 2), $periodProfit));

        $totalSales = round(array_sum(array_column($productBreakdown, 'sales')), 2);
        $totalPurchase = round(array_sum(array_column($productBreakdown, 'purchase')), 2);
        $totalProfitAmount = round(array_sum(array_map(fn($item) => $item['profit'] > 0 ? $item['profit'] : 0, $productBreakdown)), 2);
        $totalLossAmount = round(array_sum(array_map(fn($item) => $item['profit'] < 0 ? abs($item['profit']) : 0, $productBreakdown)), 2);

        $pdfItems = collect($productBreakdown)->map(function ($item, $index) {
            return (object) [
                'created_at' => $item['latest_date'],
                'product_name' => $item['name'],
                'quantity' => 1,
                'purchase_rate' => $item['purchase'],
                'sales_amount' => $item['sales'],
                'profit_amount' => $item['profit'],
            ];
        })->values();

        return [
            'total_sales' => $totalSales,
            'total_purchase' => $totalPurchase,
            'total_profit' => round($totalSales - $totalPurchase, 2),
            'total_profit_amount' => $totalProfitAmount,
            'total_loss_amount' => $totalLossAmount,
            'has_data' => ! empty($productBreakdown),
            'product_breakdown' => $productBreakdown,
            'chart' => [
                'labels' => ! empty($labels) ? $labels : [now()->format($dayMode ? 'd M Y' : 'M Y')],
                'datasets' => [
                    [
                        'label' => 'Total Profit / Loss',
                        'data' => ! empty($profitValues) ? $profitValues : [0],
                        'borderColor' => '#007bff',
                        'backgroundColor' => 'rgba(0, 123, 255, 0.1)',
                        'fill' => true,
                        'tension' => 0.4,
                        'pointRadius' => 6,
                        'pointBackgroundColor' => '#007bff',
                        'cubicInterpolationMode' => 'monotone',
                    ],
                ],
            ],
            'pdf_items' => $pdfItems,
        ];
    }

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


    public function getProfitLossData(Request $request)
    {
        $user = Auth::guard('api')->user() ?? Auth::user();
        $branchId = $this->resolveBranchId();

        $productId = $request->get('product_id');
        $vendorId = $request->get('vendor_id');
        $customerId = $request->get('customer_id');
        $timePeriod = $request->get('time_period', 'all_time');
        $year = $request->get('year');
        $month = $request->get('month');

        [$startDate, $endDate] = $this->resolveProfitLossDateRange($timePeriod);

        return response()->json(
            $this->getProfitLossReportData($branchId, $productId, $vendorId, $customerId, $startDate, $endDate, $year, $month, $timePeriod)
        );
    }

    public function profitLossPdf(Request $request)
    {
        $user = Auth::guard('api')->user() ?? Auth::user();
        $branchId = $this->resolveBranchId();

        $productId = $request->get('product_id');
        $vendorId = $request->get('vendor_id');
        $customerId = $request->get('customer_id');
        $timePeriod = $request->get('time_period', 'all_time');
        $year = $request->get('year');
        $month = $request->get('month');

        [$startDate, $endDate] = $this->resolveProfitLossDateRange($timePeriod);
        $reportData = $this->getProfitLossReportData($branchId, $productId, $vendorId, $customerId, $startDate, $endDate, $year, $month, $timePeriod);
        $items = $reportData['pdf_items'];

        $settings = DB::table('settings')->where('branch_id', $branchId)->first();
        $selectedProduct = $productId ? Product::find($productId) : null;
        $selectedVendor = $vendorId ? User::find($vendorId) : null;
        $selectedCustomer = $customerId ? User::find($customerId) : null;

        $pdf = Pdf::loadView('reports.profit-loss-report-pdf', [
            'items' => $items,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'year' => $year,
            'month' => $month,
            'settings' => $settings,
            'selectedProduct' => $selectedProduct,
            'selectedVendor' => $selectedVendor,
            'selectedCustomer' => $selectedCustomer,
        ]);

        return $pdf->download('Profit_Loss_Report.pdf');
    }

    /**
     * Get product by barcode/QR code
     * Supports multiple barcode formats: QR, EAN, UPC, CODE128, etc.
     */
    public function getProductByBarcode($barcode)
    {
        try {
            // Clean and validate barcode input
            $barcode = trim($barcode);
            if (empty($barcode)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Barcode cannot be empty'
                ], 400);
            }

            // Search for product by barcode
            $product = Product::with(['category', 'unit', 'brand'])
                ->where('barcode', $barcode)
                ->first();

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found',
                    'barcode' => $barcode
                ], 404);
            }

            // Prepare response with all required fields
            return response()->json([
                'status' => true,
                'message' => 'Product found successfully',
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'SKU' => $product->SKU,
                    'barcode' => $product->barcode,
                    'price' => (float) $product->price,
                    'quantity' => (int) $product->quantity,
                    'hsn_code' => $product->hsn_code,
                    'description' => $product->description,
                    'image' => $product->images,
                    'category_id' => $product->category_id,
                    'category_name' => $product->category ? $product->category->name : null,
                    'brand_id' => $product->brand_id,
                    'brand_name' => $product->brand ? $product->brand->name : null,
                    'unit_id' => $product->unit_id,
                    'unit_name' => $product->unit ? $product->unit->unit_name : null,
                    'gst_option' => $product->gst_option,
                    'product_gst' => $product->product_gst,
                    'status' => $product->status,
                    'availablility' => $product->availablility,
                    'created_at' => $product->created_at,
                    'updated_at' => $product->updated_at
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }
}
