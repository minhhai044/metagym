<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveRewardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $quantity = $this->input('quantity');
        if ($quantity === '' || $quantity === null) {
            $quantity = null;
        }

        $this->merge([
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
            'description' => is_string($this->input('description')) ? trim($this->input('description')) : $this->input('description'),
            'quantity' => $quantity,
            'is_active' => $this->boolean('is_active'),
            'sort_order' => (int) ($this->input('sort_order') ?? 0),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'probability' => ['required', 'numeric', 'min:0', 'max:100'],
            'quantity' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên phần thưởng.',
            'name.max' => 'Tên phần thưởng không được quá 150 ký tự.',
            'probability.required' => 'Vui lòng nhập tỉ lệ trúng thưởng (%).',
            'probability.numeric' => 'Tỉ lệ phải là số hợp lệ.',
            'probability.min' => 'Tỉ lệ tối thiểu là 0%.',
            'probability.max' => 'Tỉ lệ tối đa là 100%.',
            'quantity.integer' => 'Số lượng tồn kho phải là số nguyên.',
            'quantity.min' => 'Số lượng tồn kho không thể âm.',
        ];
    }
}
