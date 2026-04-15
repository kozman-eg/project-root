<?php
declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Request;
use App\Validation\Validator;
use App\Exceptions\ValidationException;

abstract class FormRequest extends Request
{
    protected array $validated = [];

    abstract public function rules(): array;

    public function validate(): void
    {
        // سحب البيانات من الطلب (Request)
        $data = $this->getPostParams(); 
        
        // استخدام الـ Validator الثابت (Static) الذي قمت بكتابته
        $errors = Validator::validate($data, $this->rules());

        if (!empty($errors)) {
            // رمي Exception سيمسكه الـ Handler.php تلقائياً
            throw new ValidationException($errors);
        }

        $this->validated = $data;
    }

    public function validated(): array
    {
        return $this->validated;
    }
}