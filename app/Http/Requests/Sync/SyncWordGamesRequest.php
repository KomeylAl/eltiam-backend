<?php

namespace App\Http\Requests\Sync;

use App\Http\Requests\Concerns\ValidatesDateTimeFields;
use Illuminate\Foundation\Http\FormRequest;

class SyncWordGamesRequest extends FormRequest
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
            'data.*.point' => ['required', 'integer'],
            'data.*.date' => $this->dateTimeRules()['date'],
            'data.*.time' => $this->dateTimeRules()['time'],
        ];
    }
}
