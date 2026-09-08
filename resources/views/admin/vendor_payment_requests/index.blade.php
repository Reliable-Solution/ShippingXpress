@extends('layouts/contentNavbarLayout')

@php
$moduleName = "Wallet Recharge"
@endphp

@section('title', 'Wallet Recharge')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/css/admin-tables.css') }}" />
<style>
  .recharge-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s;
  }
  .balance-card {
    background: #fff;
    padding: 20px;
  }
  .balance-card .label {
    color: #6c757d;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
  }
  .balance-card .amount {
    font-size: 1.8rem;
    font-weight: 800;
    margin-top: 10px;
    color: #212529;
  }
  .amount-btn {
    border: 1px solid #e9ecef;
    background: #f8f9fa;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    width: 100%;
    text-align: center;
  }
  .amount-btn.active {
    background: #000;
    color: #fff;
    border-color: #000;
  }
  .payment-option {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: pointer;
    background: #f8f9fa;
  }
  .payment-option.active {
    border-color: #696cff;
    background: #fff;
  }
  .summary-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 0.95rem;
  }
  .summary-row.total {
    border-top: 1px solid #e9ecef;
    margin-top: 15px;
    padding-top: 15px;
    font-weight: 800;
    font-size: 1.1rem;
  }
  .btn-pay {
    background: #000;
    color: #fff;
    border: none;
    padding: 15px;
    border-radius: 8px;
    font-weight: 700;
    width: 100%;
    margin-top: 20px;
  }
  .btn-pay:hover {
    background: #23272b;
    color: #fff;
  }
  .bx-wallet-icon {
    background: #f8f9fa;
    padding: 8px;
    border-radius: 8px;
    margin-right: 10px;
  }
</style>
@endsection

@section('content')
<div class="container-xl flex-grow-1 container-p-y">
  
  <div class="row mb-4">
    <!-- Wallet Balance -->
    <div class="col-md-6 mb-3">
      <div class="card recharge-card balance-card">
        <div class="label">
          <span class="bx-wallet-icon"><i class="bx bx-wallet text-dark"></i></span>
          Wallet Balance
        </div>
        <div class="amount">₹ {{ number_format(auth()->user()->wallet_balance ?? 0, 2) }}</div>
      </div>
    </div>
    <!-- COD Balance -->
    <div class="col-md-6 mb-3">
      <div class="card recharge-card balance-card">
        <div class="label">
          <span class="bx-wallet-icon"><i class="bx bx-package text-dark"></i></span>
          COD Balance
        </div>
        <div class="amount">₹ {{ number_format($codBalance ?? 0, 2) }}</div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card recharge-card">
        <div class="card-body">
          <h5 class="fw-bold mb-4"><i class="bx bx-credit-card me-2"></i>Recharge Your Wallet</h5>
          
          <div class="mb-4">
            <label class="form-label fw-semibold">Enter The Amount</label>
            <div class="input-group input-group-lg border rounded-3 p-2">
              <span class="input-group-text bg-transparent border-0">₹</span>
              <input type="number" id="recharge_amount" class="form-control bg-transparent border-0 shadow-none" placeholder="500" value="500">
            </div>
          </div>

          <!-- Quick Select Buttons -->
          <div class="row mb-4">
            <div class="col-3"><div class="amount-btn active" data-value="500">₹500</div></div>
            <div class="col-3"><div class="amount-btn" data-value="1000">₹1000</div></div>
            <div class="col-3"><div class="amount-btn" data-value="2000">₹2000</div></div>
            <div class="col-3"><div class="amount-btn" data-value="5000">₹5000</div></div>
          </div>

          <!-- Recharge Using COD -->
          <div class="mb-4">
            <h6 class="fw-bold">Recharge using COD Balance</h6>
            <div class="payment-option" id="cod-utilisation-box">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="cod_utilisation_check">
                <label class="form-check-label fw-semibold" for="cod_utilisation_check">
                  COD Utilisation
                </label>
              </div>
            </div>
          </div>

          <!-- Online Payment -->
          <div class="mb-4">
            <h6 class="fw-bold">Online (UPI/Razorpay)</h6>
            <div class="payment-option border-primary bg-white" id="razorpay-box">
              <div class="form-check d-flex align-items-center">
                <input class="form-check-input" type="radio" checked id="razorpay_radio">
                <label class="form-check-label fw-semibold ms-2" for="razorpay_radio">
                  Razorpay Payment Gateway
                </label>
                <img src="https://razorpay.com/favicon.png" class="ms-auto" width="20">
              </div>
            </div>
          </div>

          <!-- Summary -->
          <div class="p-3 bg-light rounded-3 mb-4">
            <div class="summary-row text-muted">
              <span>You're paying:</span>
              <span id="summary-paying">₹ 500</span>
            </div>
            <div class="summary-row text-muted">
              <span>Razorpay Amount:</span>
              <span id="summary-razorpay">₹ 500</span>
            </div>
            <div class="summary-row text-muted">
              <span>COD Utilisation:</span>
              <span id="summary-cod">₹ 0</span>
            </div>
            <div class="summary-row total">
              <span>Total</span>
              <span id="summary-total">500</span>
            </div>
          </div>

          <button class="btn btn-pay" id="btn-pay-now">Pay Now: ₹ 500</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Existing Requests Table -->
  <!-- <div class="card recharge-card mt-5">
    <div class="card-header border-bottom">
      <h5 class="mb-0">Recent Payment / Recharge Requests</h5>
    </div>
    <div class="card-body pt-4">
        <table id="requestsTable" class="admin-table table table-bordered table-striped">
            <thead class="table-header">
                <tr>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Pay Amount</th>
                    <th>Transaction No</th>
                    <th>Remarks</th>
                    <th>Date</th>
                    <th>Proof</th>
                </tr>
            </thead>
        </table>
    </div>
  </div> -->

