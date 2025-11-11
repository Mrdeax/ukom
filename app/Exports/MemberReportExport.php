<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MemberReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Member::active()->get()->map(function ($member) {
            $tier = $member->applicableDiscountTier();
            return [
                $member->member_number,
                $member->name,
                $member->email,
                $member->phone ?? '-',
                'Rp ' . number_format($member->total_purchases, 0, ',', '.'),
                $tier ? $tier->name . ' (' . $tier->discount_percentage . '%)' : 'Tidak Ada',
                $member->createdBy->name,
                $member->created_at->format('d/m/Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No. Member',
            'Nama',
            'Email',
            'Telepon',
            'Total Pembelian',
            'Tier Diskon',
            'Didaftar Oleh',
            'Tanggal Daftar',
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
            'A' => 15,
            'B' => 20,
            'C' => 20,
            'D' => 15,
            'E' => 18,
            'F' => 20,
            'G' => 15,
            'H' => 15,
        ];
    }
}