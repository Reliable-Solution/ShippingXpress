@extends('layouts/contentNavbarLayout')

@section('title', __('Orders'))

@section('vendor-style')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables-responsive.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/datatables.checkboxes.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/buttons.bootstrap5.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/css/rowgroup.bootstrap5.css') }}" />

<style>
/* ============================================
   IMPROVED MOBILE VIEW CSS - Replace existing mobile styles
   ============================================ */

/* Mobile responsive cards for datatable */
@media (max-width: 768px) {
    .datatables-basic thead {
        display: none !important;
    }

    .datatables-basic tbody tr {
        display: block;
        margin-bottom: 1rem;
        border: none;
        border-radius: 12px;
        padding: 0;
        background: white;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        position: relative;
        overflow: hidden;
    }

    /* Remove the purple header background */
    .datatables-basic tbody tr::before {
        display: none;
    }

    /* Checkbox positioning - moved to top left of card */
    .datatables-basic tbody td:first-child {
        position: absolute;
        top: 16px;
        left: 16px;
        padding: 0 !important;
        border: none;
        width: auto;
        display: block !important;
        z-index: 10;
        background: transparent !important;
    }

    .datatables-basic tbody td:first-child input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
        border: 2px solid #d1d5db;
        border-radius: 4px;
    }

    .datatables-basic tbody td:first-child::before {
        display: none;
    }

    /* Order number styling - first visible field */
    .datatables-basic tbody td:nth-child(2) {
        display: block !important;
        padding: 16px 16px 12px 50px !important;
        border: none !important;
        border-bottom: 1px solid #e5e7eb !important;
        color: #1f2937;
        font-weight: 700;
        font-size: 1rem;
        background: #f9fafb !important;
        margin-top: 0;
    }

    .datatables-basic tbody td:nth-child(2)::before {
        content: 'ORDER';
        display: block;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    /* All other fields */
    .datatables-basic tbody td:not(:first-child):not(:nth-child(2)) {
        display: block !important;
        padding: 14px 16px !important;
        border: none;
        border-bottom: 1px solid #f3f4f6;
        text-align: left;
        background: transparent !important;
        margin-top: 0;
    }

    /* AWB field styling */
    .datatables-basic tbody td:nth-child(3) {
        background: white !important;
        padding: 14px 16px !important;
    }

    .datatables-basic tbody td:last-child {
        border-bottom: none;
        background: #fafbfc !important;
        padding: 16px !important;
    }

    /* Field labels */
    .datatables-basic tbody td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 6px;
    }

    /* Field values styling */
    .datatables-basic tbody td > * {
        font-size: 0.9rem;
        color: #1f2937;
        font-weight: 500;
    }

    /* AWB and Tracking links */
    .datatables-basic tbody td a[href*="track_order"],
    .datatables-basic tbody td a[href*="labelPrintMobile"] {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 0;
    }

    .datatables-basic tbody td a[href*="track_order"]:hover,
    .datatables-basic tbody td a[href*="labelPrintMobile"]:hover {
        color: #1d4ed8;
    }

    /* Badges styling */
    .datatables-basic tbody td .badge {
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
        margin-top: 6px;
        display: inline-block;
    }

    .datatables-basic tbody td .badge.bg-danger {
        background: #fee2e2 !important;
        color: #dc2626 !important;
    }

    .datatables-basic tbody td .badge.bg-info {
        background: #dbeafe !important;
        color: #2563eb !important;
    }

    .datatables-basic tbody td .badge.bg-success {
        background: #d1fae5 !important;
        color: #059669 !important;
    }

    .datatables-basic tbody td .badge.bg-warning {
        background: #fef3c7 !important;
        color: #d97706 !important;
    }

    /* Copy label link */
    .datatables-basic tbody td a.copy-action,
    .datatables-basic tbody td a[onclick*="clipboard"] {
        color: #6b7280;
        font-size: 0.8rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 8px;
        padding: 4px 0;
    }

    .datatables-basic tbody td a.copy-action:hover,
    .datatables-basic tbody td a[onclick*="clipboard"]:hover {
        color: #2563eb;
    }

    /* Payment amount styling */
    .datatables-basic tbody td[data-label="Payment"] > div {
        color: #059669 !important;
        font-weight: 700 !important;
        font-size: 1.1rem !important;
    }

    /* Status buttons */
    .datatables-basic tbody td[data-label="Status"] .btn {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        border: 2px solid;
        margin: 4px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .datatables-basic tbody td[data-label="Status"] .btn-outline-success {
        background: #d1fae5;
        border-color: #059669;
        color: #059669;
    }

    .datatables-basic tbody td[data-label="Status"] .btn-outline-warning {
        background: #fef3c7;
        border-color: #d97706;
        color: #d97706;
    }

    .datatables-basic tbody td[data-label="Status"] .btn-outline-danger {
        background: #fee2e2;
        border-color: #dc2626;
        color: #dc2626;
    }

    .datatables-basic tbody td[data-label="Status"] .btn-outline-info {
        background: #dbeafe;
        border-color: #2563eb;
        color: #2563eb;
    }

    .datatables-basic tbody td[data-label="Status"] .btn-outline-primary {
        background: #e0e7ff;
        border-color: #6366f1;
        color: #6366f1;
    }

    .datatables-basic tbody td[data-label="Status"] .btn-outline-secondary {
        background: #f3f4f6;
        border-color: #6b7280;
        color: #6b7280;
    }

    .datatables-basic tbody td[data-label="Status"] .btn-outline-dark {
        background: #f3f4f6;
        border-color: #374151;
        color: #374151;
    }

    /* Editable fields styling */
    .editable-field {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .shipping-charges-value,
    .weight-value {
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 6px;
        background: #f3f4f6;
        display: inline-block;
        transition: background 0.2s;
        font-weight: 600;
    }

    .shipping-charges-value:hover,
    .weight-value:hover {
        background: #e5e7eb;
    }

    .shipping-charges-input,
    .weight-input {
        max-width: 100%;
        padding: 8px 12px;
        border: 2px solid #667eea;
        border-radius: 6px;
        font-size: 0.9rem;
    }

    /* Phone link styling */
    .datatables-basic tbody td[data-label="Phone"] a[href^="tel:"] {
        color: #2563eb;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        padding: 6px 0;
    }

    .datatables-basic tbody td[data-label="Phone"] a[href^="tel:"] i {
        font-size: 0.9rem;
    }

    /* Transport mode icons */
    .datatables-basic tbody td[data-label="Method"] i.fa-plane,
    .datatables-basic tbody td[data-label="Method"] i.fa-truck {
        color: #667eea;
        margin-right: 4px;
    }

    .datatables-basic tbody td[data-label="Method"] .text-muted {
        color: #6b7280 !important;
        font-size: 0.85rem;
    }

    /* Product name wrapping */
    .datatables-basic tbody td[data-label="Product"] > div {
        word-wrap: break-word;
        line-height: 1.5;
    }

    /* View Details link for lost items */
    .datatables-basic tbody td a.edit-order {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        margin-top: 8px;
        padding: 6px 0;
        font-size: 0.85rem;
    }

    .datatables-basic tbody td a.edit-order:hover {
        color: #5a67d8;
    }

    /* Adjust table responsive container */
    .card-datatable.table-responsive {
        overflow-x: visible;
        padding: 8px;
    }

    /* Fix filter section for mobile */
    .card-body#filterSection .row.g-3 {
        margin-bottom: 0;
    }

    .card-body#filterSection .col-md-3 {
        margin-bottom: 1rem;
        padding: 0 0.5rem;
    }

    /* Adjust header buttons for mobile */
    .card-header .btn-group {
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .card-header .btn-group .btn {
        flex: 1;
        min-width: 140px;
        margin: 0.25rem 0;
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
}

/* For very small mobile devices */
@media (max-width: 480px) {
    .datatables-basic tbody tr {
        margin-bottom: 0.875rem;
        border-radius: 10px;
    }

    .datatables-basic tbody td:not(:first-child):not(:nth-child(2)) {
        padding: 12px 14px !important;
        font-size: 0.875rem;
    }

    .datatables-basic tbody td::before {
        font-size: 0.7rem;
    }

    .datatables-basic tbody td:first-child {
        left: 14px;
        top: 11px;
    }

    .datatables-basic tbody td:nth-child(2) {
        left: 45px;
        top: 12px;
        font-size: 0.95rem;
    }

    .datatables-basic tbody td:nth-child(3) {
        margin-top: 48px;
    }
}

/* Status filter grid improvements */
.status-filter-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
}

