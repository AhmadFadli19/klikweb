<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class WebsiteImage implements ValidationRule
{
    public function __construct(private int $maxBytes) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === '' || $value === null) {
            return;
        }
        if (! is_string($value) || strlen($value) > (int) ceil($this->maxBytes * 4 / 3) + 80 || ! preg_match('/^data:image\/(png|jpeg|webp);base64,([A-Za-z0-9+\/=]+)$/D', $value, $parts)) {
            $fail('Gambar harus PNG, JPG, atau WebP yang dioptimalkan melalui unggahan.');

            return;
        }
        $bytes = base64_decode($parts[2], true);
        $info = $bytes === false ? false : @getimagesizefromstring($bytes);
        if ($bytes === false || strlen($bytes) > $this->maxBytes || ! $info || ($info['mime'] ?? '') !== 'image/'.$parts[1] || $info[0] > 2400 || $info[1] > 2400 || $info[0] < 1 || $info[1] < 1) {
            $fail('Data atau ukuran gambar tidak valid. Unggah kembali melalui pemilih gambar.');
        }
    }
}
