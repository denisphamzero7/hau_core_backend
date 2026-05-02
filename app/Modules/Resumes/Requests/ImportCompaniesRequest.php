<?php

namespace App\Modules\Resumes\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportCompaniesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ];
    }

    public function bodyParameters(): array
    {
        return [];
    }
}
