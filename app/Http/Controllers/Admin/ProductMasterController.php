<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductMaster;
use DataTables;

use Illuminate\Http\Request;

class ProductMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $user = auth()->user();
            $query = ProductMaster::with('user')->latest();

            // If user is vendor (type == 1), only show their products
            if ($user && $user->type == 1) {
                $query->where('user_id', $user->id);
            }
            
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
                ->addColumn('vendor_name', function ($row) {
                    return $row->user ? $row->user->name : 'Admin';
                })
                ->addColumn('image', function ($row) {
                    if ($row->product_image) {
                        $src = filter_var($row->product_image, FILTER_VALIDATE_URL) ? $row->product_image : asset($row->product_image);
                        return '<div class="product-img-box mx-auto"><img src="' . $src . '" alt="product"></div>';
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
                    <div class="action-buttons d-flex gap-2">
                        <a href="' . $editUrl . '" class="btn-action btn-edit" title="Edit">
                            <i class="bx bx-edit-alt"></i>
                        </a>
                        <form action="' . $deleteUrl . '" method="POST" class="d-inline-block mb-0">
                            ' . $csrf . '
                            ' . $method . '
                            <button type="submit" class="btn-action btn-delete" title="Delete" onclick="return confirm(\'Are you sure you want to delete this product?\')">
                                <i class="bx bx-trash"></i>
                            </button>
                        </form>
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
        $vendors = \App\Models\User::where('type', 1)->get();
        return view('admin.product-master.create', compact('vendors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userId = (auth()->user()->type == 1) ? auth()->user()->id : $request->input('user_id', auth()->user()->id);

        $request->validate([
            'product_name' => 'string|max:255',
            'product_sku' => [
                'required',
                'string',
                \Illuminate\Validation\Rule::unique('product_master', 'product_sku')->where(function ($query) use ($userId) {
                    return $query->where('user_id', $userId);
                }),
            ],
            'product_category' => 'string',
            'product_price' => 'numeric',
            'tax_slab' => 'string',
            'TaxIncluded' => 'nullable|in:0,1',
            'virtual_product' => 'in:0,1',
            'status' => 'in:0,1',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = $userId;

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
        $user = auth()->user();
        $query = ProductMaster::query();
        if ($user && $user->type == 1) {
            $query->where('user_id', $user->id);
        }
        $product = $query->findOrFail($id);
        $vendors = \App\Models\User::where('type', 1)->get();
        return view('admin.product-master.edit', compact('product', 'vendors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = auth()->user();
        $query = ProductMaster::query();
        if ($user && $user->type == 1) {
            $query->where('user_id', $user->id);
        }
        $product = $query->findOrFail($id);

        $userId = (auth()->user()->type == 1) ? auth()->user()->id : $request->input('user_id', $product->user_id);

        $request->validate([
            'product_name' => 'string|max:255',
            'product_sku' => [
                'required',
                'string',
                \Illuminate\Validation\Rule::unique('product_master', 'product_sku')
                    ->where(function ($query) use ($userId) {
                        return $query->where('user_id', $userId);
                    })
                    ->ignore($id),
            ],
            'product_category' => 'string',
            'product_price' => 'numeric',
            'tax_slab' => 'string',
            'TaxIncluded' => 'nullable|in:0,1',
            'virtual_product' => 'in:0,1',
            'status' => 'in:0,1',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = $userId;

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
        $user = auth()->user();
        $query = ProductMaster::query();
        if ($user && $user->type == 1) {
            $query->where('user_id', $user->id);
        }
        $product = $query->findOrFail($id);

        if ($product->product_image && \Illuminate\Support\Facades\File::exists(public_path($product->product_image))) {
            \Illuminate\Support\Facades\File::delete(public_path($product->product_image));
        }

        $product->delete();

        return redirect()->route('admin.product-master.index')->with('success', 'Product deleted successfully.');
    }
}
