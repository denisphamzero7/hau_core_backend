<?php

namespace App\Modules\Resumes\Enums;

/**
 * Trạng thái công việc.
 */
enum JobStatusEnum: string
{   
    case Draft = 'draft';        // Bản nháp, chưa công khai
    case Pending = 'pending';       // Đang chờ admin duyệt (nếu hệ thống yêu cầu kiểm duyệt)
    case Published = 'published';   // Đang mở, ứng viên có thể nộp CV
    case Closed = 'closed';         // Đã đóng, ngừng nhận CV
    case Expired = 'expired';       // Đã hết hạn tuyển dụng

    /** Danh sách giá trị để validate. */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** Rule validation: in:draft,published,archived */
    public static function rule(): string
    {
        return 'in:'.implode(',', self::values());
    }

    /** Nhãn tiếng Việt. */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Bản nháp',
            self::Pending => 'Chờ duyệt',
            self::Published => 'Đang tuyển',
            self::Closed => 'Đã đóng',
            self::Expired => 'Hết hạn',
        };
    }
}
