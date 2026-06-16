<?php

namespace App\Services;

use App\Enums\AnswerNumber;
use App\Enums\QuestionNumber;
use App\Enums\RiskLevel;
use App\Enums\RiskSourceType;
use App\Models\RiskAlert;
use App\Models\User;

class RiskAlertService
{
    public function evaluateAndCreate(
        User $patient,
        QuestionNumber $questionNumber,
        AnswerNumber $answerNumber,
        RiskSourceType $sourceType,
        int $sourceId,
    ): ?RiskAlert {
        if ($questionNumber !== QuestionNumber::SuicideDesire) {
            return null;
        }

        if ($answerNumber->value < AnswerNumber::High->value) {
            return null;
        }

        $riskLevel = $answerNumber === AnswerNumber::VeryHigh
            ? RiskLevel::Critical
            : RiskLevel::High;

        return RiskAlert::create([
            'patient_id' => $patient->id,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'risk_level' => $riskLevel,
        ]);
    }
}
