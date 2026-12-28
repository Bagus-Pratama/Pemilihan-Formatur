<?php

namespace App\Exports;

use App\Models\Voter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VotersExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Voter::orderBy('id')
            ->get()
            ->map(function ($voter, $index) {
                return [
                    'no' => $index + 1,
                    'token' => $voter->token_encrypted
                        ? Crypt::decryptString($voter->token_encrypted)
                        : 'Tidak tersedia',
                    'status' => $voter->is_used
                        ? 'Sudah Digunakan'
                        : 'Belum Digunakan',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No.',
            'Token',
            'Status',
        ];
    }
}
