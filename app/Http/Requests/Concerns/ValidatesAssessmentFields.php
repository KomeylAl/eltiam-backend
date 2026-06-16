<?php

namespace App\Http\Requests\Concerns;

trait ValidatesAssessmentFields
{
    protected function assessmentRules(): array
    {
        return [
            'q_number' => ['required', 'integer', 'in:0,1,2'],
            'a_number' => ['required', 'integer', 'in:0,1,2,3,4'],
        ];
    }
}
