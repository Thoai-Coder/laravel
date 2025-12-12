<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TimKiemPhongRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ngay_nhan' => 'nullable|date|after_or_equal:today',
            'ngay_tra' => 'nullable|date|after:ngay_nhan',
            'so_nguoi' => 'nullable|integer|min:1|max:10',
            'loai_phong' => 'nullable|array',
            'loai_phong.*' => 'exists:loai_phong,id',
            'gia_min' => 'nullable|numeric|min:0',
            'gia_max' => 'nullable|numeric|min:0|gte:gia_min',
            'tien_nghi' => 'nullable|array',
            'tien_nghi.*' => 'exists:tien_nghi,id',
            'sap_xep' => 'nullable|in:price-low,price-high,newest,recommended',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'ngay_nhan' => 'ngày nhận phòng',
            'ngay_tra' => 'ngày trả phòng',
            'so_nguoi' => 'số người',
            'loai_phong' => 'loại phòng',
            'gia_min' => 'giá tối thiểu',
            'gia_max' => 'giá tối đa',
            'tien_nghi' => 'tiện nghi',
            'sap_xep' => 'sắp xếp',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ngay_nhan.after_or_equal' => 'Ngày nhận phòng phải từ hôm nay trở đi.',
            'ngay_tra.after' => 'Ngày trả phòng phải sau ngày nhận phòng.',
            'gia_max.gte' => 'Giá tối đa phải lớn hơn hoặc bằng giá tối thiểu.',
            'so_nguoi.max' => 'Số người tối đa là 10.',
        ];
    }
}
