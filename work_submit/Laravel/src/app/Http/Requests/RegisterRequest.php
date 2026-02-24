<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email'=>['required', 'email', 'max:254'],
            'password'=>['required', 'min:4', 'max:12'],
        ];
    }

    public function messages()
    {
        return[
            'email.required'=>'メールアドレスは必ず入力してください。',
            'email.email'=>'メールアドレスの正しい形式が正しくありません。',
            'email.max'=>'メールアドレスは254字以内で入力してください。',
            'password.required'=>'パスワードは必ず入力してください。',
            'password.min'=>'パスワードは4～12字以内で入力してください。',
            'password.max'=>'パスワードは4～12字以内で入力してください。',
        ];
    }
}
