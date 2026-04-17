<?php

namespace App\Http\Requests\Api\Image;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;

class ImageCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'imageFile' => ['required', ConstantHelper::IMAGE_MAX_FILE_SIZE, ConstantHelper::IMAGE_MIMES],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        $fileName = $this->file('imageFile') ? $this->file('imageFile')->getClientOriginalName() : ' ';
        return [
            'imageFile.max' => 'The file "' . $fileName .
                '" is too big. Its size cannot exceed ' . ceil((ConstantHelper::MAX_FILE_SIZE_KB / 1024)) . ' mb.'
        ];
    }
}
