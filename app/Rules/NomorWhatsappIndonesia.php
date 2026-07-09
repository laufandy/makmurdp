<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NomorWhatsappIndonesia implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match('/^62\d{8,15}$/', $value)) {
            $fail('Nomor WhatsApp harus diawali 62, contoh: 628123456789.');
        }
    }
}
