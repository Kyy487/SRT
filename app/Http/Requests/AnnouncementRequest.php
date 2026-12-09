<?php

namespace App\Http\Requests;

use App\Enums\AnnouncementPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPengurus();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'priority' => ['required', Rule::enum(AnnouncementPriority::class)],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
