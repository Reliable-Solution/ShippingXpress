<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use DataTables;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Warehouse::with('user');

            // Filter by user type - vendors see only their warehouses
            if (auth()->user()->type == 1) {
                $query->where('contact_name', auth()->user()->id);
            }

            // Apply date range filters
            if ($request->has('from_date') && !empty($request->from_date)) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }
            if ($request->has('to_date') && !empty($request->to_date)) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('status', function ($row) {
                    return $row->status ?
                        '<span class="badge bg-success">Active</span>' :
                        '<span class="badge bg-secondary">Inactive</span>';
                })
                ->addColumn('is_default', function ($row) {
                    return $row->is_default ?
                        '<span class="badge bg-primary">Default</span>' :
                        '<span class="badge bg-light text-dark">No</span>';
                })
                ->addColumn('contact', function ($row) {
                    $contact = '';
                    if ($row->user) {
                        $contact .= '<div>' . $row->user->name . '</div>';
                    }
                    if ($row->contact_number) {
                        $contact .= '<small class="text-muted">' . $row->contact_number . '</small>';
                    }
                    return $contact;
                })
                ->addColumn('location', function ($row) {
                    return '<div>' . $row->city . ', ' . $row->state . '</div>' .
                           '<small class="text-muted">' . $row->country . ' - ' . $row->zip_code . '</small>';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="dropdown">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="' . route('admin.warehouses.edit', $row->id) . '">
                                <i class="bx bx-edit-alt me-1"></i> Edit
                            </a>
                            <form action="' . route('admin.warehouses.destroy', $row->id) . '" method="POST" class="d-inline">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button type="submit" class="dropdown-item text-danger"
                                        onclick="return confirm(\'Are you sure you want to delete this warehouse?\')">
                                    <i class="bx bx-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>';
                })
                ->rawColumns(['status', 'is_default', 'contact', 'location', 'action'])
                ->make(true);
        }

        return view('admin.warehouses.index');
    }

    public function create()
    {
        return view('admin.warehouses.create');
    }

    public function store(WarehouseRequest $request)
    {
        $data = $request->validated();

        // Handle file upload
        if ($request->hasFile('label_logo')) {
            $file = $request->file('label_logo');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $data['label_logo'] = 'img/' . $filename;
        }

        // Handle label_settings JSON
        $data['label_settings'] = $request->input('label_settings', []);

        // If this warehouse is set as default, unset others
        if ($data['is_default']) {
            Warehouse::where('is_default', true)->update(['is_default' => false]);
        }

        Warehouse::create($data);

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Warehouse created successfully.');
    }

    public function edit($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        return view('admin.warehouses.edit', compact('warehouse'));
    }

    public function update(WarehouseRequest $request, $id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $data = $request->validated();

        // Handle file upload
        if ($request->hasFile('label_logo')) {
            // Delete old logo
            if ($warehouse->label_logo && file_exists(public_path($warehouse->label_logo))) {
                unlink(public_path($warehouse->label_logo));
            }
            $file = $request->file('label_logo');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $data['label_logo'] = 'img/' . $filename;
        }

        // Handle label_settings JSON
        $data['label_settings'] = $request->input('label_settings', []);

        // If this warehouse is set as default, unset others
        if ($data['is_default'] && !$warehouse->is_default) {
            Warehouse::where('is_default', true)->update(['is_default' => false]);
        }

        $warehouse->update($data);

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Warehouse updated successfully.');
    }

    public function destroy($id)
    {
        $warehouse = Warehouse::findOrFail($id);

        // Delete logo file
        if ($warehouse->label_logo && file_exists(public_path($warehouse->label_logo))) {
            unlink(public_path($warehouse->label_logo));
        }

        $warehouse->delete();

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Warehouse deleted successfully.');
    }
}
