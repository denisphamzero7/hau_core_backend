<?php
namespace App\Modules\ITjob\Requests;

use App\Modules\Core\Enums\StatusEnum;
use Illuminate\Foundation\Http\FormRequest;


class StoreItJobRequets extends FormRequest
{
    public function authorize():bool
    {
        return true;
    }
    public function rules():array
    {
          return[
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'status'=>['required',StatusEnum::rule()],
            'sort_order'=>'nullable|integer',
          ];
    }


    public function messages():array
    {
        return[
            'name.required'=>'Tên công việc không được để trống',
            'name.string'=>'Tên công việc phải là chuỗi',
            'name.max'=>'Tên công việc không được vượt quá 255 ký tự',
            'description.string'=>'Mô tả công việc phải là chuỗi',
            'status.required'=>'Trạng thái công việc không được để trống',
            'status.in'=>'Trạng thái công việc không hợp lệ',
            'sort_order.integer'=>'Thứ tự sắp xếp phải là số nguyên',
        ];
    }
}