<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RemittanceExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'REMITTANCE NUMBER',
            'GlobalShip Tracking number',
            'Aws Number',
            'Shipment Date',
            'Date',
            'Payment',
            'Shipping Charge',
            'Method',
            'Customer',
            'Transaction Id',
            'Shipment Status',
        ];
    }

    public function map($row): array
    {
        $statuses = [
            0 => 'Pending',
            1 => 'Shipment Created',
            2 => 'Cancelled',
            3 => 'Ready for Shipment',
            4 => 'Pick Done',
            5 => 'In Transit',
            6 => 'Reached at Destination',
            7 => 'Out for Delivery',
            8 => 'Delivered',
            9 => 'RTO',
            10 => 'RTO In Transit',
            11 => 'RTO In Transit',
            12 => 'RTO In Transit',
            13 => 'RTO Delivered',
        ];

        return [
            $row->courier->order_id ?? '',
            $row->courier->vendor_order_no ?? '',
            $row->courier->awb_number ?? '',
            isset($row->courier->created_at) ? date('d M Y', strtotime($row->courier->created_at)) : '',
            isset($row->date) ? date('d M Y', strtotime($row->date)) : '',
            $row->courier->grand_total ?? 0,
            $row->shipping_charge ?? 0,
            $row->courier->payment_method ?? '',
            $row->courier->billingDetail->first_name ?? '',
            $row->courier->bank_transaction_id ?? '',
            isset($row->courier->courier_status) ? ($statuses[$row->courier->courier_status] ?? $row->courier->courier_status) : '',
        ];
    }
} 