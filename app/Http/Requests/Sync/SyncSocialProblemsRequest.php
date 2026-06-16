<?php

namespace App\Http\Requests\Sync;

use App\Http\Requests\Concerns\ValidatesDateTimeFields;
use Illuminate\Foundation\Http\FormRequest;

class SyncSocialProblemsRequest extends FormRequest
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
            'data.*.problem' => ['required', 'string'],
            'data.*.reason' => ['nullable', 'string'],
            'data.*.solutions' => ['nullable', 'string'],
            'data.*.evaluations' => ['nullable', 'string'],
            'data.*.bestindex' => ['nullable', 'integer'],
            'data.*.plan' => ['nullable', 'string'],
            'data.*.date' => $this->dateTimeRules()['date'],
            'data.*.time' => $this->dateTimeRules()['time'],
        ];
    }
}
