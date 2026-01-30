@extends('layouts/contentNavbarLayout')

@section('title', 'Rate Carts')

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Rate Carts</h5>
        <a href="{{ route('admin.rate_carts.create') }}" class="btn btn-primary">Add New Rate Cart</a>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead>
            <tr>
              <th>Sr</th>
              <th>Name</th>
              {{-- <th>Type</th>
              <th>COD Amount</th> --}}
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rateCarts as $key => $cart)
              <tr>
                <td>{{ $key + 1 }}</td>
               <td>{{ $cart->name }}</td>
                {{-- <td>{{ $cart->type }}</td>
                <td>{{ number_format($cart->cod_amount ?? 0, 2) }}</td> --}}
                <td>
                  @if($cart->name == 'custom')
                  -
                  @else
                    <a href="{{ route('admin.rate_carts.edit', $cart->id) }}" class="btn btn-sm btn-info">Edit</a>
                    <form action="{{ route('admin.rate_carts.destroy', $cart->id) }}" method="POST" style="display:inline-block;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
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
