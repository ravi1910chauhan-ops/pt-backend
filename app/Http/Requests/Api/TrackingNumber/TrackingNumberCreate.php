<?php

namespace App\Http\Requests\Api\TrackingNumber;

use App\Http\Requests\Api\FormRequest;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TrackingNumberCreate extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        if (Auth::user()->canCreateTrackingViaReceipt() && !$this->input('isReceipt')) {
            return false;
        }

        if (Auth::user()->isBuyer() && $this->input('isReceipt')) {
            return false;
        }
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        /** @var User $user */
        $user = Auth::user();
        return [
            'trackingNumber' => ['required', 'string', 'max:10000'],
            'isReceipt' => ['bool'],
            'otp' => ['integer', 'nullable'],
            'buyerId' => [
                'integer',
                Rule::requiredIf(
                    function () use ($user) {
                        return ($user->isManager() || $user->isAdmin()) && !$this->input('isReceipt');
                    }
                ),
                Rule::exists('users', 'id')->where('role_id', User::ROLE_BUYER),
            ]
        ];
    }
}
