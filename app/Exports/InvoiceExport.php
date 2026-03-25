<?php

namespace App\Exports;

use App\Models\Courier;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class InvoiceExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $invoice;
    protected $dataRowCount = 0;

    public function __construct($invoice)
    {
        $this->invoice = $invoice;
    }

    public function title(): string
    {
        return 'Invoice ' . str_replace(['/', '\\'], '-', $this->invoice->invoice_number);
    }

    public function headings(): array
    {
        return [
            'Order ID',
            'AWB Number',
            'Vendor Name',
            'State',
            'Shipping Charges (Rs.)',
            'CGST (9%)',
            'SGST (9%)',
            'IGST (18%)',
            'Total Amount (Rs.)',
        ];
    }

    public function collection(): Collection
    {
        $invoice   = $this->invoice;
        $vendor    = User::find($invoice->user_id);
        $isGujarat = strtolower(trim($vendor->state ?? '')) === 'gujarat';

        // Parse "February 2026" → start and end of that month
        $parsedDate = Carbon::createFromFormat('F Y', $invoice->invoice_period);
        $startDate  = $parsedDate->copy()->startOfMonth();
        $endDate    = $parsedDate->copy()->endOfMonth();

        // Fetch all courier orders for this vendor in that month
        $orders = Courier::where('vendor_id', $invoice->user_id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('order_id', 'awb_number', 'shipping_charges')
            ->get();

        $rows = collect();

        $totalShipping = 0;
        $totalCgst     = 0;
        $totalSgst     = 0;
        $totalIgst     = 0;
        $totalAmount   = 0;

        foreach ($orders as $order) {
            $shipping = round($order->shipping_charges ?? 0, 2);

            if ($isGujarat) {
                $cgst = round($shipping * 9 / 100, 2);
                $sgst = round($shipping * 9 / 100, 2);
                $igst = 0.00;
            } else {
                $cgst = 0.00;
                $sgst = 0.00;
                $igst = round($shipping * 18 / 100, 2);
            }

            $total = round($shipping + $cgst + $sgst + $igst, 2);

            $totalShipping += $shipping;
            $totalCgst     += $cgst;
            $totalSgst     += $sgst;
            $totalIgst     += $igst;
            $totalAmount   += $total;

            $rows->push([
                'order_id'         => $order->order_id  ?? 'N/A',
                'awb_number'       => $order->awb_number ?? 'N/A',
                'vendor_name'      => $vendor->name      ?? 'N/A',
                'state'            => $vendor->state     ?? 'N/A',
                'shipping_charges' => $shipping,
                'cgst'             => $cgst,
                'sgst'             => $sgst,
                'igst'             => $igst,
                'total_amount'     => $total,
            ]);
        }

        $this->dataRowCount = $rows->count();

        // Total row at the bottom
        $rows->push([
            'order_id'         => 'TOTAL',
            'awb_number'       => '',
            'vendor_name'      => '',
            'state'            => '',
            'shipping_charges' => round($totalShipping, 2),
            'cgst'             => round($totalCgst, 2),
            'sgst'             => round($totalSgst, 2),
            'igst'             => round($totalIgst, 2),
            'total_amount'     => round($totalAmount, 2),
        ]);

        return $rows;
    }

    public function styles(Worksheet $sheet): void
    {
        $lastDataRow = $this->dataRowCount + 2; // +1 for heading, +1 for total row
        $totalRow    = $lastDataRow;
        $lastCol     = 'I';

        // ── Header row styling ──
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2D6A4F'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'FFFFFF'],
                ],
            ],
        ]);

        // ── Data rows styling ──
        if ($this->dataRowCount > 0) {
            $sheet->getStyle("A2:{$lastCol}" . ($totalRow - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'CCCCCC'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            // Alternate row shading
            for ($row = 2; $row < $totalRow; $row++) {
                if ($row % 2 === 0) {
                    $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                        'fill' => [
                            'fillType'   => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F2F2F2'],
                        ],
                    ]);
                }
            }

            // Right-align numeric columns (E to I)
            $sheet->getStyle("E2:{$lastCol}" . ($totalRow - 1))->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                'numberFormat' => ['formatCode' => '#,##0.00'],
            ]);
        }

        // ── Total row styling ──
        $sheet->getStyle("A{$totalRow}:{$lastCol}{$totalRow}")->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1B4332'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'FFFFFF'],
                ],
            ],
            'numberFormat' => ['formatCode' => '#,##0.00'],
        ]);

        // "TOTAL" label left-aligned
        $sheet->getStyle("A{$totalRow}")->applyFromArray([
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
        ]);

        // ── Column widths ──
        $sheet->getColumnDimension('A')->setWidth(20); // Order ID
        $sheet->getColumnDimension('B')->setWidth(22); // AWB Number
        $sheet->getColumnDimension('C')->setWidth(25); // Vendor Name
        $sheet->getColumnDimension('D')->setWidth(18); // State
        $sheet->getColumnDimension('E')->setWidth(22); // Shipping Charges
        $sheet->getColumnDimension('F')->setWidth(15); // CGST
        $sheet->getColumnDimension('G')->setWidth(15); // SGST
        $sheet->getColumnDimension('H')->setWidth(15); // IGST
        $sheet->getColumnDimension('I')->setWidth(22); // Total Amount

        // ── Row height for header and total ──
        $sheet->getRowDimension(1)->setRowHeight(22);
        $sheet->getRowDimension($totalRow)->setRowHeight(22);
    }
}