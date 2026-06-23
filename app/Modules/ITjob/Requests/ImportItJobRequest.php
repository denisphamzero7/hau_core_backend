<?php
namespace App\Modules\ITjob\Requests;

use Illuminate\Foundation\Http\FormRequest;


class ImportItJobRequest extends FormRequest
{
    public function authorize():bool
    {
        return true;
    }

    public function rules():array
    {
        return [
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ];
    }

    public function messages():array
    {
        return [
            'file.required' => 'File không được để trống',
            'file.file' => 'Phải tải lên một file',
            'file.mimes' => 'File phải là định dạng xlsx, xls hoặc csv',
        ];
    }
}
