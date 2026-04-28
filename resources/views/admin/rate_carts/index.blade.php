@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'Rate Card';
@endphp


@section('title', 'Rate Carts')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
@endsection

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Rate Card</h5>
        <a href="{{ route('admin.rate_carts.create') }}" class="btn btn-primary">Add New Rate Card</a>
      </div>
      <div class="table-responsive">
        <table class="datatables-basic admin-table table table-bordered border-top mb-0">
          <thead class="table-header">
            <tr>
              <th data-name="sr">Sr</th>
              <th data-name="name">Name</th>
              {{-- <th>Type</th>
              <th>COD Amount</th> --}}
              <th data-name="actions">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rateCarts as $key => $cart)
              <tr>
                <td class="sr-col"></td>
               <td>{{ $cart->name }}</td>
                {{-- <td>{{ $cart->type }}</td>
                <td>{{ number_format($cart->cod_amount ?? 0, 2) }}</td> --}}
                <td>
                  @if($cart->name == 'custom')
                  -
                  @else
                    <div class="action-buttons">
                      <a href="{{ route('admin.rate_carts.edit', $cart->id) }}" class="btn-action btn-edit" title="Edit">
                        <i class="bx bx-edit"></i>
                      </a>
                      <form action="{{ route('admin.rate_carts.destroy', $cart->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action btn-delete" title="Delete" onclick="return confirm('Are you sure?')">
                          <i class="bx bx-trash"></i>
                        </button>
                      </form>
                    </div>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="4">No rate carts found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script>
$(document).ready(function() {
  var table = $('.datatables-basic').DataTable({
    responsive: true,
    dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>t<"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    columnDefs: [
      { 
        targets: 0, 
        name: 'sr',
        orderable: false, 
        searchable: false 
      },
      {
        targets: 1,
        name: 'name'
      },
      {
        targets: 2,
        name: 'actions',
        orderable: false,
        searchable: false
      }
    ],
    displayLength: 25,
    lengthMenu: [25, 50, 100, 500, 1000],
    buttons: [],
    language: {
      paginate: {
        previous: 'previous',
        next: 'next'
      }
    }
  });

  function updateSequence() {
    var info = table.page.info();
    // Try to find the column by name 'sr'
    var srCol = table.column('sr:name', {search:'applied', order:'applied'});
    if (srCol.any()) {
      srCol.nodes().each(function (cell, i) {
          cell.innerHTML = i + 1;
      });
    } else {
      // Fallback: find by class if name matching fails after reorder
      table.rows({search:'applied', order:'applied'}).every(function(rowIdx, tableLoop, rowLoop) {
        $(this.node()).find('.sr-col').html(rowLoop + 1);
      });
    }
  }

  // Bind to all relevant DataTables events
  table.on('order.dt search.dt draw.dt column-reorder.dt', updateSequence);
  
  // Hook into the custom column configuration modal
  $('#columnConfigModal').on('hidden.bs.modal', function() {
    setTimeout(updateSequence, 100);
  });

  // Catch the initial load and any deferred reordering from column-visibility.js
  setTimeout(updateSequence, 500);
  
  // Initial call
  updateSequence();
});
</script>
@endsection
