<?php

namespace App\Exports;

use App\Models\Donation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DonationExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Donation::where('status', 'accepted')->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return ['Name', 'Phone', 'Batch', 'Amount', 'Method', 'Given To', 'Date', 'Remark'];
    }

    public function map($donation): array
    {
        return [
            $donation->name,
            $donation->phone,
            $donation->batch,
            $donation->amount,
            $donation->payment_method,
            $donation->given_to,
            $donation->created_at->format('d-m-Y'),
            $donation->remark,
        ];
    }
}
