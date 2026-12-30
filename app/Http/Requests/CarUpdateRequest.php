<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class CarUpdateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('plate'))) {
            $this->merge(['plate' => Str::upper(str_replace(['-', ' '], '', $this->input('plate'))) ?: null]);
        }
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'nickname' => ['nullable', 'string', 'max:60'],
            'plate' => ['nullable', 'string', 'regex:/^[A-Z]{3}\d[A-Z\d]\d{2}$/D'],
            'color' => ['nullable', 'string', 'max:40'],
            'mileage' => ['nullable', 'integer', 'min:0', 'max:9999999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['boolean'],
        ];
    }
}
