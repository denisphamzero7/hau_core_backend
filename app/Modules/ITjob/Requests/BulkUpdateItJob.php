<?php
namespace App\Modules\ITjob\Requests;

use Illuminate\Foundation\Http\FormRequest;


class BulkUpdateItJob extends FormRequest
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
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:draft,published,archived',
            'sort_order' => 'nullable|integer',
        ];
    }

    public function messages():array
    {
        return [
            'ids.required' => 'Danh sách ID không được để trống',
            'ids.array' => 'Danh sách ID phải là mảng',
            'ids.*.integer' => 'Mỗi ID phải là số nguyên',
            'ids.*.exists' => 'Một hoặc nhiều ID không tồn tại',
        ];
    }
}

