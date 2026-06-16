<?php

namespace App\Http\Requests\Sync;

use App\Http\Requests\Concerns\ValidatesAssessmentFields;
use App\Http\Requests\Concerns\ValidatesDateTimeFields;
use Illuminate\Foundation\Http\FormRequest;

class SyncInterventionsRequest extends FormRequest
{
    use ValidatesAssessmentFields;
    use ValidatesDateTimeFields;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'data' => ['required', 'array', 'min:1'],
            'data.*.date' => $this->dateTimeRules()['date'],
            'data.*.time' => $this->dateTimeRules()['time'],
            'data.*.q_number' => $this->assessmentRules()['q_number'],
            'data.*.a_number' => $this->assessmentRules()['a_number'],
        ];
    }
}