.status-filter-grid .btn {
    flex-shrink: 0;
    white-space: nowrap;
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
}

/* Mobile view - grid layout with 2-3 buttons per row */
@media (max-width: 768px) {
    .status-filter-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        width: 100%;
    }

    .status-filter-grid .btn {
        width: 100%;
        text-align: center;
        font-size: 0.8125rem;
        padding: 0.5rem 0.25rem;
        white-space: normal;
        min-height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        word-break: break-word;
        line-height: 1.2;
    }
}

/* For very small mobile devices - 2 columns */
@media (max-width: 480px) {
    .status-filter-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
    }

    .status-filter-grid .btn {
        font-size: 0.75rem;
        padding: 0.375rem 0.25rem;
        min-height: 44px;
    }
}

/* For tablets and larger mobile - 3 columns */
@media (min-width: 481px) and (max-width: 768px) {
    .status-filter-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .status-filter-grid .btn {
        font-size: 0.8125rem;
        padding: 0.5rem 0.375rem;
    }
}

/* Ensure the header doesn't have fixed width */
.card-header.border-bottom.order-type.dataTables_custom_header.tab-1 {
    width: 100% !important;
}

/* Button active states */
.status-filter-grid .btn-dark {
    background-color: #374151;
    border-color: #374151;
    color: white;
}

.status-filter-grid .btn-outline-dark {
    border-color: #d1d5db;
    color: #374151;
}

.status-filter-grid .btn-outline-dark:hover {
    background-color: #374151;
    border-color: #374151;
    color: white;
}

/* Common styles for both views */
.datatables-basic tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    transition: all 0.3s ease;
}

/* Loading state */
.loader-main {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 9999;
}

/* ============================================
   IMPROVED MOBILE VIEW CSS - 2 COLUMNS LAYOUT
   ============================================ */

