<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    private $startDate;
    private $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Transaction::completed()
            ->whereBetween('transaction_date', [$this->startDate, $this->endDate])
            ->get()
            ->map(function ($transaction) {
                return [
                    $transaction->transaction_number,
                    $transaction->transaction_date->format('d/m/Y H:i'),
                    $transaction->cashier->name,
                    $transaction->member->name ?? 'Non-Member',
                    'Rp ' . number_format($transaction->subtotal, 0, ',', '.'),
                    'Rp ' . number_format($transaction->discount_amount, 0, ',', '.'),
                    'Rp ' . number_format($transaction->total, 0, ',', '.'),
                    $transaction->payment_method,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No. Transaksi',
            'Tanggal',
            'Kasir',
            'Member',
            'Subtotal',
            'Diskon',
            'Total',
            'Metode Pembayaran',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1F2937']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 18,
            'B' => 15,
            'C' => 15,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 15,
        ];
    }
}