<?php

namespace App\Exports;

use App\Models\CreditNote;
use App\Models\Courier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class CreditNoteExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $creditNotes;

    public function __construct($creditNotes)
    {
        $this->creditNotes = $creditNotes;
    }

    public function title(): string
    {
        return 'Credit Notes Export';
    }

    public function headings(): array
    {
        return [
            'Credit Note ID',
            'Vendor Name',
            'Company',
            'State',
            'Order ID',
            'AWB Number',
            'Courier Company',
            'Courier Type',
            'Payment Method',
            'Product Amount (Rs.)',
            'Product Quantity',
            'Weight (kg)',
            'Length (cm)',
            'breadth (cm)',
            'Height (cm)',
            'Created Date',
        ];
    }

    public function collection(): Collection
    {
        $rows = collect();
        
        foreach ($this->creditNotes as $creditNote) {
            // Split AWB numbers by comma
            $awbNumbers = array_filter(array_map('trim', explode(',', $creditNote->awb_number)));
            
            // Create a row for each AWB number
            foreach ($awbNumbers as $awbNumber) {
                // Fetch courier data for this AWB
                $courier = Courier::with('products')
                    ->where('awb_number', $awbNumber)
                    ->first();
                
                if ($courier) {
                    // Get product details
                    $productAmount = $courier->products->sum(function($product) {
                        return $product->qty * $product->amount;
                    });
                    $productQuantity = $courier->products->sum('qty');
                    
                    $rows->push([
                        'credit_note_id' => '#CN-' . str_pad($creditNote->id, 6, '0', STR_PAD_LEFT),
                        'vendor_name' => $creditNote->user->name ?? 'N/A',
                        'company' => $creditNote->user->company ?? 'N/A',
                        'state' => $creditNote->user->state ?? 'N/A',
                        'order_id' => $courier->order_id ?? 'N/A',
                        'awb_number' => $awbNumber,
                        'courier_company' => $courier->courier_company ?? 'N/A',
                        'courier_type' => $courier->courier_type ?? 'N/A',
                        'payment_method' => $courier->payment_method ?? 'N/A',
                        'product_amount' => number_format($productAmount, 2),
                        'product_quantity' => $productQuantity,
                        'weight' => $courier->weight ?? 'N/A',
                        'length' => $courier->length ?? 'N/A',
                        'breadth' => $courier->width ?? 'N/A',
                        'height' => $courier->height ?? 'N/A',
                        'created_date' => $creditNote->created_at->format('d M Y, h:i A'),
                    ]);
                } else {
                    // If courier not found, show AWB with N/A values
                    $rows->push([
                        'credit_note_id' => '#CN-' . str_pad($creditNote->id, 6, '0', STR_PAD_LEFT),
                        'vendor_name' => $creditNote->user->name ?? 'N/A',
                        'company' => $creditNote->user->company ?? 'N/A',
                        'state' => $creditNote->user->state ?? 'N/A',
                        'order_id' => 'N/A',
                        'awb_number' => $awbNumber,
                        'courier_company' => 'N/A',
                        'courier_type' => 'N/A',
                        'payment_method' => 'N/A',
                        'product_amount' => '0.00',
                        'product_quantity' => '0',
                        'weight' => 'N/A',
                        'length' => 'N/A',
                        'breadth' => 'N/A',
                        'height' => 'N/A',
                        'created_date' => $creditNote->created_at->format('d M Y, h:i A'),
                    ]);
                }
            }
        }
        
        return $rows;
    }

    public function styles(Worksheet $sheet): void
    {
        // Calculate total rows dynamically
        $totalRows = 0;
        foreach ($this->creditNotes as $creditNote) {
            $awbNumbers = array_filter(array_map('trim', explode(',', $creditNote->awb_number)));
            $totalRows += count($awbNumbers);
        }
        
        $lastRow = $totalRows + 1; // +1 for header
        $lastCol = 'P';

        // Header row styling
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F4E79'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
            ],
        ]);

        // Data rows styling
        if ($lastRow > 1) {
            $sheet->getStyle("A2:{$lastCol}{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            // Alternate row shading
            for ($row = 2; $row <= $lastRow; $row++) {
                if ($row % 2 === 0) {
                    $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F8F9FA'],
                        ],
                    ]);
                }
            }

            // Special styling for Created Date column
            $sheet->getStyle("P2:P{$lastRow}")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '1F4E79'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E8F4FD'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_MEDIUM,
                        'color' => ['rgb' => '1F4E79'],
                    ],
                ],
            ]);
            

            // Right-align numeric columns
            $sheet->getStyle("J2:K{$lastRow}")->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ]);

            // Center-align dimension columns
            $sheet->getStyle("L2:O{$lastRow}")->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
        }
        

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(18); // Credit Note ID
        $sheet->getColumnDimension('B')->setWidth(25); // Vendor Name
        $sheet->getColumnDimension('C')->setWidth(25); // Company
        $sheet->getColumnDimension('D')->setWidth(15); // State
        $sheet->getColumnDimension('E')->setWidth(20); // Order ID
        $sheet->getColumnDimension('F')->setWidth(20); // AWB Number
        $sheet->getColumnDimension('G')->setWidth(18); // Courier Company
        $sheet->getColumnDimension('H')->setWidth(15); // Courier Type
        $sheet->getColumnDimension('I')->setWidth(18); // Payment Method
        $sheet->getColumnDimension('J')->setWidth(18); // Product Amount
        $sheet->getColumnDimension('K')->setWidth(15); // Product Quantity
        $sheet->getColumnDimension('L')->setWidth(12); // Weight
        $sheet->getColumnDimension('M')->setWidth(12); // Length
        $sheet->getColumnDimension('N')->setWidth(12); // Width
        $sheet->getColumnDimension('O')->setWidth(12); // Height
        $sheet->getColumnDimension('P')->setWidth(22); // Created Date

        // Row height for header
        $sheet->getRowDimension(1)->setRowHeight(22);
    }
}