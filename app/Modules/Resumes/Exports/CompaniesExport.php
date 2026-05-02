<?php

namespace App\Modules\Resumes\Exports;

use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping; // Thêm trait này

class CompaniesExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        protected string $modelClass,
        protected array $filters = []
    ) {}

    /**
     * Lấy dữ liệu từ Database
     */
    public function collection()
    {
        /** @var Model $model */
        $model = app($this->modelClass);

        return $model->newQuery()
            ->with(['user']) // Đổi thành 'user' vì model Company liên kết với bảng users
            ->filter($this->filters)
            ->get();
    }

    /**
     * Map từng dòng dữ liệu ra các cột Excel (thay cho function map() của Collection)
     * @param mixed $company
     */
    public function map($company): array
    {
        return [
            $company->id,
            $company->name,
            $company->location,      // Bổ sung thêm địa chỉ
            $company->description,
            $company->user?->name ?? 'N/A', // Lấy tên người tạo (user)
            $company->created_at?->format('H:i:s d/m/Y'),
            $company->updated_at?->format('H:i:s d/m/Y'),
        ];
    }

    /**
     * Tiêu đề các cột trong file Excel
     */
    public function headings(): array
    {
        // Tôi đã chuyển sang tiếng Việt cho thân thiện với người dùng cuối, 
        // bạn có thể đổi lại tiếng Anh nếu muốn.
        return [
            'ID', 
            'Tên công ty', 
            'Địa chỉ', 
            'Mô tả', 
            'Người tạo', 
            'Ngày tạo', 
            'Ngày cập nhật'
        ];
    }
}