</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(function() {
    $('#requestsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.vendorPaymentRequests.vendorAjax") }}',
        columns: [
            { data: 'amount', name: 'amount' },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'pay_amount', name: 'pay_amount' },
            { data: 'transaction_no', name: 'transaction_no' },
            { data: 'remarks', name: 'remarks' },
            { data: 'created_at', name: 'created_at' },
            { data: 'proof', name: 'proof', orderable: false, searchable: false }
        ]
    });

    const codBalance = {{ $codBalance ?? 0 }};
    
    // Initial State: Disable COD utilization if balance is 0
    if (codBalance <= 0) {
      $('#cod_utilisation_check').prop('disabled', true);
      $('#cod-utilisation-box').addClass('opacity-50').css('cursor', 'not-allowed');
      $('#razorpay_radio').prop('checked', true);
    }
    
    function updateSummary() {
      let amount = parseFloat($('#recharge_amount').val()) || 0;
      let useCod = $('#cod_utilisation_check').is(':checked');
      let useRazorpay = $('#razorpay_radio').is(':checked');
      
      let codUtil = 0;
      let razorpayAmt = 0;

      if (useCod) {
        // If COD is selected, it covers as much of the amount as possible (up to balance)
        // BUT the user wants mutual exclusivity, so if COD is selected, we assume they want to pay FULLY with COD 
        // if they have enough balance. If they don't have enough, we should probably warn them or only allow what's available.
        // Given the request "razorpay uncheck", it seems they want to choose one method.
        codUtil = Math.min(amount, codBalance);
        razorpayAmt = 0; 
      } else if (useRazorpay) {
        codUtil = 0;
        razorpayAmt = amount;
      }
      
      $('#summary-paying').text('₹ ' + amount);
      $('#summary-razorpay').text('₹ ' + razorpayAmt);
      $('#summary-cod').text('₹ ' + codUtil);
      $('#summary-total').text(amount);
      
      // Update Pay Button text based on selection
      if (useCod) {
        $('#btn-pay-now').text('Recharge via COD: ₹ ' + codUtil);
        if (amount > codBalance) {
           $('#btn-pay-now').addClass('btn-danger').removeClass('btn-pay').text('Insufficient COD Balance');
        } else {
           $('#btn-pay-now').removeClass('btn-danger').addClass('btn-pay').text('Recharge via COD: ₹ ' + amount);
        }
      } else {
        $('#btn-pay-now').removeClass('btn-danger').addClass('btn-pay').text('Pay Now (Razorpay): ₹ ' + razorpayAmt);
      }
    }

    $('.amount-btn').click(function() {
      $('.amount-btn').removeClass('active');
      $(this).addClass('active');
      $('#recharge_amount').val($(this).data('value'));
      updateSummary();
    });

    $('#recharge_amount').on('input', function() {
      $('.amount-btn').removeClass('active');
      updateSummary();
    });

    $('#cod_utilisation_check').change(function() {
      if ($(this).is(':checked')) {
        $('#razorpay_radio').prop('checked', false);
      } else {
        $('#razorpay_radio').prop('checked', true);
      }
      updateSummary();
    });

    $('#razorpay_radio').change(function() {
      if ($(this).is(':checked')) {
        $('#cod_utilisation_check').prop('checked', false);
      }
      updateSummary();
    });

    // Also allow clicking the boxes themselves
    $('#cod-utilisation-box').click(function(e) {
      if (codBalance > 0 && e.target.id !== 'cod_utilisation_check') {
        $('#cod_utilisation_check').prop('checked', !$('#cod_utilisation_check').prop('checked')).trigger('change');
      }
    });

    $('#razorpay-box').click(function(e) {
      if (e.target.id !== 'razorpay_radio') {
        $('#razorpay_radio').prop('checked', true).trigger('change');
      }
    });

    $('#btn-pay-now').click(function() {
      let amount = parseFloat($('#recharge_amount').val()) || 0;
      if (amount <= 0) {
        toastr.warning('Please enter a valid amount');
        return;
      }

      let useCod = $('#cod_utilisation_check').is(':checked');
      let useRazorpay = $('#razorpay_radio').is(':checked');
      
      let codUtil = useCod ? Math.min(amount, codBalance) : 0;
      let razorpayAmt = useRazorpay ? amount : 0;

      if (useRazorpay && razorpayAmt > 0) {
        // Initiate Razorpay
        $.ajax({
          url: '{{ route("admin.vendorPaymentRequests.initiateRazorpay") }}',
          method: 'POST',
          data: {
            amount: razorpayAmt,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            var options = {
              "key": response.key,
              "amount": response.amount,
              "currency": "INR",
              "name": "ShippingXpress",
              "description": "Wallet Recharge",
              "order_id": response.id,
              "prefill": {
                "name": response.user.name,
                "email": response.user.email,
                "contact": response.user.contact
              },
              "config": {
                "display": {
                  "blocks": {
                    "upi": {
                      "name": "UPI",
                      "instruments": [
                        {
                          "method": "upi",
                          "vpa": true
                        },
                        {
                          "method": "upi",
                          "qr": true
                        }
                      ]
                    }
                  },
                  "preferences": {
                    "show_default_blocks": true
                  }
                }
              },
              "handler": function (response){
                  // Verify payment
                  $.ajax({
                    url: '{{ route("admin.vendorPaymentRequests.verifyRazorpay") }}',
                    method: 'POST',
                    data: {
                      razorpay_payment_id: response.razorpay_payment_id,
                      razorpay_order_id: response.razorpay_order_id,
                      razorpay_signature: response.razorpay_signature,
                      cod_util: codUtil,
                      total_amount: amount,
                      _token: '{{ csrf_token() }}'
                    },
                    success: function() {
                      location.reload();
                    }
                  });
              }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
          }
        });
      } else if (useCod && codUtil > 0) {
        if (amount > codBalance) {
           toastr.error('Insufficient COD balance for this amount.');
           return;
        }
        // Only COD utilization
        Swal.fire({
          title: 'Utilize COD Balance',
          text: 'Utilize ₹' + codUtil + ' from your COD balance to recharge wallet?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, proceed!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: '{{ route("admin.vendorPaymentRequests.utilizeCod") }}',
              method: 'POST',
              data: {
                amount: codUtil,
                _token: '{{ csrf_token() }}'
              },
              success: function() {
                location.reload();
              },
              error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'Failed to utilize COD balance.');
              }
            });
          }
        });
      }
    });

    updateSummary();
});
</script>
@endpush
