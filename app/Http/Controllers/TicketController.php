<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DataTables;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Ticket::with('user');
            
            // Filter tickets based on user type
            if (auth()->user()->type == 1) {
                // Vendors see only their own tickets
                $query->where('user_id', auth()->id());
            }
            // Admins (type 0) see all tickets - no additional filter needed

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
                    $statusClasses = [
                        'open' => 'bg-warning',
                        'resolved' => 'bg-success',
                        'closed' => 'bg-secondary'
                    ];
                    $statusClass = $statusClasses[$row->status] ?? 'bg-light text-dark';
                    return '<span class="badge ' . $statusClass . '">' . ucfirst($row->status) . '</span>';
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
                    return '<div class="dropdown">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="' . route('admin.tickets.edit', $row->id) . '">
                                <i class="bx bx-edit-alt me-1"></i> Edit
                            </a>
                            <form action="' . route('admin.tickets.destroy', $row->id) . '" method="POST" class="d-inline">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button type="submit" class="dropdown-item text-danger"
                                        onclick="return confirm(\'Are you sure you want to delete this ticket?\')">
                                    <i class="bx bx-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>';
                })
                ->rawColumns(['status', 'contact', 'description', 'action'])
                ->make(true);
        }

        return view('admin.tickets.index');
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
        
        Ticket::create($data);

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
        $ticket->update($data);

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