<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class DatPhongRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phong_id' => 'required|exists:phong,id',
            'ngay_nhan_phong' => 'required|date|after_or_equal:today',
            'ngay_tra_phong' => 'required|date|after:ngay_nhan_phong',
            'so_nguoi' => 'required|integer|min:1|max:10',
            'yeu_cau_dac_biet' => 'nullable|string|max:1000',
            'phuong_thuc_thanh_toan' => 'nullable|in:tien_mat,chuyen_khoan,the_tin_dung,vi_dien_tu',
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
            'phong_id' => 'phòng',
            'ngay_nhan_phong' => 'ngày nhận phòng',
            'ngay_tra_phong' => 'ngày trả phòng',
            'so_nguoi' => 'số người',
            'yeu_cau_dac_biet' => 'yêu cầu đặc biệt',
            'phuong_thuc_thanh_toan' => 'phương thức thanh toán',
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
            'phong_id.required' => 'Vui lòng chọn phòng.',
            'phong_id.exists' => 'Phòng không tồn tại.',
            'ngay_nhan_phong.required' => 'Vui lòng chọn ngày nhận phòng.',
            'ngay_nhan_phong.after_or_equal' => 'Ngày nhận phòng phải từ hôm nay trở đi.',
            'ngay_tra_phong.required' => 'Vui lòng chọn ngày trả phòng.',
            'ngay_tra_phong.after' => 'Ngày trả phòng phải sau ngày nhận phòng ít nhất 1 ngày.',
            'so_nguoi.required' => 'Vui lòng nhập số người.',
            'so_nguoi.min' => 'Số người ít nhất là 1.',
            'so_nguoi.max' => 'Số người tối đa là 10.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Kiểm tra phòng có còn trống không
            if ($this->filled(['phong_id', 'ngay_nhan_phong', 'ngay_tra_phong'])) {
                $phong = \App\Models\Phong::find($this->phong_id);
                
                if ($phong && !$phong->isTrongTrongKhoang($this->ngay_nhan_phong, $this->ngay_tra_phong)) {
                    $validator->errors()->add('ngay_nhan_phong', 'Phòng đã được đặt trong khoảng thời gian này.');
                }

                // Kiểm tra số người không vượt quá sức chứa
                if ($phong && $this->so_nguoi > $phong->loaiPhong->suc_chua) {
                    $validator->errors()->add('so_nguoi', 'Số người vượt quá sức chứa của phòng (' . $phong->loaiPhong->suc_chua . ' người).');
                }
            }

            // Kiểm tra số đêm tối thiểu
            if ($this->filled(['ngay_nhan_phong', 'ngay_tra_phong'])) {
                $ngayNhan = Carbon::parse($this->ngay_nhan_phong);
                $ngayTra = Carbon::parse($this->ngay_tra_phong);
                $soDem = $ngayNhan->diffInDays($ngayTra);

                if ($soDem < 1) {
                    $validator->errors()->add('ngay_tra_phong', 'Thời gian đặt phòng tối thiểu là 1 đêm.');
                }

                if ($soDem > 30) {
                    $validator->errors()->add('ngay_tra_phong', 'Thời gian đặt phòng tối đa là 30 đêm.');
                }
            }
        });
    }
}
