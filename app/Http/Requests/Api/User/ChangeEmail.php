<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ChangeEmail extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return !auth()->guest();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'currentEmail' => [
                'required',
                'string',
                'email',
                Rule::exists('users', 'email')->where('id', Auth::id())
            ],
            'newEmail' => ['required', 'string', 'email', 'unique:users,email'],
        ];
    }
}
