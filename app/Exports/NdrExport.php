<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class NdrExport implements FromQuery, WithHeadings, WithMapping
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Sr No',
            'Order ID',
            'AWB Number',
            'Courier Company',
            'NDR Status',
            'NDR Date',
            'Products Details',
            'Amount',
            'Customer Name',
            'Customer Phone',
            'Customer Address',
            'NDR Reason',
        ];
    }

    public function map($row): array
    {
        static $srNo = 0;
        $srNo++;

        $firstName = $row->shippingDetail->first_name ?? '';
        $lastName = $row->shippingDetail->last_name ?? '';
        $fullName = trim($firstName . ' ' . $lastName) ?: 'N/A';

        // Map NDR Status text
        $ndrStatusText = 'Unknown';
        if ($row->ndr_status == 1 && $row->courier_status == 14) {
            $ndrStatusText = 'Action Required';
        } elseif ($row->ndr_status == 2 && $row->courier_status == 14) {
            $ndrStatusText = 'Action Requested';
        } elseif ($row->courier_status == 8) {
            $ndrStatusText = 'Delivered';
        } elseif (in_array($row->courier_status, [9, 10, 11, 12, 13])) {
            $ndrStatusText = 'RTO';
        }

        // Format products
        $productNames = [];
        foreach ($row->products as $product) {
            $productNames[] = ($product->name ?? 'Product') . ' (Qty: ' . ($product->qty ?? 1) . ')';
        }
        $productsText = implode(', ', $productNames);

        return [
            $srNo,
            $row->order_id,
            $row->awb_number ?? 'N/A',
            ucfirst($row->courier_company ?? 'N/A'),
            $ndrStatusText,
            $row->ndr_date ? date('d-m-Y', strtotime($row->ndr_date)) : 'N/A',
            $productsText ?: 'N/A',
            number_format(($row->calculated_grand_total ?? 0), 2, '.', ''),
            $fullName,
            $row->shippingDetail->phone ?? 'N/A',
            $row->shippingDetail->address_1 ?? 'N/A',
            $row->ndr_reason ?? 'N/A',
        ];
    }
}
