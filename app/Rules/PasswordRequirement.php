<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PasswordRequirement implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $messages = [];

        // Length check
        if (strlen($value) < 6 ) {
            $messages[] = 'must be at least 6 characters.';
        }

        if (!preg_match('/^[a-zA-Z0-9]+$/', $value)) {
            $messages[] = 'must contain only letters and numbers (no special characters)';
        }

        // If any messages were added, fail the validation with all of them in one sentence
        if (!empty($messages)) {
            $fail('The ' . str_replace('_', ' ', $attribute) . ' ' . implode(', ', $messages) . '.');
        }
    }
}
