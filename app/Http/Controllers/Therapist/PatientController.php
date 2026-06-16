<?php

namespace App\Http\Controllers\Therapist;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Therapist\StorePatientRequest;
use App\Http\Requests\Therapist\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', User::class);

        $patients = request()->user()
            ->patients()
            ->latest()
            ->get();

        return PatientResource::collection($patients);
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $this->authorize('create', User::class);

        $patient = $request->user()->patients()->create([
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
            'password' => $request->validated('password'),
            'role' => UserRole::Patient,
        ]);

        return (new PatientResource($patient))
            ->response()
            ->setStatusCode(201);
    }

    public function show(User $patient): PatientResource
    {
        $this->authorize('view', $patient);

        return new PatientResource($patient);
    }

    public function update(UpdatePatientRequest $request, User $patient): PatientResource
    {
        $this->authorize('update', $patient);

        $patient->update($request->validated());

        return new PatientResource($patient->fresh());
    }

    public function destroy(User $patient): JsonResponse
    {
        $this->authorize('delete', $patient);

        $patient->delete();

        return response()->json([
            'message' => 'Patient deleted successfully.',
        ]);
    }
}
