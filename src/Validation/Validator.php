<?php

declare(strict_types=1);

namespace App\Validation;

class Validator
{
    public static function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;

            foreach ($fieldRules as $rule) {
                if ($rule === 'required' && empty($value)) {
                    $errors[$field][] = 'required';
                }

                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = 'email';
                }
                
                if ($rule === 'numeric' && !is_numeric($value)) {
                    $errors[$field][] = 'numeric';
                }


                if (str_starts_with($rule, 'min:')) {
                    $min = (int) explode(':', $rule)[1];
                    if (strlen((string)$value) < $min) {
                        $errors[$field][] = "min:$min";
                    }
                }
            }
        }

        return $errors;
    }
}
