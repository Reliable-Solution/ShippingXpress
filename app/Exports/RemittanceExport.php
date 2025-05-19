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
            'RTO Payment',
            'Method',
            'Customer',
            'Transaction Id',
        ];
    }

    public function map($row): array
    {
        return [
            $row->courier->order_id ?? '',
            $row->courier->vendor_order_no ?? '',
            $row->courier->awb_number ?? '',
            isset($row->courier->created_at) ? date('d M Y', strtotime($row->courier->created_at)) : '',
            isset($row->date) ? date('d M Y', strtotime($row->date)) : '',
            $row->courier->grand_total ?? 0,
            $row->rto_amount ?? 0,
            $row->courier->payment_method ?? '',
            $row->courier->billingDetail->first_name ?? '',
            $row->courier->bank_transaction_id ?? ''
        ];
    }
} 