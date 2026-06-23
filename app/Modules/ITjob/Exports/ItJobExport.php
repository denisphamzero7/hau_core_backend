<?php

namespace App\Modules\ITjob\Exports;

use App\Modules\ITjob\Models\ItJob;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ItJobExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected array $filters = []
    ) {}

    /**
     * Xuất theo bộ lọc của index, đầy đủ trường.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $itJobs = ItJob::with(['creator', 'editor'])
            ->filter($this->filters)
            ->get();

        return $itJobs->map(fn ($itJob) => [
            'id' => $itJob->id,
            'name' => $itJob->name,
            'description' => $itJob->description,
            'status' => $itJob->status,
            'sort_order' => $itJob->sort_order,
            'created_by' => $itJob->creator?->name ?? 'N/A',
            'updated_by' => $itJob->editor?->name ?? 'N/A',
            'created_at' => $itJob->created_at?->format('d/m/Y H:i:s'),
            'updated_at' => $itJob->updated_at?->format('d/m/Y H:i:s'),
        ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Description',
            'Status',
            'Sort Order',
            'Created By',
            'Updated By',
            'Created At',
            'Updated At',
        ];
    }
}
