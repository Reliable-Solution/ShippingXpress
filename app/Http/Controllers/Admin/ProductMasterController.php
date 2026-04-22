<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductMaster;

use DataTables;

class ProductMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ProductMaster::latest();
            
            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('product_name', 'like', "%{$search}%")
                                ->orWhere('product_sku', 'like', "%{$search}%")
                                ->orWhere('product_category', 'like', "%{$search}%");
                        });
                    }

                    // Column Specific Search
                    $columns = $request->input('columns');
                    if (is_array($columns)) {
                        foreach ($columns as $column) {
                            $searchValue = $column['search']['value'] ?? null;
                            if ($searchValue && $searchValue !== '') {
                                $colName = $column['name'] ?? null;
                                switch ($colName) {
                                    case 'product_name':
                                        $query->where('product_name', 'like', "%{$searchValue}%");
                                        break;
                                    case 'product_sku':
                                        $query->where('product_sku', 'like', "%{$searchValue}%");
                                        break;
                                    case 'product_category':
                                        $query->where('product_category', 'like', "%{$searchValue}%");
                                        break;
                                    case 'product_price':
                                        $query->where('product_price', 'like', "%{$searchValue}%");
                                        break;
                                    case 'virtual_product':
                                        $query->where('virtual_product', 'like', "%{$searchValue}%");
                                        break;
                                    case 'status':
                                        $query->where('status', 'like', "%{$searchValue}%");
                                        break;
                                }
                            }
                        }
                    }
                })
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="row-checkbox" value="' . $row->id . '">';
                })
                ->addColumn('image', function ($row) {
                    if ($row->product_image) {
                        return '<div class="product-img-box mx-auto"><img src="' . asset($row->product_image) . '" alt="product"></div>';
                    }
                    return '<div class="product-img-box mx-auto"><i class="bx bx-image-alt text-muted fs-4"></i></div>';
                })
                ->addColumn('product_name_styled', function ($row) {
                    return '<span>' . $row->product_name . '</span>';
                })
                ->addColumn('product_sku_styled', function ($row) {
                    return '<span>' . $row->product_sku . '</span>';
                })
                ->addColumn('product_price_formatted', function ($row) {
                    return '<span>₹' . number_format($row->product_price, 2) . '</span>';
                })
                ->addColumn('virtual_product_badge', function ($row) {
                    if ($row->virtual_product == '1') {
                        return '<span class="badge bg-label-info">VIRTUAL</span>';
                    }
                    return '<span class="badge bg-label-primary">PHYSICAL</span>';
                })
                ->addColumn('status_badge', function ($row) {
                    if ($row->status == '1') {
                        return '<span class="badge bg-success">ACTIVE</span>';
                    }
                    return '<span class="badge1 bg-warning">INACTIVE</span>';
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('admin.product-master.edit', $row->id);
                    $deleteUrl = route('admin.product-master.destroy', $row->id);
                    $csrf = csrf_field();
                    $method = method_field('DELETE');

                    return '
                    <div class="dropdown">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="' . $editUrl . '">
                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                </a>
                            </li>
                            <li>
                                <form action="' . $deleteUrl . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this product?\')">
                                    ' . $csrf . '
                                    ' . $method . '
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bx bx-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>';
                })
                ->rawColumns(['checkbox', 'image', 'product_name_styled', 'product_sku_styled', 'product_price_formatted', 'virtual_product_badge', 'status_badge', 'action'])
                ->make(true);
        }
        return view('admin.product-master.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.product-master.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_sku' => 'required|string|unique:product_master,product_sku',
            'product_category' => 'required|string',
            'product_price' => 'required|numeric',
            'tax_slab' => 'required|string',
            'virtual_product' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('product_image')) {
            $imagePath = public_path('assets/product_master');
            if (!\Illuminate\Support\Facades\File::exists($imagePath)) {
                \Illuminate\Support\Facades\File::makeDirectory($imagePath, 0755, true);
            }
            $fileName = time() . '_' . $request->file('product_image')->getClientOriginalName();
            $request->file('product_image')->move($imagePath, $fileName);
            $data['product_image'] = 'assets/product_master/' . $fileName;
        }

        ProductMaster::create($data);

        return redirect()->route('admin.product-master.index')->with('success', 'Product created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = ProductMaster::findOrFail($id);
        return view('admin.product-master.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = ProductMaster::findOrFail($id);

        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_sku' => 'required|string|unique:product_master,product_sku,' . $id,
            'product_category' => 'required|string',
            'product_price' => 'required|numeric',
            'tax_slab' => 'required|string',
            'virtual_product' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('product_image')) {
            // Delete old image
            if ($product->product_image && \Illuminate\Support\Facades\File::exists(public_path($product->product_image))) {
                \Illuminate\Support\Facades\File::delete(public_path($product->product_image));
            }

            $imagePath = public_path('assets/product_master');
            $fileName = time() . '_' . $request->file('product_image')->getClientOriginalName();
            $request->file('product_image')->move($imagePath, $fileName);
            $data['product_image'] = 'assets/product_master/' . $fileName;
        }

        $product->update($data);

        return redirect()->route('admin.product-master.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = ProductMaster::findOrFail($id);

        if ($product->product_image && \Illuminate\Support\Facades\File::exists(public_path($product->product_image))) {
            \Illuminate\Support\Facades\File::delete(public_path($product->product_image));
        }

        $product->delete();

        return redirect()->route('admin.product-master.index')->with('success', 'Product deleted successfully.');
    }
}
