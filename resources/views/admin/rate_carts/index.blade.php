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
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Rate Card</h5>
        <a href="{{ route('admin.rate_carts.create') }}" class="btn btn-primary">Add New Rate Card</a>
      </div>
      <div class="card-body">
        <div class="table-container">
          <table class="datatables-basic admin-table table table-bordered border-top mb-0">
            <thead class="table-header">
              <tr>
                <th data-name="sr">SR</th>
                <th data-name="name">NAME</th>
                <th data-name="actions">ACTIONS</th>
              </tr>
            </thead>
            <tbody>
              @foreach($rateCarts as $rateCart)
                <tr>
                  <td class="sr-col">{{ $loop->iteration }}</td>
                  <td>{{ $rateCart->name }}</td>
                  <td>
                    <div class="action-buttons d-flex gap-2">
                        <a href="{{ route('admin.rate_carts.edit', $rateCart->id) }}" class="btn-action btn-edit" title="Edit">
                            <i class="bx bx-edit-alt"></i>
                        </a>
                        <form action="{{ route('admin.rate_carts.destroy', $rateCart->id) }}" method="POST" class="d-inline-block delete-ratecart-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-action btn-delete btn-confirm-delete" title="Delete">
                                <i class="bx bx-trash"></i>
                            </button>
                        </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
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
    responsive: false,
    scrollX: false,
    dom: '<"row p-2 border-bottom"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"table-responsive"t><"row p-2 border-top"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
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

  $(document).on('click', '.btn-confirm-delete', function(e) {
    e.preventDefault();
    var form = $(this).closest('form');
    Swal.fire({
      title: 'Delete Rate Card',
      text: 'Are you sure you want to delete this rate card?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
});
</script>
@endsection
