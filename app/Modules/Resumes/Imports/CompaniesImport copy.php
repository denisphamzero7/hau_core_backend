<?php

namespace App\Modules\Resumes\Imports;

use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Auth;

class CompaniesImport implements ToModel, WithHeadingRow
{
    public function __construct(
        protected string $modelClass
    ) {}

    public function model(array $row)
    {
        /** @var Model $model */
        $model = app($this->modelClass);

        // Tránh lỗi tạo bản ghi rỗng nếu dòng trong Excel bị trống tên
        if (empty($row['name'])) {
            return null;
        }

        return $model->newInstance([
            'name'        => $row['name'] ?? null,
            'description' => $row['description'] ?? null,
            'location'    => $row['location'] ?? null,
            
            // Tự động gán người đang upload file Excel làm chủ sở hữu công ty
            'user_id'     => Auth::id(), 
        ]);
    }
}