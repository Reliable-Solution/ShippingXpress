<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CodPayoutExport implements FromCollection, WithHeadings, WithMapping
{
    protected $couriers;

    public function __construct($couriers)
    {
        $this->couriers = $couriers;
    }

    public function collection()
    {
        return $this->couriers;
    }

    public function headings(): array
    {
        return [
            'Couriers ID',
            'Shipment Date',
            'Order No',
            'Shopify Order No',
            'Carrier Name',
            'AWB',
            'Collectable Amount',
            'Order Amount',
            'Delivery Date',
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->created_at ? $row->created_at->format('Y-m-d') : 'N/A',
            $row->order_id ?? 'N/A',
            $row->shopify_id ?? 'N/A',
            $row->courier_company ?? 'N/A',
            $row->awb_number ?? 'N/A',
            $row->grand_total,
            $row->grand_total,
            $row->courier_status_date ?? 'N/A',
        ];
    }
}
