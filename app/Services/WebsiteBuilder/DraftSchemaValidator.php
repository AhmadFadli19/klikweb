<?php

namespace App\Services\WebsiteBuilder;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DraftSchemaValidator
{
    public function validate(array $data, array $itemIds): array
    {
        if (($data['schema_version'] ?? null) !== 1) {
            throw ValidationException::withMessages(['copy' => 'Versi skema tidak valid.']);
        }
        $plain = function ($attribute, $value, $fail) {
            if (is_string($value) && preg_match('/[<>]/u', $value)) {
                $fail('Hasil harus berupa teks biasa.');
            }
        };
        // The enclosing array rule also rejects unknown top-level keys.
        $result = Validator::make(['copy' => $data], [
            'copy' => ['required', 'array:schema_version,hero,about,items'],
            'copy.schema_version' => ['required', 'integer', 'in:1'],
            'copy.hero' => ['required', 'array:headline,description'],
            'copy.hero.headline' => ['required', 'string', 'max:90', $plain],
            'copy.hero.description' => ['required', 'string', 'max:280', $plain],
            'copy.about' => ['required', 'array:text'],
            'copy.about.text' => ['present', 'string', 'max:600', $plain],
            'copy.items' => ['required', 'array', 'size:'.count($itemIds)],
            'copy.items.*' => ['required', 'array:id,description'],
            'copy.items.*.id' => ['required', 'string', 'distinct:strict', Rule::in($itemIds)],
            'copy.items.*.description' => ['present', 'string', 'max:180', $plain],
        ])->validate()['copy'];

        if (count(array_unique(array_column($result['items'], 'id'))) !== count($itemIds)) {
            throw ValidationException::withMessages(['copy' => 'Pemetaan item tidak valid.']);
        }

        return $result;
    }

    public function schema(array $itemIds): array
    {
        $string = fn ($max) => ['type' => 'string', 'maxLength' => $max];
        $object = fn ($properties) => ['type' => 'object', 'properties' => $properties, 'required' => array_keys($properties), 'additionalProperties' => false];

        return $object([
            'schema_version' => ['type' => 'integer', 'enum' => [1]],
            'hero' => $object(['headline' => $string(90), 'description' => $string(280)]),
            'about' => $object(['text' => $string(600)]),
            'items' => ['type' => 'array', 'minItems' => count($itemIds), 'maxItems' => count($itemIds), 'items' => $object([
                'id' => ['type' => 'string', 'enum' => $itemIds], 'description' => $string(180),
            ])],
        ]);
    }
}
