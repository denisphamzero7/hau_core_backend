<?php
namespace App\Modules\ITjob\Requests;

use App\Modules\Core\Enums\StatusEnum;
use Illuminate\Foundation\Http\FormRequest;


class ChangeStatusItJobRequest extends FormRequest
{
    public function authorize():bool
    {
        return true;
    }

    public function rules():array
    {
        return [
            'status' => ['required', StatusEnum::rule()],
        ];
    }

    public function messages():array
    {
        return [
            'status.required' => 'Trạng thái không được để trống',
            'status.in' => 'Trạng thái không hợp lệ',
        ];
    }
}
