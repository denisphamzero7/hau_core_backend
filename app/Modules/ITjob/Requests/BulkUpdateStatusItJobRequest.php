<?php
namespace App\Modules\ITjob\Requests;

use App\Modules\Core\Enums\StatusEnum;
use Illuminate\Foundation\Http\FormRequest;


class BulkUpdateStatusItJobRequest extends FormRequest
{
    public function authorize():bool
    {
        return true;
    }

    public function rules():array
    {
        return [
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:it_jobs,id',
            'status' => ['required', StatusEnum::rule()],
        ];
    }

    public function messages():array
    {
        return [
            'ids.required' => 'Danh sách ID không được để trống',
            'ids.array' => 'Danh sách ID phải là mảng',
            'ids.*.integer' => 'Mỗi ID phải là số nguyên',
            'ids.*.exists' => 'Một hoặc nhiều ID không tồn tại',
            'status.required' => 'Trạng thái không được để trống',
            'status.in' => 'Trạng thái không hợp lệ',
        ];
    }
}
