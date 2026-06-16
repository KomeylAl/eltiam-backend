<?php

namespace App\Observers;

use App\Enums\RiskSourceType;
use App\Models\Intervention;
use App\Services\RiskAlertService;

class InterventionObserver
{
    public function __construct(
        private readonly RiskAlertService $riskAlertService,
    ) {}

    public function created(Intervention $intervention): void
    {
        $this->riskAlertService->evaluateAndCreate(
            patient: $intervention->user,
            questionNumber: $intervention->q_number,
            answerNumber: $intervention->a_number,
            sourceType: RiskSourceType::Intervention,
            sourceId: $intervention->id,
        );
    }
}
