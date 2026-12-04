<?php

namespace App\Services\WebsiteBuilder;

use App\Rules\WebsiteImage;
use Illuminate\Validation\Rule;

class DesignRules
{
    public static function rules(): array
    {
        return [
            'visualVersion' => ['sometimes', 'integer', 'in:1'],
            'palette' => ['sometimes', Rule::in(['auto', 'clay', 'forest', 'ocean', 'indigo', 'rose', 'slate'])],
            'accent' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/D'],
            'density' => ['sometimes', Rule::in(['comfortable', 'compact'])],
            'radius' => ['sometimes', Rule::in(['soft', 'square'])],
            'cta' => ['nullable', 'string', 'max:60'],
            'media' => ['sometimes', 'array:logo,hero,heroAlt'],
            'media.logo' => ['nullable', 'string', new WebsiteImage(131072)],
            'media.hero' => ['nullable', 'string', new WebsiteImage(458752)],
            'media.heroAlt' => ['nullable', 'string', 'max:120'],
        ];
    }
}
