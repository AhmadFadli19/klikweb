<?php

namespace App\Http\Requests;

class PublishWebsiteRequest extends GenerateWebsiteRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['whatsapp'] = ['nullable', 'string', 'regex:/^628[0-9]{7,11}$/D'];
        $rules['items'] = ['present', 'array', 'max:8'];

        return $rules + [
            'copy' => ['required', 'array:hero,about'],
            'copy.hero' => ['required', 'array:headline,description'],
            'copy.hero.headline' => ['required', 'string', 'max:90'],
            'copy.hero.description' => ['required', 'string', 'max:280'],
            'copy.about' => ['required', 'array:text'],
            'copy.about.text' => ['present', 'nullable', 'string', 'max:600'],
            'site_id' => ['nullable', 'string', 'regex:/^[0-9a-hjkmnp-tv-z]{26}$/D'],
            'edit_token' => ['required_with:site_id', 'nullable', 'string', 'size:64'],
        ];
    }
}
