@extends('layouts/contentNavbarLayout')

@section('title', __('Credit Note Details'))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ __('Credit Note Details') }}</h5>
                <div>
                    @if(Auth::user()->type == 0)
                    <a href="{{ route('admin.credit-notes.edit', $creditNote->id) }}" class="btn btn-primary btn-sm me-2">
                        <i class="bx bx-edit me-1"></i>{{ __('Edit') }}
                    </a>
                    @endif
                    <a href="{{ route('admin.credit-notes.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-arrow-back me-1"></i>{{ __('Back') }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('Vendor Name') }}</label>
                            <p class="form-control-plaintext">{{ $creditNote->user->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('Company') }}</label>
                            <p class="form-control-plaintext">{{ $creditNote->user->company ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('Vendor State') }}</label>
                            <p class="form-control-plaintext">{{ $creditNote->user->state ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('Created Date') }}</label>
                            <p class="form-control-plaintext">{{ $creditNote->created_at->format('d-m-Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('AWB Numbers') }}</label>
                            <div class="border rounded p-3 bg-light">
                                @php
                                    $awbNumbers = explode(',', $creditNote->awb_number);
                                @endphp
                                @foreach($awbNumbers as $awb)
                                    <span class="badge bg-primary me-1 mb-1">{{ trim($awb) }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- GST Calculation Display -->
                <div class="row">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h6 class="mb-0">{{ __('GST Calculation') }}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h6 class="text-muted">{{ __('Base Amount') }}</h6>
                                            <h4 class="text-primary">₹{{ number_format($creditNote->amount, 2) }}</h4>
                                        </div>
                                    </div>
                                    @if($creditNote->cgst > 0)
                                    <div class="col-md-2">
                                        <div class="text-center">
                                            <h6 class="text-muted">{{ __('CGST (9%)') }}</h6>
                                            <h5 class="text-info">₹{{ number_format($creditNote->cgst, 2) }}</h5>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="text-center">
                                            <h6 class="text-muted">{{ __('SGST (9%)') }}</h6>
                                            <h5 class="text-info">₹{{ number_format($creditNote->sgst, 2) }}</h5>
                                        </div>
                                    </div>
                                    @endif
                                    @if($creditNote->igst > 0)
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h6 class="text-muted">{{ __('IGST (18%)') }}</h6>
                                            <h5 class="text-info">₹{{ number_format($creditNote->igst, 2) }}</h5>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-md-{{ $creditNote->igst > 0 ? '3' : '5' }}">
                                        <div class="text-center">
                                            <h6 class="text-muted">{{ __('Net Amount') }}</h6>
                                            <h3 class="text-success fw-bold">₹{{ number_format($creditNote->net_amount, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection