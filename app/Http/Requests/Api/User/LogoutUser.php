<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;

class LogoutUser extends FormRequest
{
    public const MODE_SIGNOUT = 'signout';
    public const MODE_SIGNOUT_DEVICE = 'device';
            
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
    public function rules(): array
    {
        return [
            'mode' => ['string', 'in:signout,device,all'],
        ];
    }
}
