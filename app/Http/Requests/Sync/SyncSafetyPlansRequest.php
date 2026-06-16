<?php

namespace App\Http\Requests\Sync;

use App\Http\Requests\Concerns\ValidatesDateTimeFields;
use Illuminate\Foundation\Http\FormRequest;

class SyncSafetyPlansRequest extends FormRequest
{
    use ValidatesDateTimeFields;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'data' => ['required', 'array', 'min:1'],
            'data.*.question_one' => ['nullable', 'string'],
            'data.*.question_two' => ['nullable', 'string'],
            'data.*.thinking_feelings' => ['nullable', 'string'],
            'data.*.self_help' => ['nullable', 'string'],
            'data.*.others_help' => ['nullable', 'string'],
            'data.*.close_people_list' => ['nullable', 'string'],
            'data.*.close_friends_thoughts' => ['nullable', 'string'],
            'data.*.phone_calls' => ['nullable', 'string'],
            'data.*.protected_places' => ['nullable', 'string'],
            'data.*.date' => $this->dateTimeRules()['date'],
            'data.*.time' => $this->dateTimeRules()['time'],
        ];
    }
}
