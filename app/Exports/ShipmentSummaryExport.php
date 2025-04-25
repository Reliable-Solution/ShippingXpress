<?php

namespace App\Exports;

use App\Models\Courier;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ShipmentSummaryExport implements FromCollection, WithHeadings
{
    protected $data;
    protected $fields;

    public function __construct($data, $fields)
    {
        $this->data = $data;
        $this->fields = $fields;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->data->map(function ($item) {
            $row = [];
            foreach ($this->fields as $field) {
                $fieldKey = str_replace(' ', '_', strtolower($field));
                $row[$field] = data_get($item, $this->convertField($field));
            }
            return $row;
        });
    }

    public function headings(): array
    {
        return $this->fields;
    }

    // Convert human-readable field to model property
    private function convertField($field)
    {
        switch ($field) {
            case '#Number': return 'order_id';
            case 'Order Date': return 'created_at';
            case 'Amount': return 'grand_total';
            case 'Payment Type': return 'payment_method';
            case 'First Name': return 'billingDetail.first_name';
            case 'Last Name': return 'billingDetail.last_name';
            case 'Phone': return 'billingDetail.phone';
            case 'City': return 'billingDetail.city';
            case 'State': return 'billingDetail.state';
            case 'Pincode': return 'billingDetail.pincode';
            case 'Address 1': return 'billingDetail.address_1';
            case 'Address 2': return 'billingDetail.address_2';
            case 'Weight': return 'weight';
            case 'Length': return 'length';
            case 'Breadth': return 'breadth';
            case 'Height': return 'height';
            case 'Shipping Charges': return 'shipping_charges';
            case 'Order COD Charges': return 'cod_charges';
            case 'Discount Applied': return 'discount';
            case 'Order Status': return 'order_status';
            case 'Courier Status': 
                return function ($item) {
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
                    return $statuses[data_get($item, 'courier_status')] ?? 'N/A';
                };
            case 'Total Order Qty': return 'total_qty';
            case 'Product Details': return 'product_summary';
            case 'AWB Number': return 'awb_number';
            case 'Courier Name': return 'courier_company';
            case 'Remittance ID': return 'bank_transaction_id';
            default: return strtolower(str_replace(' ', '_', $field));
        }
    }
}
