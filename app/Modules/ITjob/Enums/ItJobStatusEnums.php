<?php
namespace App\Modules\ITjob\Enums;

enum ItJobStatusEnums: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived'; 

    // Danh sách giá trị hợp lệ

    public static function values():array
    {
        return array_column(self::cases(), 'value');
    }

    // luật validation: in:draft,published,archived
    public static function rule():string
    {
        return 'in:'.implode(',', self::values());
    }

    public static function labels():array
    {
        return [
            self::Draft->value => 'Nháp',
            self::Published->value => 'Đã xuất bản',
            self::Archived->value => 'Lưu trữ',
        ];
    }
}