<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use DataTables;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::where('type', 2)->with('role')->latest();

            // Apply date range filters
            $dateField = $request->get('date_field', 'created_at');
            if ($request->has('from_date') && !empty($request->from_date)) {
                $query->whereDate($dateField, '>=', $request->from_date);
            }
            if ($request->has('to_date') && !empty($request->to_date)) {
                $query->whereDate($dateField, '<=', $request->to_date);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('users.name', 'like', "%{$search}%")
                                ->orWhere('users.mobile_no', 'like', "%{$search}%")
                                ->orWhere('users.email', 'like', "%{$search}%")
                                ->orWhere('users.status', 'like', "%{$search}%")
                                ->orWhere('users.created_at', 'like', "%{$search}%")
                                ->orWhereHas('role', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                });
                        });
                    }

                    $columns = $request->input('columns');
                    if (is_array($columns)) {
                        foreach ($columns as $column) {
                            $searchValue = $column['search']['value'] ?? null;
                            if ($searchValue && $searchValue !== '') {
                                $colName = $column['name'] ?? null;
                                switch ($colName) {
                                    case 'name':
                                        $query->where('name', 'like', "%{$searchValue}%");
                                        break;
                                    case 'mobile_no':
                                        $query->where('mobile_no', 'like', "%{$searchValue}%");
                                        break;
                                    case 'email':
                                        $query->where('email', 'like', "%{$searchValue}%");
                                        break;
                                    case 'role_name':
                                        $query->whereHas('role', function ($q) use ($searchValue) {
                                            $q->where('name', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'status':
                                        $statusMap = ['active' => 1, 'inactive' => 0];
                                        $searchLower = strtolower(trim($searchValue));
                                        $mappedValue = $statusMap[$searchLower] ?? null;
                                        if ($mappedValue !== null) {
                                            $query->where('status', $mappedValue);
                                        } else {
                                            $query->where('status', 'like', "%{$searchValue}%");
                                        }
                                        break;
                                    case 'created_at':
                                        $query->whereDate('created_at', $searchValue);
                                        break;
                                }
                            }
                        }
                    }
                })
                ->addColumn('role_name', function ($row) {
                    if ($row->role) {
                        return '<span class="status-badge badge-primary">' . $row->role->name . '</span>';
                    }
                    return '<span class="status-badge badge-info">No Role</span>';
                })
                ->addColumn('status', function ($row) {
                    if ($row->status == 1) {
                        return '<span class="status-badge badge-success">Active</span>';
                    }
                    return '<span class="status-badge badge-danger">Inactive</span>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('Y-m-d');
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('admin.staff.edit', $row->id);
                    $deleteUrl = route('admin.staff.destroy', $row->id);
                    $csrf = csrf_field();
                    $method = method_field('DELETE');

                    return '
                    <div class="action-buttons">
                        <a href="' . $editUrl . '" class="btn-action btn-edit" title="Edit">
                            <i class="bx bx-edit"></i>
                        </a>
                        <form action="' . $deleteUrl . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this staff member?\')">
                            ' . $csrf . '
                            ' . $method . '
                            <button type="submit" class="btn-action btn-delete" title="Delete">
                                <i class="bx bx-trash"></i>
                            </button>
                        </form>
                    </div>';
                })
                ->rawColumns(['role_name', 'status', 'action'])
                ->make(true);
        }

        return view('admin.staff.index');
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:role,id',
            'status' => 'required|in:0,1',
            'company' => 'nullable|string|max:255',
            'mobile_no' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'status' => $request->status,
            'type' => 2,
            'company' => $request->company,
            'mobile_no' => $request->mobile_no,
            'gender' => $request->gender,
            'address' => $request->address,
            'zip_code' => $request->zip_code,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff created successfully');
    }

    public function edit($id)
    {
        $staff = User::where('type', 2)->findOrFail($id);
        $roles = Role::all();
        return view('admin.staff.edit', compact('staff', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $staff = User::where('type', 2)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $staff->id,
            'role_id' => 'required|exists:role,id',
            'status' => 'required|in:0,1',
            'company' => 'nullable|string|max:255',
            'mobile_no' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'status' => $request->status,
            'company' => $request->company,
            'mobile_no' => $request->mobile_no,
            'gender' => $request->gender,
            'address' => $request->address,
            'zip_code' => $request->zip_code,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $staff->update($data);

        return redirect()->route('admin.staff.index')->with('success', 'Staff updated successfully');
    }

    public function destroy($id)
    {
        $staff = User::where('type', 2)->findOrFail($id);
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff deleted successfully');
    }
}
