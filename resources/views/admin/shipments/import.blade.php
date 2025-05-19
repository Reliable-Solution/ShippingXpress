@extends('layouts/contentNavbarLayout')

@section('title', 'Import Shipments')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        <div class="card">
            <div class="card-header border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Import Shipments</h5>
                    <a href="{{ route('admin.remittances') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i> Back to Remittances
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form id="importForm" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="card-title mb-0">Upload CSV File</h6>
                                        <a href="{{ asset('samples/Remittance_sample.xlsx') }}" class="btn btn-outline-primary btn-sm" download>
                                            <i class="bx bx-download me-1"></i> Download Sample File
                                        </a>
                                    </div>
                                    <div class="mb-3">
                                        <label for="file" class="form-label">Select CSV File</label>
                                        <input type="file" name="file" id="file" accept=".csv" required
                                            class="form-control">
                                        <small class="text-muted">Please ensure your CSV file contains the following columns: Shipment ID, Shipment Date, Order ID, Order No, Carrier Name, AWB, Collectable Amount, Order Amount, Delivery Date, RTO amount</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-import me-1"></i> Import
                            </button>
                        </div>
                    </div>
                </form>

                <div id="importResults" class="mt-4 d-none">
                    <div class="card">
                        <div class="card-body">
                            <div class="alert alert-info mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="bx bx-info-circle me-2 fs-4"></i>
                                    <div id="resultMessage"></div>
                                </div>
                            </div>

                            <div id="errorList" class="mt-4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
document.getElementById('importForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const resultsDiv = document.getElementById('importResults');
    const resultMessage = document.getElementById('resultMessage');
    const errorList = document.getElementById('errorList');
    
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i> Importing...';
    
    try {
        const response = await fetch('{{ route("admin.remittances.import") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const data = await response.json();
        
        resultsDiv.classList.remove('d-none');
        resultMessage.textContent = data.message;
        
        if (data.errors && data.errors.length > 0) {
            errorList.innerHTML = data.errors.map(error => `
                <div class="alert alert-danger mb-3">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="bx bx-error-circle fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-2">
                            <h6 class="alert-heading mb-1">Row ${error.row}</h6>
                            <ul class="mb-0 ps-3">
                                ${error.errors.map(err => `<li>${err}</li>`).join('')}
                            </ul>
                        </div>
                    </div>
                </div>
            `).join('');
        } else {
            errorList.innerHTML = '';
            // Reset the form and file input if there are no errors
            this.reset();
            document.getElementById('file').value = '';
        }

        // Hide results and reset form after 5 seconds
        setTimeout(() => {
            resultsDiv.classList.add('d-none');
            resultMessage.textContent = '';
            errorList.innerHTML = '';
            // Reset file input again to ensure it's cleared
            document.getElementById('file').value = '';
        }, 5000);

    } catch (error) {
        resultsDiv.classList.remove('d-none');
        resultMessage.textContent = 'An error occurred while importing the file.';
        errorList.innerHTML = `
            <div class="alert alert-danger">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <i class="bx bx-error-circle fs-4"></i>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="alert-heading mb-1">Error</h6>
                        <div>${error.message}</div>
                    </div>
                </div>
            </div>
        `;

        // Hide results after 10 seconds even if there's an error
        setTimeout(() => {
            resultsDiv.classList.add('d-none');
            resultMessage.textContent = '';
            errorList.innerHTML = '';
        }, 5000);
    } finally {
        submitButton.disabled = false;
        submitButton.innerHTML = '<i class="bx bx-import me-1"></i> Import';
    }
});
</script>
@endsection 