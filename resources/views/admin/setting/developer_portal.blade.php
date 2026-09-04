@extends('layouts/contentNavbarLayout')

@section('title', 'API Developer Section')

@section('content')
<div class="row">
  <div class="col-lg-12 mb-4">
    <div class="card">
      <div class="card-header border-bottom">
        <h4 class="card-title mb-0">API Developer Section</h4>
      </div>
      <div class="card-body mt-4">
        
        <!-- API Token Card -->
        <div class="card bg-label-primary shadow-none border mb-4">
          <div class="card-body">
            <h5 class="card-title text-primary mb-2">Your API Token</h5>
            <div class="input-group">
              <input type="text" class="form-control" id="api-token-input" value="{{ $user->api_token }}" readonly>
              <button class="btn btn-primary" type="button" onclick="copyToken()">
                <i class="bx bx-copy me-1"></i> Copy
              </button>
            </div>
            <p class="text-muted small mt-2 mb-0">Keep your API token secret. Anyone with this token can access your account.</p>
          </div>
        </div>

        <h4 class="mt-4 mb-3 border-bottom pb-2">API Documentation</h4>

        <!-- Accordion for APIs -->
        <div class="accordion" id="apiDocumentationAccordion">
          
          <!-- 1. Create Order -->
          <div class="card accordion-item active">
            <h2 class="accordion-header" id="headingCreateOrder">
              <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseCreateOrder" aria-expanded="true" aria-controls="collapseCreateOrder">
                <strong>1. Create Order</strong> &nbsp;|&nbsp; <span class="badge bg-label-success">POST</span> &nbsp; <code class="text-dark">/api/order/store</code>
              </button>
            </h2>

            <div id="collapseCreateOrder" class="accordion-collapse collapse show" data-bs-parent="#apiDocumentationAccordion">
              <div class="accordion-body">
                <p>Use this endpoint to create new forward shipping orders in the system.</p>
                
                <h6>Headers:</h6>
                <pre class="bg-dark text-white p-3 rounded">Content-Type: application/json
Authorization: Bearer {{ $user->api_token }}</pre>

                <h6 class="mt-3">Request Payload Parameters (JSON):</h6>
                <div class="table-responsive">
                  <table class="table table-bordered table-sm">
                    <thead>
                      <tr>
                        <th>Parameter</th>
                        <th>Type</th>
                        <th>Required</th>
                        <th>Description</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td><code>order_id</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td>Unique order ID.</td>
                      </tr>
                      <tr>
                        <td><code>payment_method</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td><code>Prepaid</code> or <code>COD</code>.</td>
                      </tr>
                      <!-- <tr>
                        <td><code>courier_category</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td><code>B2B</code> or <code>B2C</code>.</td>
                      </tr> -->
                      <tr>
                        <td><code>shipping_name</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td>Customer's first name.</td>
                      </tr>
                      <tr>
                        <td><code>shipping_address_1</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td>Shipping address line 1.</td>
                      </tr>
                      <tr>
                        <td><code>shipping_city</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td>City.</td>
                      </tr>
                      <tr>
                        <td><code>shipping_state</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td>State.</td>
                      </tr>
                      <tr>
                        <td><code>shipping_pincode</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td>Pincode.</td>
                      </tr>
                      <tr>
                        <td><code>shipping_phone</code></td>
                        <td>String</td>
                        <td>Yes</td>
                        <td>10-digit customer mobile number.</td>
                      </tr>
                      <tr>
                        <td><code>weight</code></td>
                        <td>Numeric</td>
                        <td>Yes</td>
                        <td>Weight of shipment in Kg.</td>
                      </tr>
                      <tr>
                        <td><code>length</code>, <code>breadth</code>, <code>height</code></td>
                        <td>Numeric</td>
                        <td>Yes</td>
                        <td>Dimensions in cm.</td>
                      </tr>
                      <tr>
                        <td><code>products</code></td>
                        <td>Array</td>
                        <td>Yes</td>
                        <td>List of products. Each item requires <code>product_name</code>, <code>product_qty</code>, and <code>product_price</code>.</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <h6 class="mt-3">cURL Example:</h6>
                <div class="position-relative">
                  <pre class="bg-dark text-white p-3 rounded" id="curl-create">curl -X POST "{{ url('/api/order/store') }}" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {{ $user->api_token }}" \
  -d '{
    "order_id": "{{ time() }}",
    "payment_method": "Prepaid",
    "shipping_name": "shipping xpress",
    "shipping_lname": "Javheri",
    "shipping_address_1": "123 Main St, Near Central Park",
    "shipping_city": "Ahmedabad",
    "shipping_state": "Gujarat",
    "shipping_pincode": "380001",
    "shipping_phone": "9876543210",
    "shipping_Alternative_phoneno": "9876543211",
    "toshipping_checkbox": true,
    "weight": 0.5,
    "length": 10,
    "breadth": 10,
    "height": 10,
    "products": [
      {
        "product_name": "Ski Wax",
        "product_qty": 1,
        "product_price": 500,
        "product_sku": "SKU-WAX-01"
      }
    ]
  }'</pre>
                  <button class="btn btn-sm btn-outline-light position-absolute top-0 end-0 m-2" onclick="copyContent('curl-create')">Copy cURL</button>
                </div>
              </div>
            </div>
          </div>

          <!-- 2. Cancel Order -->
          <div class="card accordion-item mt-3">
            <h2 class="accordion-header" id="headingCancelOrder">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseCancelOrder" aria-expanded="false" aria-controls="collapseCancelOrder">
                <strong>2. Cancel Order</strong> &nbsp;|&nbsp; <span class="badge bg-label-danger">POST</span> &nbsp; <code class="text-dark">/api/order/cancel</code>
              </button>
            </h2>
            <div id="collapseCancelOrder" class="accordion-collapse collapse" data-bs-parent="#apiDocumentationAccordion">
              <div class="accordion-body">
                <p>Cancel an order before it gets shipped.</p>
                
                <h6>Headers:</h6>
                <pre class="bg-dark text-white p-3 rounded">Content-Type: application/json
