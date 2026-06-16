<?php

namespace App\Observers;

use App\Enums\RiskSourceType;
use App\Models\Measurement;
use App\Services\RiskAlertService;

class MeasurementObserver
{
    public function __construct(
        private readonly RiskAlertService $riskAlertService,
    ) {}

    public function created(Measurement $measurement): void
    {
        $this->riskAlertService->evaluateAndCreate(
            patient: $measurement->user,
            questionNumber: $measurement->q_number,
            answerNumber: $measurement->a_number,
            sourceType: RiskSourceType::Measurement,
            sourceId: $measurement->id,
        );
    }
}