/* Mobile responsive cards for datatable */
@media (max-width: 768px) {
    .datatables-basic thead {
        display: none !important;
    }

    .datatables-basic tbody tr {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 12px;
        border: none;
        border-radius: 10px;
        padding: 0;
        background: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    /* Checkbox positioning - top left corner */
    .datatables-basic tbody td:first-child {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 0 !important;
        border: none;
        width: auto;
        display: block !important;
        z-index: 10;
        background: transparent !important;
    }

    .datatables-basic tbody td:first-child input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        border: 2px solid #d1d5db;
        border-radius: 4px;
    }

    .datatables-basic tbody td:first-child::before {
        display: none;
    }

    /* Order ID - Full width header */
    .datatables-basic tbody td:nth-child(2) {
        width: 100%;
        padding: 10px 12px 10px 38px !important;
        border: none !important;
        border-bottom: 1px solid #e5e7eb !important;
        color: #2563eb;
        font-weight: 700;
        font-size: 0.95rem;
        background: #f8f9fa !important;
        margin: 0;
        box-sizing: border-box;
    }

    .datatables-basic tbody td:nth-child(2)::before {
        display: none;
    }

    /* All other fields - 2 columns layout (50% width each) */
    .datatables-basic tbody td:nth-child(n+3):not(:last-child) {
        width: 50%;
        padding: 10px 10px !important;
        border: none;
        border-bottom: 1px solid #f3f4f6;
        border-right: 1px solid #f3f4f6;
        background: white !important;
        box-sizing: border-box;
        min-height: 70px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    /* Remove right border on even items (right column) */
    .datatables-basic tbody td:nth-child(even):not(:nth-child(2)):not(:last-child) {
        border-right: none;
    }

    /* AWB Number */
    .datatables-basic tbody td:nth-child(3)::before {
        content: '🔖 AWB';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* GlobalShip Tracking */
    .datatables-basic tbody td:nth-child(4)::before {
        content: '📍 TRACKING';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Date */
    .datatables-basic tbody td:nth-child(5)::before {
        content: '📅 Shipment Date';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .datatables-basic tbody td:nth-child(6)::before {
        content: '📅 Delivery Date';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Payment - COD Amount */
    .datatables-basic tbody td:nth-child(7) {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%) !important;
    }

    .datatables-basic tbody td:nth-child(7)::before {
        content: '💰 COD AMOUNT';
        display: block;
        font-weight: 600;
        color: #92400e;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Shipping Charges / Weight */
    .datatables-basic tbody td:nth-child(8)::before {
        /* content: '⚖️ WEIGHT'; */
        content: '💸 SHIPPING CHARGE';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Method / Courier */
    .datatables-basic tbody td:nth-child(9)::before {
        content: '🚚 COURIER';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Customer / Receiver */
    .datatables-basic tbody td:nth-child(10)::before {
        content: '👤 RECEIVER';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Phone / Mobile */
    .datatables-basic tbody td:nth-child(11)::before {
        content: '📱 MOBILE';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Net Amount */
    .datatables-basic tbody td:nth-child(12) {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%) !important;
    }

    .datatables-basic tbody td:nth-child(12)::before {
        /* content: '💸 NET AMOUNT'; */
        content: '⚖️ WEIGHT';
        display: block;
        font-weight: 600;
        color: #1e40af;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Product Description */
    .datatables-basic tbody td:nth-child(13)::before {
        content: '📝 PRODUCT';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Status - Full width at bottom */
    .datatables-basic tbody td:last-child {
        width: 100%;
        padding: 12px !important;
        border: none;
        border-top: 1px solid #e5e7eb;
        background: #f9fafb !important;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }

    .datatables-basic tbody td:last-child::before {
        content: '🚦 STATUS';
        display: block;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.65rem;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Field values styling */
    .datatables-basic tbody td > * {
        font-size: 0.8rem;
        color: #1f2937;
        font-weight: 500;
        line-height: 1.3;
    }

    /* Specific styling for value display */
    .datatables-basic tbody td > div,
    .datatables-basic tbody td > span:not(.badge) {
        font-size: 0.8rem;
        color: #1f2937;
        font-weight: 600;
    }

    /* COD Amount - Green bold */
    .datatables-basic tbody td:nth-child(7) > div,
    .datatables-basic tbody td:nth-child(7) > span:not(.badge) {
        color: #047857;
        font-weight: 700;
        font-size: 0.95rem;
    }

    /* Net Amount - Blue bold */
    .datatables-basic tbody td:nth-child(12) > div,
    .datatables-basic tbody td:nth-child(12) > span:not(.badge) {
        color: #1e40af;
        font-weight: 700;
        font-size: 0.85rem;
    }

    /* Links styling */
    .datatables-basic tbody td a[href*="track_order"],
    .datatables-basic tbody td a[href*="labelPrintMobile"] {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        font-size: 0.8rem;
        line-height: 1.3;
    }

    .datatables-basic tbody td a[href*="track_order"]:hover,
    .datatables-basic tbody td a[href*="labelPrintMobile"]:hover {
        text-decoration: underline;
    }

    /* Badges styling */
    .datatables-basic tbody td .badge {
        font-size: 0.6rem;
        padding: 2px 6px;
        border-radius: 4px;
        font-weight: 600;
        margin-top: 3px;
        display: inline-block;
        line-height: 1.2;
    }

    .datatables-basic tbody td .badge.bg-danger {
        background: #fee2e2 !important;
        color: #dc2626 !important;
    }

    .datatables-basic tbody td .badge.bg-info {
        background: #dbeafe !important;
        color: #2563eb !important;
    }

    .datatables-basic tbody td .badge.bg-success {
        background: #d1fae5 !important;
        color: #059669 !important;
    }

    .datatables-basic tbody td .badge.bg-warning {
        background: #fef3c7 !important;
        color: #d97706 !important;
    }

    /* Status buttons */
    .datatables-basic tbody td:last-child .btn {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
        border: none;
        margin: 0;
        text-align: center;
    }

    /* Copy label link */
    .datatables-basic tbody td a[onclick*="clipboard"] {
        color: #6b7280;
        font-size: 0.7rem;
        text-decoration: none;
        display: block;
        margin-top: 3px;
        line-height: 1.2;
    }

    .datatables-basic tbody td a[onclick*="clipboard"]:hover {
        color: #2563eb;
    }

    /* Editable fields */
    .editable-field {
        display: inline-block;
    }

    .shipping-charges-value,
    .weight-value {
        cursor: pointer;
        padding: 3px 6px;
        border-radius: 4px;
        background: #f3f4f6;
        display: inline-block;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .shipping-charges-value:hover,
    .weight-value:hover {
        background: #e5e7eb;
    }

    .shipping-charges-input,
    .weight-input {
        max-width: 100%;
        padding: 4px 8px;
        border: 2px solid #667eea;
        border-radius: 4px;
        font-size: 0.8rem;
    }

    /* Phone links with icons */
    .datatables-basic tbody td:nth-child(10) a[href^="tel:"] {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-block;
    }

    /* Text wrapping for long content */
    .datatables-basic tbody td {
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    /* Transport mode icons */
    .datatables-basic tbody td i.fa-plane,
    .datatables-basic tbody td i.fa-truck {
        color: #667eea;
        margin-right: 3px;
        font-size: 0.75rem;
    }

    /* Text muted styling */
    .datatables-basic tbody td .text-muted {
        color: #6b7280 !important;
        font-size: 0.75rem;
    }

    /* Adjust table responsive container */
    .card-datatable.table-responsive {
        overflow-x: visible;
        padding: 6px;
    }

    /* Card hover effect */
    .datatables-basic tbody tr:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        transition: all 0.2s ease;
    }
}

/* Status filter grid improvements */
.status-filter-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
}

.status-filter-grid .btn {
    flex-shrink: 0;
    white-space: nowrap;
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
}

/* Mobile view - grid layout with 2 buttons per row */
@media (max-width: 768px) {
    .status-filter-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 6px;
        width: 100%;
    }

    .status-filter-grid .btn {
        width: 100%;
        text-align: center;
        font-size: 0.75rem;
        padding: 0.45rem 0.25rem;
        white-space: normal;
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        word-break: break-word;
        line-height: 1.2;
    }

    /* Filter section improvements */
    .card-body#filterSection .col-md-3 {
        margin-bottom: 0.75rem;
        padding: 0 0.5rem;
    }

    /* Header buttons for mobile */
    .card-header .btn-group {
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .card-header .btn-group .btn {
        flex: 1;
        min-width: 130px;
        margin: 0.2rem 0;
        font-size: 0.8rem;
        padding: 0.45rem 0.6rem;
    }
}

/* For very small mobile devices */
@media (max-width: 480px) {
    .datatables-basic tbody tr {
        margin-bottom: 10px;
        border-radius: 8px;
    }

    .datatables-basic tbody td:nth-child(n+3):not(:last-child) {
        padding: 8px !important;
        min-height: 65px;
    }

    .datatables-basic tbody td::before {
        font-size: 0.6rem !important;
        margin-bottom: 3px;
    }

    .datatables-basic tbody td > * {
        font-size: 0.75rem !important;
    }

    .status-filter-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 5px;
    }

    .status-filter-grid .btn {
        font-size: 0.7rem;
        padding: 0.4rem 0.2rem;
        min-height: 42px;
    }
}

/* For tablets and larger mobile - 3 columns for status filter */
@media (min-width: 481px) and (max-width: 768px) {
    .status-filter-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

/* Loading state */
.loader-main {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 9999;
}
    /* Shipment Selection Modal Styles */
    #shipmentPartnerModal .courier-row {
        transition: all 0.2s ease-in-out;
        cursor: default;
    }
    #shipmentPartnerModal .courier-row:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }
    #shipmentPartnerModal .courier-logo-container {
        border: 1px solid #eee;
        transition: border-color 0.2s;
    }
    #shipmentPartnerModal .courier-row:hover .courier-logo-container {
        border-color: #696cff;
    }
    #shipmentPartnerModal .badge {
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    #shipmentPartnerModal .sticky-top {
        z-index: 10;
        top: 0;
    }
    /* Ensure SweetAlert appears above Bootstrap modals */
    .swal2-container {
        z-index: 100000 !important;
    }
    .hover-bg-light:hover {
        background-color: #f8f9fa !important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>
@endsection

@section('content')

@if (\Session::has('success'))
<div class="alert alert-success">
  <ul>
    <li>{!! \Session::get('success') !!}</li>
  </ul>
</div>
@endif
<div class="row">
  <div class="col-lg-12 mb-4 order-0">
    <div class="card">
      <div class="card-header border-bottom dataTables_custom_header">
        <div class="head-label text-center">
          <h5 class="card-title mb-0">{{ __('Shipments') }}</h5>
        </div>
        <div class="dt-action-buttons text-end">
          <div class="dt-buttons btn-group flex-wrap">
            {{-- Add Filters button --}}
            <button class="btn btn-label-primary me-2" id="toggleFiltersButton">
              <span><i class="bx bx-filter me-1"></i>{{ __('Filters') }}</span>
            </button>
          </div>
        </div>
      </div>

      {{-- Filter Section --}}
      <div class="card-body" id="filterSection" style="display: none;">
        <form id="filterForm">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Select the date range for filtering shipments.">{{ __('From Date:') }}</label>
              <input type="text" id="reportrange" autocomplete="off" data-start-date="" data-end-date="" class="form-control date-range-picker col-sm-12">
              <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="" placeholder="from">
              <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="" placeholder="to">
            </div>
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter one or more Order IDs, separated by commas.">{{ __('Order ID(s):') }}</label>
              <input type="text" id="filterOrderIds" class="form-control" placeholder="Order ids separated by comma">
            </div>
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Search by Product or Customer Details">{{ __('Search Query:') }}</label>
              <input type="text" id="filterSearchQuery" class="form-control" placeholder="Search Anything">
            </div>
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter one or more AWB numbers, separated by commas.">{{ __('AWB NO(s):') }}</label>
              <input type="text" id="filterAWBNOs" class="form-control" placeholder="AWB no(s) separated by comma">
            </div>
          </div>
          <div class="row g-3 mt-3">
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Enter the product name to filter shipments.">{{ __('Product Name:') }}</label>
              <input type="text" id="filterProductName" class="form-control" placeholder="Product name to search">
            </div>
            <div class="col-md-3">
              <label class="form-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Select the payment type for the orders.">{{ __('Payment Type:') }}</label>
              <select id="filterPaymentType" class="form-select">
                <option value="">{{ __('All') }}</option>
                <option value="COD">{{ __('COD') }}</option>
                <option value="prepaid">{{ __('Prepaid') }}</option>
                <option value="reverse">{{ __('Reverse') }}</option>
              </select>
            </div>
          </div>
          <div class="row g-3 mt-3">
            <div class="col-md-12 text-end">
              <button type="button" class="btn btn-success me-2">{{ __('Apply') }}</button>
              <button type="button" class="btn btn-secondary">{{ __('Clear') }}</button>
            </div>
          </div>
        </form>
      </div>

      <!-- sjr add 01 apr 2023 -->
      {{-- <div class="card-header border-bottom order-type dataTables_custom_header tab-1">
        <div class="head-label text-center">
          <div class="status-filter-grid" role="group">
            <a href="{{ route('admin.vendorShipmentShow') }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}}">All</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'book']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='book'?'btn-dark':'btn-outline-dark'}}">Booked ({{$nonShipCount}})</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'pendingPickup']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='pendingPickup'?'btn-dark':'btn-outline-dark'}}">Pending Pickup ({{$pendingPickupCount}})</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'inTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='inTransit'?'btn-dark':'btn-outline-dark'}}">In Transit ({{$inTransitCount}})</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'outForDelivery']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='outForDelivery'?'btn-dark':'btn-outline-dark'}}">Out For Delivery ({{$outForDeliveryCount}})</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'delivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='delivered'?'btn-dark':'btn-outline-dark'}}">Delivered ({{$deliveredCount}})</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}">Cancelled ({{$cancelCount}})</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'rto']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rto'?'btn-dark':'btn-outline-dark'}}">RTO ({{$rtoCount}})</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'rtoInTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoInTransit'?'btn-dark':'btn-outline-dark'}}">RTO In Transit ({{$rtoInTransitCount}})</a>
            <a href="{{ route('admin.vendorShipmentShow',['type' => 'rtoDelivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoDelivered'?'btn-dark':'btn-outline-dark'}}">RTO Delivered({{$rtoDeliveredCount}})</a>
            <!-- <a href="#" class="btn {{ isset($_GET['type']) && $_GET['type']=='calcel'?'btn-dark':'btn-outline-dark'}}">More <i class="fa fa-sort-desc" aria-hidden="true" style="align-self: start;"></i></a> -->
          </div>
        </div>
      </div> --}}

      {{--  --}}
      {{--  --}}
      {{-- Desktop: keep original grid layout --}}
        <div class="card-header border-bottom order-type dataTables_custom_header tab-1 d-none d-md-block">
            <div class="head-label text-center">
              <div class="status-filter-grid" role="group">
                  <a href="{{ route('admin.vendorShipmentShow') }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}}">All</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'book']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='book'?'btn-dark':'btn-outline-dark'}}">Booked ({{$nonShipCount}})</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'pendingPickup']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='pendingPickup'?'btn-dark':'btn-outline-dark'}}">Pending Pickup ({{$pendingPickupCount}})</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'inTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='inTransit'?'btn-dark':'btn-outline-dark'}}">In Transit ({{$inTransitCount}})</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'outForDelivery']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='outForDelivery'?'btn-dark':'btn-outline-dark'}}">Out For Delivery ({{$outForDeliveryCount}})</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'delivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='delivered'?'btn-dark':'btn-outline-dark'}}">Delivered ({{$deliveredCount}})</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}">Cancelled ({{$cancelCount}})</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'rto']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rto'?'btn-dark':'btn-outline-dark'}}">RTO ({{$rtoCount}})</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'rtoInTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoInTransit'?'btn-dark':'btn-outline-dark'}}">RTO In Transit ({{$rtoInTransitCount}})</a>
                  <a href="{{ route('admin.vendorShipmentShow',['type' => 'rtoDelivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoDelivered'?'btn-dark':'btn-outline-dark'}}">RTO Delivered({{$rtoDeliveredCount}})</a>
              </div>
            </div>
        </div>

        {{-- Mobile: horizontal scrollable button group (copies tab-2 look) --}}
        <div class="card-header border-bottom order-type dataTables_custom_header d-block d-md-none tab-1">
          <div class="head-label text-center">
            <div class="btn-group" role="group" style="overflow-x:auto; -webkit-overflow-scrolling: touch; white-space: nowrap; padding: 8px 6px;">
              <a href="{{ route('admin.vendorShipmentShow') }}" class="btn {{ isset($_GET['type'])?'btn-outline-dark':'btn-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">All</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'book']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='book'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">Booked ({{$nonShipCount}})</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'pendingPickup']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='pendingPickup'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">Pending Pickup ({{$pendingPickupCount}})</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'inTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='inTransit'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">In Transit ({{$inTransitCount}})</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'outForDelivery']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='outForDelivery'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">Out For Delivery ({{$outForDeliveryCount}})</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'delivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='delivered'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">Delivered ({{$deliveredCount}})</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'cancel']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='cancel'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">Cancelled ({{$cancelCount}})</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'rto']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rto'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">RTO ({{$rtoCount}})</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'rtoInTransit']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoInTransit'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">RTO In Transit ({{$rtoInTransitCount}})</a>
              <a href="{{ route('admin.vendorShipmentShow',['type' => 'rtoDelivered']) }}" class="btn {{ isset($_GET['type']) && $_GET['type']=='rtoDelivered'?'btn-dark':'btn-outline-dark'}}" style="display:inline-block; white-space:nowrap; margin-right:6px;">RTO Delivered({{$rtoDeliveredCount}})</a>
            </div>
          </div>
        </div>
      {{--  --}}
      {{--  --}}

      <div class="card-header border-bottom order-type dataTables_custom_header d-none tab-2">
        <div class="head-label text-center">
          <div class="btn-group" role="group" style="overflow-x:auto; -webkit-overflow-scrolling: touch; white-space: nowrap; padding: 8px 6px;">
            <a href="javascript:void(0)" class="btn btn-outline-dark" style="display:inline-block; white-space:nowrap; margin-right:6px;">
              <span id="count_row"></span>&nbsp;selected
            </a>
            <a href="javascript:void(0)" class="btn btn-outline-dark label-print" style="display:inline-block; white-space:nowrap; margin-right:6px;">
              <i class="fa fa-print" aria-hidden="true"></i>&nbsp; Print Label
            </a>
            <a href="javascript:void(0)" class="btn btn-outline-dark invoice-print" style="display:inline-block; white-space:nowrap; margin-right:6px;">
              <i class="fa fa-id-card" aria-hidden="true"></i>&nbsp; Print Invoice
            </a>
            <a href="javascript:void(0)" class="btn btn-outline-dark schedule-pickup" style="display:inline-block; white-space:nowrap; margin-right:6px;">
              <i class="fa fa-truck" aria-hidden="true"></i>&nbsp; Schedule Pickup
            </a>
            <a href="javascript:void(0)" class="btn btn-outline-dark cancel-order" style="display:inline-block; white-space:nowrap; margin-right:6px;">
              <i class="fa fa-ban" aria-hidden="true"></i>&nbsp; Cancel
            </a>
            <a href="javascript:void(0)" class="btn btn-outline-dark print-pick-list" style="display:inline-block; white-space:nowrap; margin-right:6px;">
              <i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Print Pick List
            </a>
            <a href="javascript:void(0)" class="btn btn-outline-dark delete-shipment" style="display:inline-block; white-space:nowrap; margin-right:6px;">
              <i class="fa fa-th-list" aria-hidden="true"></i>&nbsp; Delete Shipment
            </a>
          </div>
        </div>
      </div>
      <!-- sjr end -->

      <div class="card-datatable table-responsive">
        <table class="datatables-basic table border-top">
          <thead>
            <tr>
              <th><input type="checkbox" name="select_all" id="select_all" class="styled" onclick="select_all(this);"></th>
              <th>{{ __('Order') }}</th>
              <th>{{ __('AWB') }}</th>
              <th>{{ __('GlobalShip Tracking number') }}</th>
              <th>{{ __('Shipment Date') }}</th>
              <th>{{ __('Delivery Date') }}</th>
              <th>{{ __('Payment') }}</th>
              <th>{{ __('Shipping Charges') }}</th>
              <th>{{ __('Method') }}</th>
              <th>{{ __('Customer') }}</th>
              <th>{{ __('Phone') }} <i class="fa fa-phone"></i></th>
              <th>{{ __('Weight') }}</th>
              <th>{{ __('Product') }}</th>
              <th>{{ __('Status') }}</th>
            </tr>
          </thead>
          <tbody>
              <!-- DataTable will populate this -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- model -->
