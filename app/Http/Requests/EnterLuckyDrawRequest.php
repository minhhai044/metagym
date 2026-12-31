<?php

namespace App\Http\Requests;

use App\Enums\CustomerType;
use App\Rules\VietnamesePhoneRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnterLuckyDrawRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => is_string($this->input('full_name')) ? trim($this->input('full_name')) : $this->input('full_name'),
            'phone' => VietnamesePhoneRule::normalize(is_string($this->input('phone')) ? $this->input('phone') : null),
            'address' => is_string($this->input('address')) ? trim($this->input('address')) : $this->input('address'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isAdminPhone = $this->input('phone') !== ''
            && $this->input('phone') === (string) config('lucky_draw.admin_phone', '');

        return [
            'phone' => ['required', 'string', new VietnamesePhoneRule()],
            'full_name' => [$isAdminPhone ? 'nullable' : 'required', 'string', 'min:2', 'max:120'],
            'address' => [$isAdminPhone ? 'nullable' : 'required', 'string', 'min:3', 'max:255'],
            'customer_type' => [$isAdminPhone ? 'nullable' : 'required', Rule::enum(CustomerType::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'full_name.min' => 'Họ và tên cần tối thiểu 2 ký tự.',
            'full_name.max' => 'Họ và tên không được vượt quá 120 ký tự.',
            'address.required' => 'Vui lòng nhập địa chỉ.',
            'address.min' => 'Địa chỉ cần tối thiểu 3 ký tự.',
            'address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
            'customer_type.required' => 'Vui lòng chọn loại khách hàng.',
            'customer_type.enum' => 'Loại khách hàng không hợp lệ.',
        ];
    }
}
