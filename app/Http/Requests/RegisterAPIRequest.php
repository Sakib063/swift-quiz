<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterAPIRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'username'=>'required|string|max:255|unique:users,username',
            'phone'=>'required|string|max:255|unique:users,phone',
            'status'=>'required|numeric',
            'password'=>[
                'required',
                'confirmed',
                Password::min(8)
                ->letters()
                ->numbers()
                ->symbols()
            ],
        ];
    }
}