<div class="modal fade shipmentmodel bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Ship Your Package Now</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="idForm" action="" method="POST">
        @csrf
        <div class="modal-body">
          <div class='row array-append'>
          </div>
        </div>
        <div class="modal-footer" style="display: -webkit-inline-box !important;">
          <div class="form-group float-left" style="margin-right:300px">
            <input type="text" class="form-control" id="shippingrate" name="shippingrate" placeholder="Enter Shpping Rate">
          </div>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-disable">Create Order</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- model end -->

<!-- Single Shipment Selection Modal -->
<div class="modal fade" id="shipmentPartnerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-primary text-white py-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-white rounded-circle p-2 me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                        <i class="bx bx-package text-primary fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white mb-0 fw-bold">Select Courier Partner</h5>
                        <p class="text-white-50 mb-0 small">Compare rates and ship your order</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <!-- Left Side: Order Details -->
                    <div class="col-lg-4 bg-light p-4 border-end">
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Order Details</h6>
                        
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold d-block mb-1">Pickup From</label>
                            <p id="modal-pickup-from" class="mb-0 fw-semibold text-dark">Loading...</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold d-block mb-1">Deliver To</label>
                            <p id="modal-deliver-to" class="mb-0 fw-semibold text-dark">Loading...</p>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6 border-end">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Order Value</label>
                                <p id="modal-order-value" class="mb-0 fw-bold text-primary">Loading...</p>
                            </div>
                            <div class="col-6 ps-3">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Payment Mode</label>
                                <p id="modal-payment-mode" class="mb-0 fw-bold text-dark">Loading...</p>
                            </div>
                        </div>
                        
                        <div class="bg-white p-3 rounded-3 shadow-sm border">
                            <label class="text-muted small text-uppercase fw-bold d-block mb-1">Applicable Weight</label>
                            <div class="d-flex align-items-center">
                                <i class="bx bx-weight fs-3 text-primary me-2"></i>
                                <span id="modal-applicable-weight" class="fs-4 fw-bold text-dark">0.0 Kg</span>
                            </div>
                        </div>
                        
                        <input type="hidden" id="modal-order-id">
                    </div>
                    
                    <!-- Right Side: Courier List -->
                    <div class="col-lg-8 p-0">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-white sticky-top">
                            <h6 class="mb-0 fw-bold"><span id="courier-count">0</span> Couriers Found</h6>
                            <span class="badge bg-label-info">Real-time Rates</span>
                        </div>
                        
                        <div id="courier-list-container" class="p-0" style="max-height: 500px; overflow-y: auto;">
                            <!-- Courier rows will be appended here -->
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2 text-muted">Fetching live rates...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script src="{{asset('assets/js/datatables-bootstrap5.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
  var print_label_route = "{{ route('admin.labelPrintAll',['orderId']) }}";
  var print_invoice_route = "{{ route('admin.invoicePrintAll',['orderId']) }}";
  var print_pickup_list_route = "{{ route('admin.printPickList',['orderId']) }}";
  var cancel_multiple_order_route = "{{ route('admin.cancelMultipleOrder',['orderId']) }}";
  $(function() {
    // Function to get URL parameters
    function getUrlParams() {
      const params = new URLSearchParams(window.location.search);
      return {
        start_date: params.get('start_date') || '',
        end_date: params.get('end_date') || '',
        order_ids: params.get('order_ids') || '',
        search_query: params.get('search_query') || '',
        awb_nos: params.get('awb_nos') || '',
        product_name: params.get('product_name') || '',
        payment_type: params.get('payment_type') || ''
      };
    }

    // Function to update URL with filter parameters
    function updateUrlWithFilters() {
      const params = new URLSearchParams(window.location.search);
      const filters = {
        start_date: $('#date-min').val(),
        end_date: $('#date-max').val(),
        order_ids: $('#filterOrderIds').val(),
        search_query: $('#filterSearchQuery').val(),
        awb_nos: $('#filterAWBNOs').val(),
        product_name: $('#filterProductName').val(),
        payment_type: $('#filterPaymentType').val()
      };

      // Update URL parameters
      Object.entries(filters).forEach(([key, value]) => {
        if (value) {
          params.set(key, value);
        } else {
          params.delete(key);
        }
      });

      // Update URL without reloading page
      const newUrl = `${window.location.pathname}?${params.toString()}`;
      window.history.pushState({}, '', newUrl);
    }

    // Function to check if any filters are active
    function hasActiveFilters() {
      const params = getUrlParams();
      return Object.values(params).some(value => value !== '');
    }

    // Function to populate filter fields from URL parameters
    function populateFiltersFromUrl() {
      const params = getUrlParams();

      if (params.start_date && params.end_date) {
        $('#date-min').val(params.start_date);
        $('#date-max').val(params.end_date);
        $('#reportrange').val(`${params.start_date} - ${params.end_date}`);
      }

      $('#filterOrderIds').val(params.order_ids);
      $('#filterSearchQuery').val(params.search_query);
      $('#filterAWBNOs').val(params.awb_nos);
      $('#filterProductName').val(params.product_name);
      $('#filterPaymentType').val(params.payment_type);
    }

    // Initialize date range picker
    var start = moment().subtract(29, 'days');
    var end = moment();

    function cb(start, end) {
      $('#reportrange').val(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
      $('#date-min').val(start.format('YYYY-MM-DD'));
      $('#date-max').val(end.format('YYYY-MM-DD'));
    }

    $('#reportrange').daterangepicker({
      startDate: start,
      endDate: end,
      showDropdowns: true,
      locale: {
        format: 'YYYY-MM-DD'
      },
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
        'Lifetime': [moment("2023-01-01", "YYYY-MM-DD"), moment()]
      }
    }, cb);

    // Set initial value if present in hidden fields
    if ($('#date-min').val() && $('#date-max').val()) {
      $('#reportrange').val($('#date-min').val() + ' - ' + $('#date-max').val());
    }
    var dt_basic;

    var dt_basic_table = $('.datatables-basic');

    if (dt_basic_table.length) {
      dt_basic = dt_basic_table.DataTable({
        ajax: {
          url: "{{ route('admin.vendorShipmentShow',['type' => $type]) }}",
          type: 'GET',
          data: function(d) {
            d.type = "{{ $type }}";
            d.awbno = "{{ isset($_GET['awbno']) ? $_GET['awbno'] : '' }}";
            d.search = d.search || {};
            // Get filter parameters from URL
            const params = getUrlParams();
            d.filter = params;
          }
        },
        serverSide: true,
        processing: true,
        deferRender: true,
        searchDelay: 500,
        columns: [
          {
              data: "",
              visible: true,
              searchable: false,
              sortable: false,
              render: function(data, type, row, meta) {
                  return '<input type="checkbox" class="checkbox styled order-check-box" name="delete" id="' + row.id + '" order-no="' + row.normal_order_id + '">';
              }
          },
          {
              data: 'order_id',
              name: 'order_id',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  var str_test = '';
                  if (type === 'display') {
                      return `<div>${data}${str_test}</div>`;
                  }
                  return `${data}${str_test}`;
              }
          },
          {
              data: 'awb_number',
              name: 'awb_number',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  if (!data || data <= 0) return '';
                  var url = "{{ route('admin.track_order', 'awbno=:id') }}".replace(':id', data);
                  var labelPrintUrl = "{{ route('labelPrintMobile', 'awbno=:id') }}".replace(':id', data);

                  var content = '<a href="' + url + '" target="_blank" style="font-weight:600;">' + data + '</a>' +
                              '<div><span class="badge bg-danger">' + (row.courier_company || '') + '</span></div>' +
                              '<a href="javascript:void(0);" class="mt-1 d-inline-block" onclick="navigator.clipboard.writeText(\'' + labelPrintUrl + '\')" title="Copy Label Link">' +
                              '<i class="fa fa-copy" style="cursor:pointer;"></i> Copy Label</a>';

                  if (type === 'display') {
                      return content;
                  }
                  return data;
              }
          },
          {
              data: 'vendor_order_no',
              name: 'vendor_order_no',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  if (!data || data <= 0) return '';
                  var url = "{{ route('admin.track_order', 'awbno=:id') }}".replace(':id', data);
                  var labelPrintUrl = "{{ route('labelPrintMobile', 'awbno=:id') }}".replace(':id', data);
                  var sellerName = row.seller_name ? row.seller_name : '';
                  var sellerNameView = sellerName ? `<div><span class="badge bg-info" style="font-size:11px; padding:3px 6px;" title="Seller Name">${sellerName}</span></div>` : '';
                  var content = '<a href="' + url + '" target="_blank" style="font-weight:600;">' + data + '</a>' +
                              '<div class="text-muted small">' + (row.vendor && row.vendor.name ? row.vendor.name : '') + '</div>' +
                              sellerNameView +
                              '<a href="javascript:void(0);" class="mt-1 d-inline-block" onclick="navigator.clipboard.writeText(\'' + labelPrintUrl + '\')" title="Copy Label Link">' +
                              '<i class="fa fa-copy" style="cursor:pointer;"></i> Copy Label</a>';

                  if (type === 'display') {
                      return content;
                  }
                  return data;
              }
          },
          {
              data: 'created_date',
              name: 'created_at',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                var dateDisplay = '';
                dateDisplay = formatDate(row.created_date);

                if (type === 'display') {
                    return `<div style="font-weight:500;">${dateDisplay}</div>`;
                }
                return dateDisplay;
              }
          },
          {
              data: 'courier_status_date',
              name: 'courier_status_date',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                var dateDisplay = '';
                  if (!row.courier_status_date || row.courier_status_date === '') {
                      dateDisplay = '-';
                  }else{
                      dateDisplay = formatDate(row.courier_status_date,"no") + ' <span class="badge bg-info">(d)</span>';
                  }

                  if (type === 'display') {
                      return `<div style="font-weight:500;">${dateDisplay}</div>`;
                  }
                  return dateDisplay;
              }
          },
          // {
          //     data: 'created_date',
          //     name: 'created_at',
          //     searchable: true,
          //     sortable: true,
          //     render: function(data, type, row, meta) {
          //         var dateDisplay = '';
          //         if (!row.courier_status_date || row.courier_status_date === '') {
          //             dateDisplay = formatDate(row.created_date);
          //         } else {
          //             dateDisplay = formatDate(row.courier_status_date) + ' <span class="badge bg-info">(d)</span>';
          //         }

          //         if (type === 'display') {
          //             return `<div style="font-weight:500;">${dateDisplay}</div>`;
          //         }
          //         return dateDisplay;
          //     }
          // },
          {
              data: 'grand_total',
              name: 'grand_total',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  if (type === 'display') {
                      return `<div style="font-weight:600;color:#059669;">₹${data}</div>`;
                  }
                  return data;
              }
          },
          {
              data: 'shipping_charges',
              name: 'shipping_charges',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  if (type === 'display') {
                      return '<div class="editable-field">' +
                            '<span class="shipping-charges-value" data-id="' + row.id + '" style="cursor:pointer;font-weight:500;">₹' + data + '</span>' +
                            '<input type="number" class="form-control shipping-charges-input d-none" value="' + data + '" style="max-width:120px;" min="0">' +
                            '</div>';
                  }
                  return data;
              }
          },
          {
              data: 'payment_method',
              name: 'payment_method',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  let html = '<div style="font-weight:500;">' + (data || '') + '</div>';
                  if (row.remittances_status == 'Completed') {
                      if (row.courier_status == 8) {
                          html += ' <span class="badge bg-success">Paid</span>';
                      } else if ([9, 10, 11, 12, 13].includes(row.courier_status)) {
                          html += ' <span class="badge bg-warning">RTO</span>';
                      }
                  }
                  if (row.transport_mode == 'SURFACE') {
                      html += ' <div class="text-muted small"><i class="fa fa-truck" style="color: #ec1842;"></i> Surface</div>';
                  } else if (row.transport_mode == 'EXPRESS') {
                      html += ' <div class="text-muted small"><i class="fa fa-plane" style="color: #ec1842;"></i> Express</div>';
                  }

                  if (type === 'display') {
                      return html;
                  }
                  return data;
              }
          },
          {
              data: 'billing_detail.first_name',
              name: 'billing_detail.first_name',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  var tooltip = 'Name: '+data+'\nMobile: '+row.billing_detail.phone+'\nAddress: '+row.billing_detail.address_1+'\n '+row.billing_detail.city+', '+row.billing_detail.state+', '+row.billing_detail.pin_code;
                  if (type === 'display') {
                      return `<div style="font-weight:500;" title="${tooltip}">${data || 'N/A'}</div>`;
                  }
                  return '<span title="' + tooltip + '" style="cursor: help; text-decoration: underline; color: #007bff;">' + data + '</span>';
              }
          },
          {
              data: 'billing_detail.phone',
              name: 'billing_detail.phone',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  if (!data) return '';
                  var phoneLink = `<a href="tel:${data}" style="color: #007bff; text-decoration: none; font-weight:500;">
                                  <i class="fa fa-phone"></i> ${data}
                              </a>`;

                  if (type === 'display') {
                      return phoneLink;
                  }
                  return data;
              }
          },
          {
              data: 'weight',
              name: 'weight',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  if (type === 'display') {
                      return '<div class="editable-field">' +
                            '<span class="weight-value" data-id="' + row.id + '" style="cursor:pointer;font-weight:500;">' + data + '</span>' +
                            '<input type="number" class="form-control weight-input d-none" value="' + (typeof data === "string" ? data.replace(/[^\d.]/g, '') : data) + '" style="max-width:120px;" min="0" step="0.1">' +
                            '</div>';
                  }
                  return data;
              }
          },
          {
              data: 'products',
              name: 'products',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  if (type === 'display') {
                      return `<div style="max-width:200px;word-wrap:break-word;">${data || 'N/A'}</div>`;
                  }
                  return data;
              }
          },
          {
              data: 'Status',
              name: 'courier_status',
              searchable: true,
              sortable: true,
              render: function(data, type, row, meta) {
                  var statuses = {
                      0: '<button type="button" class="btn btn-outline-primary btn-sm w-100">Shipment Create</button>',
                      1: '<button type="button" class="btn btn-outline-info btn-sm w-100">Waiting for Pickup</button>',
                      2: '<button type="button" class="btn btn-outline-danger btn-sm w-100">Cancelled</button>',
                      3: '<button type="button" class="btn btn-outline-success btn-sm w-100">Ready for Shipment</button>',
                      4: '<button type="button" class="btn btn-outline-secondary btn-sm w-100">Pick Done</button>',
                      5: '<button type="button" class="btn btn-outline-warning btn-sm w-100">In Transit</button>',
                      6: '<button type="button" class="btn btn-outline-dark btn-sm w-100">Reached at Destination</button>',
                      7: '<button type="button" class="btn btn-outline-primary btn-sm w-100">Out for Delivery</button>',
                      8: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                          ? '<button type="button" class="btn btn-outline-danger btn-sm w-100">Delivered</button>'
                          : '<button type="button" class="btn btn-outline-success btn-sm w-100">Delivered</button>',
                      9: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                          ? '<button type="button" class="btn btn-outline-danger btn-sm w-100">RTO</button>'
                          : '<button type="button" class="btn btn-outline-warning btn-sm w-100">RTO</button>',
                      10: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                          ? '<button type="button" class="btn btn-outline-danger btn-sm w-100">RTO In Transit</button>'
                          : '<button type="button" class="btn btn-outline-warning btn-sm w-100">RTO In Transit</button>',
                      11: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                          ? '<button type="button" class="btn btn-outline-danger btn-sm w-100">RTO In Transit</button>'
                          : '<button type="button" class="btn btn-outline-warning btn-sm w-100">RTO In Transit</button>',
                      12: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                          ? '<button type="button" class="btn btn-outline-danger btn-sm w-100">RTO In Transit</button>'
                          : '<button type="button" class="btn btn-outline-warning btn-sm w-100">RTO In Transit</button>',
                      13: (row.next_remittance == 2 || row.remittances_status == 'Completed')
                          ? '<button type="button" class="btn btn-outline-danger btn-sm w-100">RTO Delivered</button>'
                          : '<button type="button" class="btn btn-outline-warning btn-sm w-100">RTO Delivered</button>',
                      15: (row.lost_courier)
                          ? '<button type="button" class="btn btn-outline-success btn-sm w-100">Lost</button>'
                          : '<button type="button" class="btn btn-outline-danger btn-sm w-100">Lost</button>'
                  };
                  var statusButton = statuses[row.courier_status] || '<button type="button" class="btn btn-outline-secondary btn-sm w-100">Unknown</button>';
                  var str_test = '';
                  // if (row.lost_courier && row.courier_status == 15) {
                  //     str_test = `<a href="javascript:void(0);" onclick="showRemittancesModelShow(this)" class="edit-order mt-2 d-inline-block" data-order-id="${row.id}" title="View Details">
                  //       <i class="fa fa-info-circle" style="cursor:pointer;color:#ec1842;"></i> View Details
                  //   </a>`;
                  // }

                  if (type === 'display') {
                      return `<div>${statusButton}${str_test}</div>`;
                  }
                  return statusButton + str_test;
              }
          }
        ],
        displayLength: 50,
        lengthMenu: [25, 50, 75, 100, 250],
        language: {
            search: "",
            searchPlaceholder: "Search...",
            lengthMenu: "_MENU_",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "Showing 0 to 0 of 0 entries",
            infoFiltered: "(filtered from _MAX_ total entries)"
        },
        createdRow: function(row, data, dataIndex) {
            // Add data-label attributes for mobile view
            var headers = ['Select', 'Order', 'AWB', 'GlobalShip Tracking', 'Date', 'Delivery Date', 'Payment', 'Shipping Charges', 'Method', 'Customer', 'Phone', 'Weight', 'Product', 'Status'];
            $(row).find('td').each(function(i) {
                if (headers[i]) {
                    $(this).attr('data-label', headers[i]);
                }
                // Ensure all columns are visible in mobile
                $(this).css('display', '');
            });
        }
      });

      // Show/hide loader based on DataTable processing state
      dt_basic.on('processing.dt', function(e, settings, processing) {
        if (processing) {
          $('.loader-main').show();
        } else {
          $('.loader-main').hide();
        }
      });
    }

    // Function to handle mobile view adjustments
    function adjustTableForMobile() {
        if (window.innerWidth <= 768) {
            $('.datatables-basic').addClass('mobile-view');
            $('.card-datatable.table-responsive').css('overflow-x', 'visible');

            // Add mobile-specific classes
            $('.datatables-basic tbody tr').addClass('mobile-card');
            $('.datatables-basic tbody td').addClass('mobile-field');

        } else {
            $('.datatables-basic').removeClass('mobile-view');
            $('.card-datatable.table-responsive').css('overflow-x', 'auto');

            // Remove mobile classes
            $('.datatables-basic tbody tr').removeClass('mobile-card');
            $('.datatables-basic tbody td').removeClass('mobile-field');
        }
    }

    // Initialize on load and resize
    $(document).ready(function() {
        adjustTableForMobile();
        $(window).resize(adjustTableForMobile);

        // Re-adjust when DataTable redraws
        if (dt_basic) {
            dt_basic.on('draw', function() {
                setTimeout(adjustTableForMobile, 100);
            });
        }
    });

      function formatDate(dateStr,timeSet="") {
          if (!dateStr) return '';
          const date = new Date(dateStr);
          const day = String(date.getDate()).padStart(2, '0');
          const month = String(date.getMonth() + 1).padStart(2, '0');
          const year = date.getFullYear();
          const hours = date.getHours();
          const minutes = String(date.getMinutes()).padStart(2, '0');
          const ampm = hours >= 12 ? 'PM' : 'AM';
          const formattedHours = hours % 12 || 12;
          const time = `${formattedHours}:${minutes} ${ampm}`;
          if(timeSet != ""){
              return `${day}-${month}-${year}`;
          }else{
              return `${day}-${month}-${year} ${time}`;
          }
      }
    // Handle Apply button click
    $(document).on('click', '.btn-success', function() {
      updateUrlWithFilters();
      dt_basic.ajax.reload();
    });

    // Handle Clear button click
    $(document).on('click', '.btn-secondary', function() {
      // Clear filter input fields
      $('#reportrange').val('');
      $('#date-min').val('');
      $('#date-max').val('');
      $('#filterOrderIds').val('');
      $('#filterSearchQuery').val('');
      $('#filterAWBNOs').val('');
      $('#filterProductName').val('');
      $('#filterPaymentType').val('');

      // Clear URL parameters
      window.history.pushState({}, '', window.location.pathname);

      // Hide filter section
      $('#filterSection').hide();
      $('#toggleFiltersButton').find('span').text('{{ __("Filters") }}');
      $('#toggleFiltersButton').find('i').removeClass('bx-x').addClass('bx-filter');

      dt_basic.ajax.reload();
    });

    // Initialize filter visibility based on URL parameters
    function initializeFilterVisibility() {
      const hasFilters = hasActiveFilters();
      const filterSection = $('#filterSection');
      const toggleButton = $('#toggleFiltersButton');

      if (hasFilters) {
        filterSection.show();
        toggleButton.find('span').text('{{ __("Close") }}');
        toggleButton.find('i').removeClass('bx-filter').addClass('bx-x');
        populateFiltersFromUrl();
      } else {
        filterSection.hide();
        toggleButton.find('span').text('{{ __("Filters") }}');
        toggleButton.find('i').removeClass('bx-x').addClass('bx-filter');
      }
    }

    // Call on page load
    initializeFilterVisibility();

    // Toggle filter section
    $('#toggleFiltersButton').on('click', function() {
      const filterSection = $('#filterSection');
      const isVisible = filterSection.is(':visible');

      filterSection.toggle();

      if (isVisible) {
        $(this).find('span').text('{{ __("Filters") }}');
        $(this).find('i').removeClass('bx-x').addClass('bx-filter');
      } else {
        $(this).find('span').text('{{ __("Close") }}');
        $(this).find('i').removeClass('bx-filter').addClass('bx-x');
      }
    });

    // ajax call for courier api call

    // show pop up
    function myAjax($OrderId) {

      $('.btn-disable').prop('disabled', true);
      $.ajax({
        type: "GET",
        url: "{{ route('admin.token_generate') }}",
        data: {
          id: $OrderId,
          type: 'web'
        },
        dataType: "json",
        beforeSend: function() {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
        },
        success: function(result) {
          $('.btn-disable').prop('disabled', false);
          if (result.status) {
            $('.shipmentmodel').modal('toggle');
            $('.array-append').empty();
            $('.array-append').append(result.data.html);
            $('#shippingrate').val(result.shipping_charges);
          } else {
            toastr.error(result.message || 'Operation failed');
          }

          $('.loader-main').hide();
        },
        error: function(result) {
          $('.btn-disable').prop('disabled', false);
          toastr.error(result.responseJSON?.message || 'Error occurred');
          $('.loader-main').hide();
        }
      });
    }

    // order create
    $("#idForm").submit(function(e) {

      e.preventDefault(); // avoid to execute the actual submit of the form.
      $('.btn-disable').prop('disabled', true);
      var form = $(this);

      $.ajax({
        type: "POST",
        url: "{{ route('admin.shipment_create') }}",
        data: form.serialize(),
        beforeSend: function() {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          if (result.status) {
            toastr.success(result.message || 'Shipment created successfully');
            setTimeout(function() { location.reload(); }, 1000);
          } else {
            toastr.error(result.message || 'Failed to create shipment');
          }
        },
        error: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          toastr.error(result.responseJSON?.message || result.message || 'Error creating shipment');
        }
      });

    });

    //order cancel
    function cancelOrder($OrderId) {
      $.ajax({
        type: "GET",
        url: "{{ route('admin.cancel_order') }}",
        data: {
          id: $OrderId,
        },
        dataType: "json",
        beforeSend: function() {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          if (result.status) {
            toastr.success(result.message || 'Order cancelled successfully');
            setTimeout(function() { location.reload(); }, 1000);
          } else {
            toastr.error(result.message || 'Failed to cancel order');
          }
        },
        error: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          toastr.error(result.responseJSON?.message || 'Error cancelling order');
        }
      });
    }

    // pickupShipment
    function pickupShipment($OrderId) {
      $.ajax({
        type: "GET",
        url: "{{ route('admin.pickup_shipment') }}",
        data: {
          id: $OrderId,
        },
        dataType: "json",
        beforeSend: function() {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          if (result.status) {
            toastr.success(result.message || 'Pickup scheduled successfully');
            setTimeout(function() { location.reload(); }, 1000);
          } else {
            toastr.error(result.message || 'Failed to schedule pickup');
          }
        },
        error: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          toastr.error(result.responseJSON?.message || 'Error scheduling pickup');
        }
      });
    }

    $(document).on('click', '.schedule-pickup', function() {
      var newArray = [];
      $(".order-check-box:checked").each(function() {
        newArray.push($(this).attr('id'));
      });

      $.ajax({
        type: "GET",
        url: "{{ route('admin.pickup_shipment_selected',['orderId']) }}=" + newArray,
        dataType: "json",
        beforeSend: function() {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);

          if (result.message) {
            result.status ? toastr.success("Delivery: " + result.message) : toastr.info("Delivery: " + result.message);
          }
          if (result.message1) {
            result.status1 ? toastr.success("Xpressbee: " + result.message1) : toastr.info("Xpressbee: " + result.message1);
          }

          if (result.status || result.status1) {
            setTimeout(function() { location.reload(); }, 1000);
          }
        },
        error: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          toastr.error(result.responseJSON?.message || 'Error scheduling pickups');
        }
      });
    });

    $(document).on('click', '.cancel-order', function() {
      var newArray = [];
      $(".order-check-box:checked").each(function() {
        newArray.push($(this).attr('id'));
      });

      $.ajax({
        type: "GET",
        url: "{{ route('admin.cancelMultipleOrder',['orderId']) }}=" + newArray,
        dataType: "json",
        beforeSend: function() {
          $('.btn-disable').prop('disabled', true);
          $('.loader-main').show();
        },
        success: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          if (result.message) {
            result.status ? toastr.success("Delivery: " + result.message) : toastr.info("Delivery: " + result.message);
          }
          if (result.message1) {
            result.status1 ? toastr.success("Xpressbee: " + result.message1) : toastr.info("Xpressbee: " + result.message1);
          }

          if (result.status || result.status1) {
            setTimeout(function() { location.reload(); }, 1000);
          }
        },
        error: function(result) {
          $('.loader-main').hide();
          $('.btn-disable').prop('disabled', false);
          toastr.error(result.responseJSON?.message || 'Error cancelling orders');
        }
      });
    });

    // delete courier
    $(document).on('click', '.delete-shipment', function() {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          var newArray = [];
          $(".order-check-box:checked").each(function() {
            newArray.push($(this).attr('id'));
          });

          $('.deleteOrder').prop('disabled', true);
          $.ajax({
            type: "GET",
            url: "{{ route('admin.deleteMultipleOrder') }}",
            data: {
              id: newArray,
            },
            dataType: "json",
            beforeSend: function() {
              $('.deleteOrder').prop('disabled', true);
              $('.loader-main').show();
            },
            success: function(result) {
              $('.deleteOrder').prop('disabled', false);
              if (result == 1) {
                toastr.success("Data Deleted Successfully.");
                setTimeout(function() { location.reload(); }, 1000);
              } else {
                toastr.error("Data Not Deleted, Please Try Again.");
              }

              $('.loader-main').hide();
            },
            error: function(result) {
              $('.deleteOrder').prop('disabled', false);
              toastr.error(result.responseJSON?.message || 'Error deleting shipments');
              $('.loader-main').hide();
            }
          });
        }
      });
    });

    // Single Shipment Modal
    function openShipModal(orderId) {
        $('#modal-order-id').val(orderId);
        $('#shipmentPartnerModal').modal('show');
        
        // Reset modal state
        $('#courier-list-container').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Fetching live rates...</p>
            </div>
        `);
        $('#courier-count').text('0');

        $.ajax({
            url: "{{ route('admin.orders.getOrderShipmentRates') }}",
            type: "GET",
            data: { id: orderId },
            success: function(response) {
                if (response.status) {
                    // Update Order Details
                    $('#modal-pickup-from').text(response.order_details.pickup);
                    $('#modal-deliver-to').text(response.order_details.deliver);
                    $('#modal-order-value').text(response.order_details.value);
                    $('#modal-payment-mode').text(response.order_details.payment_mode);
                    $('#modal-applicable-weight').text(response.order_details.weight);
                    $('#courier-count').text(response.rates.length);

                    // Update Courier List
                    let courierHtml = '';
                    response.rates.forEach(function(courier) {
                        let logoClass = courier.key.includes('ekart') ? 'ekart' : 
                                      (courier.key.includes('delhivery') ? 'delhivery' : 
                                      (courier.key.includes('xpressbee') ? 'xpressbee' : 'dtdc'));
                        
                        let logoPath = "{{ asset('img/') }}/" + (
                            logoClass === 'delhivery' ? 'delhivery-logo-png_seeklogo-356432.png' : 
                            (logoClass === 'ekart' ? 'ekart-logo-png_seeklogo-664179.png' : 
                            (logoClass === 'xpressbee' ? 'Logo.png' : 'file-5fd13c93-273e-47f7-9e9d-2c24c1c6f3d8.jpg'))
                        );

                        courierHtml += `
                            <div class="courier-row p-3 border-bottom hover-bg-light transition-all d-flex align-items-center">
                                <div class="courier-logo-container me-3 bg-white rounded p-1 shadow-sm d-flex align-items-center justify-content-center" style="width: 80px; height: 50px;">
                                    <img src="${logoPath}" alt="${courier.name}" class="img-fluid" style="max-height: 40px;">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold text-dark">${courier.name}</h6>
                                    <span class="small text-muted">Chargeable Weight: <strong>${courier.weight}</strong></span>
                                </div>
                                <div class="text-end me-4">
                                    <div class="fs-5 fw-bold text-primary">₹${courier.rate}</div>
                                    ${courier.cod_charges > 0 ? `<span class="badge bg-label-warning py-0" style="font-size: 0.65rem;">COD Charges: ₹${courier.cod_charges}</span>` : ''}
                                </div>
                                <button class="btn btn-primary btn-sm px-3 rounded-pill fw-bold" onclick="confirmShipment(${orderId}, '${courier.key}')">
                                    Ship Now
                                </button>
                            </div>
                        `;
                    });
                    $('#courier-list-container').html(courierHtml);
                } else {
                    toastr.error(response.message);
                    $('#shipmentPartnerModal').modal('hide');
                }
            },
            error: function() {
                toastr.error('Failed to fetch rates');
                $('#shipmentPartnerModal').modal('hide');
            }
        });
    }

    function confirmShipment(orderId, courierCompany) {
        Swal.fire({
            title: 'Confirm Shipment',
            text: 'Are you sure you want to ship this order with ' + courierCompany + '?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, ship it!'
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: "{{ route('admin.orders.processSingleShipment') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    order_id: orderId,
                    courier_company: courierCompany
                },
                beforeSend: function() {
                    $('.loader-main').show();
                    $('#shipmentPartnerModal').modal('hide');
                },
                success: function(response) {
                    $('.loader-main').hide();
                    if (response.status) {
                        toastr.success(response.message);
                        if (typeof dt_basic !== 'undefined') {
                            dt_basic.ajax.reload(null, false);
                        } else {
                            location.reload();
                        }
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    $('.loader-main').hide();
                    toastr.error('Shipment creation failed');
                }
            });
        });
    }
  });
</script>
@endsection
