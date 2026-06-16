<?php

namespace App\Http\Requests\Concerns;

trait ValidatesDateTimeFields
{
    protected function dateTimeRules(): array
    {
        return [
            'date' => ['required', 'date'],
            'time' => ['required', 'string', 'max:20'],
        ];
    }
}
