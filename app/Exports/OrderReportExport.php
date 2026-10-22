<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrderReportExport implements FromQuery, WithHeadings, WithMapping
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
            'Seller Name',
            'Seller Email',
            'Seller Phone',
            'Order ID',
            'Courier Company',
            'AWB Number',
            'Customer Name',
            'Customer Phone',
            'Address',
            'City',
            'State',
            'Country',
            'Pincode',
            'Total Products',
            'Payment Method',
            'Amount',
            'Pickup Address',
            'Courier Status',
            'Created At'
        ];
    }

    public function map($row): array
    {
        static $srNo = 0;
        $srNo++;
        
        $firstName = $row->shippingDetail->first_name ?? '';
        $lastName = $row->shippingDetail->last_name ?? '';
        $fullName = trim($firstName . ' ' . $lastName) ?: 'N/A';
        
        $statusLabels = [
            1 => 'Shipment Created',
            2 => 'Cancelled',
            5 => 'In Transit',
            7 => 'Out for Delivery',
            8 => 'Delivered',
            9 => 'RTO',
            10 => 'RTO In Transit',
            13 => 'RTO Delivered',
            14 => 'NDR',
        ];

        return [
            $srNo,
            $row->vendor->name ?? 'N/A',
            $row->vendor->email ?? 'N/A',
            $row->vendor->mobile_no ?? 'N/A',
            $row->order_id,
            $row->courier_company,
            $row->awb_number ?? 'N/A',
            $fullName,
            $row->shippingDetail->phone ?? 'N/A',
            $row->shippingDetail->address_1 ?? 'N/A',
            $row->shippingDetail->city ?? 'N/A',
            $row->shippingDetail->state ?? 'N/A',
            'India',
            $row->shippingDetail->pin_code ?? 'N/A',
            ($row->products_count ?? 0),
            $row->payment_method,
            number_format(($row->calculated_grand_total ?? 0), 2, '.', ''),
            $row->warehouse->warehouse_name ?? 'N/A',
            $statusLabels[$row->courier_status] ?? 'Unknown',
            $row->created_at->format('d-m-Y H:i:s')
        ];
    }
}
