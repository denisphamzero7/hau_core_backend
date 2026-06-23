<?php
namespace App\Modules\ITjob\Requests;
use Illuminate\Foundation\Http\FormRequest;
class BulkDestroyItjobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:it_jobs,id',
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'Danh sách ID không được để trống.',
            'ids.array' => 'Danh sách ID phải là một mảng.',
            'ids.*.integer' => 'Mỗi ID phải là một số nguyên.',
            'ids.*.exists' => 'Một hoặc nhiều ID không tồn tại trong cơ sở dữ liệu.',
        ];
    }
}