Authorization: Bearer {{ $user->api_token }}</pre>

                <h6 class="mt-3">Request Body (JSON):</h6>
                <pre class="bg-dark text-white p-3 rounded">{
  "order_id": "ORD12345"
}</pre>

                <h6 class="mt-3">cURL Example:</h6>
                <div class="position-relative">
                  <pre class="bg-dark text-white p-3 rounded" id="curl-cancel">curl -X POST "{{ url('/api/order/cancel') }}" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {{ $user->api_token }}" \
  -d '{
    "order_id": "ORD12345"
  }'</pre>
                  <button class="btn btn-sm btn-outline-light position-absolute top-0 end-0 m-2" onclick="copyContent('curl-cancel')">Copy cURL</button>
                </div>
              </div>
            </div>
          </div>

          <!-- 3. Track Order -->
          <div class="card accordion-item mt-3">
            <h2 class="accordion-header" id="headingTrackOrder">
              <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTrackOrder" aria-expanded="false" aria-controls="collapseTrackOrder">
                <strong>3. Track Order</strong> &nbsp;|&nbsp; <span class="badge bg-label-info">GET</span> &nbsp; <code class="text-dark">/api/order/track</code>
              </button>
            </h2>
            <div id="collapseTrackOrder" class="accordion-collapse collapse" data-bs-parent="#apiDocumentationAccordion">
              <div class="accordion-body">
                <p>Track order and shipping status.</p>
                
                <h6>Headers:</h6>
                <pre class="bg-dark text-white p-3 rounded">Authorization: Bearer {{ $user->api_token }}</pre>

                <h6 class="mt-3">Query Parameters:</h6>
                <p>Pass either <code>order_id</code> or <code>awb_number</code> in the query string.</p>

                <h6 class="mt-3">cURL Example:</h6>
                <div class="position-relative">
                  <pre class="bg-dark text-white p-3 rounded" id="curl-track">curl -X GET "{{ url('/api/order/track') }}?order_id=ORD12345" \
  -H "Authorization: Bearer {{ $user->api_token }}"</pre>
                  <button class="btn btn-sm btn-outline-light position-absolute top-0 end-0 m-2" onclick="copyContent('curl-track')">Copy cURL</button>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </div>
</div>

<script>
function copyToken() {
  var copyText = document.getElementById("api-token-input");
  copyText.select();
  copyText.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(copyText.value);
  toastr.success("Token copied successfully!");
}

function copyContent(elementId) {
  var text = document.getElementById(elementId).innerText;
  navigator.clipboard.writeText(text);
  toastr.success("cURL command copied successfully!");
}
</script>
@endsection
