@extends('layouts/contentNavbarLayout')

@php
$moduleName = 'COD Plan';
@endphp

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
@endsection

@section('content')

<style>
    .cod-wrapper {
        padding: 24px 16px;
    }

    .cod-title {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .cod-subtitle {
        font-size: 15px;
        color: #555;
        margin-bottom: 24px;
    }

    .cod-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    @media (max-width: 1024px) {
        .cod-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .cod-grid {
            grid-template-columns: 1fr;
        }
    }

    .cod-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

    .cod-card-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .cod-percentage {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .cod-percentage span {
        font-weight: 400;
        font-size: 13px;
        color: #555;
    }

    .cod-default-label {
        font-size: 13px;
        color: #888;
        margin-bottom: 6px;
    }

    .cod-info {
        font-size: 13px;
        color: #777;
        display: flex;
        align-items: flex-start;
        gap: 5px;
        margin-bottom: 8px;
    }

    .cod-remittance {
        font-size: 13px;
        color: #555;
        margin-bottom: 14px;
    }

    .cod-terms {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #444;
        margin-bottom: 16px;
        cursor: pointer;
    }

    .cod-terms input[type="checkbox"] {
        width: 15px;
        height: 15px;
        accent-color: #e53935;
        cursor: pointer;
    }

    .cod-terms a {
        color: #e53935;
        text-decoration: none;
    }

    .cod-terms a:hover {
        text-decoration: underline;
    }

    .cod-btn {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .cod-btn-active {
        background-color: #ef5350;
        color: #fff;
        cursor: default;
    }

    .cod-btn-activate {
        background-color: #e53935;
        color: #fff;
    }

    .cod-btn-activate:hover:not(:disabled) {
        background-color: #c62828;
    }

    .cod-btn-activate:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }

    .cod-empty {
        grid-column: span 4;
        text-align: center;
        color: #888;
        padding: 20px 0;
    }
</style>

<div class="cod-wrapper">
    <h4 class="cod-title">Early COD Remittance Plan</h4>
    <h5 class="cod-subtitle">Choose the best payment plan for your business</h5>

    <div class="cod-grid">
        @forelse($codPlans as $plan)
            <div class="cod-card">
                <div>
                    <p class="cod-card-title">{{ $plan->plan_name }}</p>

                    <p class="cod-percentage">
                        {{ $plan->percentage }}%
                        <span>of COD Amount</span>
                    </p>

                    @if($plan->is_default ?? false)
                        <p class="cod-default-label">(Default)</p>
                    @endif

                    <p class="cod-info">
                        <span>ℹ️</span>
                        <span>The Applicable transaction charges is {{ $plan->percentage }}% of the COD amount (Exclusive of GST)</span>
                    </p>

                    <p class="cod-remittance">
                        📅 Remittance frequency: 
                        @if(str_contains(strtolower($plan->plan_name), 't+4'))
                            Tuesday & Friday
                        @else
                            All Weekdays
                        @endif
                    </p>
                    @if($user->type == 1)
                        <label class="cod-terms">
                            <input type="checkbox" class="terms-checkbox" data-plan-id="{{ $plan->id }}" @if($user->plan_id == $plan->id) checked disabled @endif />
                            I have carefully read and agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal_{{ $plan->id }}">Terms & Conditions</a>
                        </label>
                    @endif
                </div>

                @if($user->plan_id == $plan->id)
                    <button class="cod-btn cod-btn-active">● Activated</button>
                @else
                    @if($user->type == 1)
                        <button class="cod-btn cod-btn-activate activate-btn" data-plan-id="{{ $plan->id }}" disabled>Activate</button>
                    @else
                        <button class="cod-btn cod-btn-activate activate-btn" data-plan-id="{{ $plan->id }}">Activate</button>
                    @endif
                @endif
            </div>
        @empty
            <div class="cod-empty">No COD plans available.</div>
        @endforelse
    </div>
</div>

@if($user->type == 1)
    @foreach($codPlans as $plan)
        @if($plan->terms_condition)
            <div class="modal fade" id="termsModal_{{ $plan->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Terms & Conditions - {{ $plan->plan_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            {!! $plan->terms_condition !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endif

<script>
    document.querySelectorAll('.terms-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const planId = this.dataset.planId;
            const btn = document.querySelector(`.activate-btn[data-plan-id="${planId}"]`);
            btn.disabled = !this.checked;
        });
    });

    document.querySelectorAll('.activate-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const planId = this.dataset.planId;
            const checkbox = document.querySelector(`input.terms-checkbox[data-plan-id="${planId}"]`);
            
            if (checkbox && !checkbox.checked) {
                toastr.error('Please accept Terms & Conditions first');
                return;
            }
            
            fetch(`/codplan/activate/${planId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success(data.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    toastr.error(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                toastr.error('An error occurred');
            });
        });
    });
</script>

@endsection
