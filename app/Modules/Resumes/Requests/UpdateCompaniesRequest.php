<?php

namespace App\Modules\Resumes\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateCompaniesRequest extends FormRequest
{
    /**
     * Xác định quyền thực hiện request.
     */
    public function authorize(): bool
    {
        // Tạm thời cho qua nếu đã đăng nhập.
        // Thực tế ở đây bạn nên dùng Policy để check xem user hiện tại có phải là chủ công ty này không.
        return Auth::check(); 
    }

    /**
     * Khai báo các rules validation.
     */
    public function rules(): array
    {
        // Lấy id của company đang được update từ Route Model Binding
        // Ví dụ route là: route('companies.update', $company->id)
        $companyId = $this->route('company'); 

        return [
            // Dùng Rule::unique()->ignore() để không bị lỗi báo trùng tên của chính nó
            'name'        => [
                'sometimes', // Dùng sometimes để nếu request không gửi lên 'name' thì không bắt lỗi required
                'required', 
                'string', 
                'max:255', 
                Rule::unique('companies', 'name')->ignore($companyId)
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'logo'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg', 'max:2048'], 
            'location'    => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }

    /**
     * Tùy chỉnh thông báo lỗi (Tiếng Việt)
     */
    public function messages(): array
    {
        return [
            'name.required'     => 'Vui lòng nhập tên công ty.',
            'name.string'       => 'Tên công ty phải là một chuỗi ký tự.',
            'name.max'          => 'Tên công ty không được vượt quá 255 ký tự.',
            'name.unique'       => 'Tên công ty này đã được đăng ký bởi một người khác.',
            
            'description.max'   => 'Mô tả công ty không được vượt quá 5000 ký tự.',
            
            'logo.image'        => 'Tệp tải lên phải là hình ảnh.',
            'logo.mimes'        => 'Logo chỉ chấp nhận định dạng: jpeg, png, jpg, svg.',
            'logo.max'          => 'Dung lượng logo không được vượt quá 2MB.',
            
            'location.required' => 'Vui lòng nhập địa chỉ công ty.',
            'location.max'      => 'Địa chỉ công ty không được vượt quá 255 ký tự.',
        ];
    }
}