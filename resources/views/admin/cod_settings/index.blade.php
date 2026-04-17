@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'COD Settings';
@endphp

@section('title', __('COD Settings'))

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">{{ __('COD Settings Management') }}</h4>
                <p class="text-muted mb-0">{{ __('Configure T+1, T+2, T+3, T+4 day settings with percentages and GST') }}</p>
            </div>
        </div>

        <div class="card shadow-none bg-transparent">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover" style="border-collapse: separate; border-spacing: 0 10px;">
                    <thead>
                        <tr>
                            <th class="border-0">#</th>
                            <th class="border-0">{{ __('Plan Name') }}</th>
                            <th class="border-0">{{ __('Days') }}</th>
                            <th class="border-0">{{ __('COD %') }}</th>
                            <th class="border-0">{{ __('GST %') }}</th>
                            <th class="border-0">{{ __('Status') }}</th>
                            <th class="border-0">{{ __('Created Date') }}</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach($codPlans as $index => $plan)
                        <tr class="bg-white shadow-sm" style="border-radius: 8px;">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $plan->plan_name }}</strong>
                            </td>
                            <td>
                                @php
                                    $days = 1;
                                    if(str_contains(strtolower($plan->plan_name), 't+1')) $days = 1;
                                    elseif(str_contains(strtolower($plan->plan_name), 't+2')) $days = 2;
                                    elseif(str_contains(strtolower($plan->plan_name), 't+3')) $days = 3;
                                    elseif(str_contains(strtolower($plan->plan_name), 't+4')) $days = 4;
                                @endphp
                                {{ $days }}
                            </td>
                            <td>{{ number_format($plan->percentage, 2) }}%</td>
                            <td>18.00%</td>
                            <td>
                                <span class="badge bg-label-success rounded-pill px-3">{{ __('Active') }}</span>
                                @if(str_contains(strtolower($plan->plan_name), 'default'))
                                    <span class="badge bg-primary rounded-pill px-3 ms-1">{{ __('Default') }}</span>
                                @endif
                            </td>
                            <td>{{ $plan->created_at ? $plan->created_at->format('d M Y') : '07 Oct 2025' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease;
        background-color: #f8f9fa !important;
    }
    .badge.bg-label-success {
        background-color: #e8fadf !important;
        color: #71dd37 !important;
    }
</style>
@endsection
