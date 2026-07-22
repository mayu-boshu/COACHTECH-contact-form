<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required',
            'email' => 'required|email|max:255',
            'tel' => 'required|regex:/^[0-9]+$/|max:11',
            'address' => 'required|string|max:255',
            'category_id' => 'required',
            'detail' => 'required|string',

        ];

    }

    public function messages(): array
    {
        return [
            'first_name.max' => '姓は255文字以内で入力してください',
            'last_name.max' => '名は255文字以内で入力してください',
            'gender.required' => '性別の選択は必須です',
            'email.required' => 'メールアドレスは必須です',
            'email.email' => 'メールアドレスの形式が正しくありません',
            'email.max' => 'メールアドレスは255文字以内で入力してください',
            'tel.required' => '電話番号は必須です',
            'tel.regex' => '電話番号の形式が正しくありません',
            'address.255' => '住所は255文字以内で入力してください',
            'category_id.required' => 'カテゴリの選択は必須です',
            'detail.required' => 'お問い合わせ入力は必須です',

        ];

    }
}


