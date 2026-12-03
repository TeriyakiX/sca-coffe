<?php

declare(strict_types=1);

namespace App\Http\Requests\Content;

use App\Enums\Content\ContentSectionEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

final class ContentBlockListRequest extends FormRequest
{
    public final function authorize(): bool
    {
        return true;
    }

    public final function rules(): array
    {
        return [
            'section' => ['nullable', 'array'],
            'section.*' => ['string', new Enum(ContentSectionEnum::class)],
        ];
    }

    protected final function prepareForValidation(): void
    {
        $section = $this->input('section');

        if ($section === null || is_array($section)) {
            return;
        }

        $this->merge([
            'section' => array_values(array_filter(array_map('trim', explode(',', (string) $section)))),
        ]);
    }

    public final function sections(): array
    {
        return array_values(array_filter((array) $this->validated('section')));
    }
}
