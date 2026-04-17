@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Shipping Company";
@endphp

@section('title', __('Shipping Company'))

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        <div class="card">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ __('Shipping Company Credentials') }}</h5>
            </div>

            <div class="card-body mt-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>{{ __('Courier Name') }}</th>
                                <th>{{ __('API URL') }}</th>
                                <th>{{ __('Username') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach($credentials as $credential)
                            <tr>
                                <td><strong>{{ strtoupper($credential->courier_name) }}</strong></td>
                                <td>{{ $credential->api_url ?? 'N/A' }}</td>
                                <td>{{ $credential->username ?? 'N/A' }}</td>
                                <td>
                                    @if($credential->status)
                                        <span class="badge bg-label-success me-1">{{ __('Active') }}</span>
                                    @else
                                        <span class="badge bg-label-danger me-1">{{ __('Inactive') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.courier-credentials.edit', $credential->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-edit-alt me-1"></i> {{ __('Edit') }}
                                    </a>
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
