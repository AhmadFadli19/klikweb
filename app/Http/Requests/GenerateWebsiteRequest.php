<?php

namespace App\Http\Requests;

use App\Services\WebsiteBuilder\DesignRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateWebsiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->input('whatsapp');
        // Only permit common phone separators; never strip arbitrary characters.
        if (is_string($phone) && preg_match('/^\+?[0-9 ()-]+$/D', $phone)) {
            $phone = preg_replace('/[ ()-]/', '', $phone);
            $phone = ltrim($phone, '+');
            if (str_starts_with($phone, '08')) {
                $phone = '62'.substr($phone, 1);
            }
            $this->merge(['whatsapp' => $phone]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'type' => ['required', Rule::in(['product', 'service'])],
            'description' => ['required', 'string', 'max:1500'],
            'audience' => ['nullable', 'string', 'max:200'],
            'goal' => ['required', Rule::in(['order', 'consult'])],
            'whatsapp' => ['required', 'string', 'regex:/^628[0-9]{7,11}$/D'],
            'items' => ['required', 'array', 'min:1', 'max:8'],
            'items.*' => ['required', 'array:id,name,price,description'],
            'items.*.id' => ['required', 'string', 'regex:/^[a-zA-Z0-9_-]{1,64}$/D', 'distinct:strict'],
            'items.*.name' => ['required', 'string', 'max:80'],
            'items.*.price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'items.*.description' => ['nullable', 'string', 'max:180'],
            'po' => ['required', 'array:enabled,deadline,fulfillment,method'],
            'po.enabled' => ['required', 'boolean'],
            'po.deadline' => ['nullable', 'required_if:po.enabled,true', 'date_format:Y-m-d'],
            'po.fulfillment' => ['nullable', 'required_if:po.enabled,true', 'date_format:Y-m-d', 'after_or_equal:po.deadline'],
            'po.method' => ['nullable', 'required_if:po.enabled,true', 'string', 'max:200'],
            'area' => ['nullable', 'string', 'max:200'],
            'hours' => ['nullable', 'string', 'max:200'],
            'links' => ['present', 'array', 'max:3'],
            'links.*' => ['required', 'array:label,url'],
            'links.*.label' => ['required', 'string', 'max:60'],
            'links.*.url' => ['required', 'string', 'max:500', 'url:https', function ($attribute, $value, $fail) {
                if (parse_url($value, PHP_URL_USER) !== null || parse_url($value, PHP_URL_PASS) !== null) {
                    $fail('Tautan tidak boleh berisi kredensial.');
                }
            }],
            'theme' => ['sometimes', Rule::in(['light', 'dark'])],
            'preset' => ['required', Rule::in(['warm', 'clean', 'bold'])],
        ] + DesignRules::rules();
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute perlu diisi.',
            'max' => ':attribute melebihi batas yang diizinkan.',
            'whatsapp.regex' => 'Gunakan nomor WhatsApp Indonesia yang valid, diawali 08 atau +62.',
            'po.deadline.required_if' => 'Isi batas pemesanan PO.',
            'po.fulfillment.required_if' => 'Isi tanggal pemenuhan PO.',
            'po.method.required_if' => 'Jelaskan cara ambil atau kirim pesanan PO.',
            'po.fulfillment.after_or_equal' => 'Tanggal pemenuhan tidak boleh sebelum batas pemesanan.',
            'items.*.price.integer' => 'Harga harus berupa rupiah bulat.',
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'Nama usaha', 'description' => 'Deskripsi usaha', 'whatsapp' => 'Nomor WhatsApp'];
    }
}
