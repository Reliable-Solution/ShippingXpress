<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DataTables;
use App\Helpers\NotificationHelper;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Ticket::with('user')->latest();

            // Filter tickets based on user type
            if (auth()->user()->type == 1) {
                // Vendors see only their own tickets
                $query->where('user_id', auth()->id());
            }
            // Admins (type 0) see all tickets - no additional filter needed

            // Apply filters
            if ($request->has('vendor_id') && !empty($request->vendor_id)) {
                $query->where('user_id', $request->vendor_id);
            }

            if ($request->has('status') && !empty($request->status)) {
                $query->where('status', $request->status);
            }

            // Get date field selection (default to created_at)
            $dateField = $request->get('date_field', 'created_at');

            // Apply date range filters based on selected field
            if ($request->has('from_date') && !empty($request->from_date)) {
                $query->whereDate($dateField, '>=', $request->from_date);
            }
            if ($request->has('to_date') && !empty($request->to_date)) {
                $query->whereDate($dateField, '<=', $request->to_date);
            }

            return DataTables::of( $query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('tickets.awb_number', 'like', "%{$search}%")
                                ->orWhere('tickets.description', 'like', "%{$search}%")
                                ->orWhere('tickets.status', 'like', "%{$search}%")
                                ->orWhere('tickets.created_at', 'like', "%{$search}%")
                                ->orWhereHas('user', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%")
                                    ->orWhere('contact_name', 'like', "%{$search}%")
                                    ->orWhere('contact_phone', 'like', "%{$search}%");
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
                                    case 'awb_number':
                                        $query->where('awb_number', 'like', "%{$searchValue}%");
                                        break;
                                    case 'user_name':
                                        $query->where(function ($q) use ($searchValue) {
                                            $q->whereHas('user', function ($q2) use ($searchValue) {
                                                $q2->where('name', 'like', "%{$searchValue}%");
                                            })
                                            ->orWhere('contact_name', 'like', "%{$searchValue}%")
                                            ->orWhere('contact_phone', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'description':
                                        $query->where('description', 'like', "%{$searchValue}%");
                                        break;
                                    case 'status':
                                        $statusMap = ['open' => 'open', 'resolved' => 'resolved'];
                                        $mappedValue = $statusMap[strtolower(trim($searchValue))] ?? null;
                                        if ($mappedValue) {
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
                ->addColumn('status', function ($row) {
                    $statusClasses = [
                        'open' => 'bg-warning',
                        'resolved' => 'bg-success',
                    ];
                    $statusClass = $statusClasses[$row->status] ?? 'bg-light text-dark';
                    $badgeClass = ($row->status == 'resolved') ? 'badge' : 'badge1';
                    return '<span class="' . $badgeClass . ' ' . $statusClass . '">' . ucfirst($row->status) . '</span>';
                })
                ->addColumn('contact', function ($row) {
                    $userName = $row->user ? $row->user->name : 'N/A';
                    return '<div>' . $userName . '</div>' .
                           '<small class="text-muted">' . $row->contact_phone . '</small>';
                })
                ->addColumn('description', function ($row) {
                    return $row->description ?
                        '<span title="' . htmlspecialchars($row->description) . '">' .
                        Str::limit($row->description, 50) . '</span>' :
                        '<span class="text-muted">No description</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="action-buttons">
                        <a href="' . route('admin.tickets.edit', $row->id) . '"
                        class="btn-action btn-edit" title="Edit">
                            <i class="bx bx-edit-alt"></i>
                        </a>
                        <form action="' . route('admin.tickets.destroy', $row->id) . '"
                            method="POST"
                            style="display:inline-block;">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit"
                                    class="btn-action btn-delete" title="Delete"
                                    onclick="return confirm(\'Are you sure you want to delete this ticket?\')">
                                <i class="bx bx-trash"></i>
                            </button>
                        </form>
                        </div>
                    ';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('Y-m-d');
                })
                ->rawColumns(['status', 'contact', 'description', 'action'])
                ->make(true);
        }

        $allVendorData = [];
        if (auth()->user()->type == 0 || auth()->user()->type == 2) {
            $allVendorData = \App\Models\User::where('type', 1)->orderBy('name')->get(['id', 'name']);
        }

        return view('admin.tickets.index', compact('allVendorData'));
    }

    public function create()
    {
        return view('admin.tickets.create');
    }

    public function store(TicketRequest $request)
    {
        $data = $request->validated();

        // Auto-assign user_id for vendors
        if (auth()->user()->type == 1) {
            $data['user_id'] = auth()->id();
            $data['status'] = 'open'; // Default status for vendor tickets
        }

        $ticket = Ticket::create($data);

        // Notify Admin when vendor creates a ticket
        if (auth()->user()->type == 1) {
            NotificationHelper::sendAdmin(
                "New Ticket: " . $data['awb_number'],
                auth()->user()->name . " has raised a new support ticket.",
                'ticket',
                route('admin.tickets.edit', $ticket->id)
            );
        }

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Ticket created successfully.');
    }

    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('admin.tickets.edit', compact('ticket'));
    }

    public function update(TicketRequest $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $data = $request->validated();

        // Prevent vendors from updating admin response
        if (auth()->user()->type == 1) {
            unset($data['description1']);
        }

        $ticket->update($data);

        // Notify Vendor when admin updates a ticket
        if (auth()->user()->type == 0 && $ticket->user_id) {
            NotificationHelper::send(
                $ticket->user_id,
                "Ticket Updated: " . $ticket->awb_number,
                "An admin has replied to your support ticket.",
                'ticket',
                route('admin.tickets.edit', $ticket->id)
            );
        }

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Ticket updated successfully.');
    }

    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Ticket deleted successfully.');
    }
}
