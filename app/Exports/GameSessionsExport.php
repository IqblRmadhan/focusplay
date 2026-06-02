<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GameSessionsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private Collection $sessions)
    {
    }

    public function collection(): Collection
    {
        return $this->sessions;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Permainan',
            'Akurasi (%)',
            'Skor',
            'Durasi (detik)',
            'Fase',
            'Response Time (detik)',
            'Catatan AI',
        ];
    }

    public function map($session): array
    {
        return [
            $session->created_at->timezone('Asia/Makassar')->format('Y-m-d H:i:s') . ' WITA',
            $session->game->nama_game ?? '-',
            number_format((float) $session->akurasi, 1, '.', ''),
            $session->skor,
            $session->durasi,
            $session->fase,
            $session->response_time ? number_format((float) $session->response_time, 1, '.', '') : '-',
            $session->ai_message ?: 'Belum ada catatan AI untuk sesi ini.',
        ];
    }
}
