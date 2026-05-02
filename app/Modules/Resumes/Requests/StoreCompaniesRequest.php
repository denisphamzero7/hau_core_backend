<?php

namespace App\Modules\Resumes\Requests;

use App\Modules\Document\Enums\DocumentStatusEnum;
use Illuminate\Foundation\Http\FormRequest;

class StoreCompaniesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:65535',
            // Validate file ảnh cho logo: giới hạn định dạng và dung lượng tối đa 2MB
            'logo'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg', 'max:2048'], 
            'location'    => ['required', 'string', 'max:255'],
        ];
    }
     public function messages(): array
    {
        return [
            'name.required'     => 'Vui lòng nhập tên công ty.',
            'name.string'       => 'Tên công ty phải là một chuỗi ký tự.',
            'name.max'          => 'Tên công ty không được vượt quá 255 ký tự.',
            'name.unique'       => 'Tên công ty này đã được đăng ký trong hệ thống.',
            
            'description.max'   => 'Mô tả công ty không được vượt quá 5000 ký tự.',
            
            'logo.image'        => 'Tệp tải lên phải là hình ảnh.',
            'logo.mimes'        => 'Logo chỉ chấp nhận định dạng: jpeg, png, jpg, svg.',
            'logo.max'          => 'Dung lượng logo không được vượt quá 2MB.',
            
            'location.required' => 'Vui lòng nhập địa chỉ công ty.',
            'location.max'      => 'Địa chỉ công ty không được vượt quá 255 ký tự.',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'Tên danh mục.',
                'example' => 'Lĩnh vực tài chính',
            ],
            'description' => [
                'description' => 'Mô tả danh mục.',
                'example' => 'Danh mục dùng cho bộ lọc văn bản.',
            ],
            'status' => [
                'description' => 'Trạng thái danh mục.',
                'example' => DocumentStatusEnum::Active->value,
            ],
        ];
    }
}
