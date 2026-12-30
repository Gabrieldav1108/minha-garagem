<?php

namespace App\Http\Requests;

use App\Enums\ItemCategory;
use App\Enums\Priority;
use App\Support\Money;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::enum(ItemCategory::class)],
            'priority' => ['required', Rule::enum(Priority::class)],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'estimated_price' => ['nullable', 'string', 'regex:'.Money::PATTERN],
            'url' => ['nullable', 'string', 'url:http,https', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** @return array<string, mixed> */
    public function itemAttributes(): array
    {
        return [
            ...$this->safe()->except('estimated_price'),
            'estimated_price_cents' => Money::toCents($this->validated('estimated_price')),
        ];
    }
}
