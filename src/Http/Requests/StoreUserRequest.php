<?php
declare(strict_types=1);

namespace App\Http\Requests;

class StoreUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'  => ['required', 'min:3'],
            'email' => ['required', 'email'],
            'age'   => ['required','numeric','min:0'] 
        ];
    }
}
