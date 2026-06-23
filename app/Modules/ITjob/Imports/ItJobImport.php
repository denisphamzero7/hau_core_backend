<?php

namespace App\Modules\ITjob\Imports;

use App\Modules\ITjob\Models\ItJob;
use App\Modules\ITjob\Enums\ItJobStatusEnums;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ItJobImport implements ToModel, WithHeadingRow
{
    public function __construct(
        private readonly int $organizationId
    ) {}

    /**
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ItJob([
            'name' => $row['name'],
            'description' => $row['description'] ?? null,
            'status' => $row['status'] ?? ItJobStatusEnums::Published->value,
            'sort_order' => $row['sort_order'] ?? null,
            'organization_id' => $this->organizationId,
        ]);
    }
}
