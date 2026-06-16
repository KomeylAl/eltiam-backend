# Therapist Dashboard — API Documentation

This document describes the REST API endpoints available to **therapists** in the Eltiam crisis intervention application.

---

## Overview

| Item | Detail |
|------|--------|
| Base URL | `http://localhost:8000/api` (adjust for your environment) |
| Format | JSON only |
| Authentication | Laravel Sanctum (Bearer token) |
| Role | `therapist` |

### Important notes

- **Only therapists can register** new therapist accounts.
- **Patients cannot register themselves** — therapists create patient accounts from the dashboard.
- Each patient belongs to exactly one therapist; you can only access your own patients.
- Risk alerts are created automatically when a patient submits a measurement or intervention with `q_number = 2` (suicide desire) and `a_number >= 3`.
- All therapist routes require both a valid token **and** the `therapist` role.

### Required headers

```http
Content-Type: application/json
Accept: application/json
Authorization: Bearer {your_token}   # required for protected routes
```

### Demo account (after seeding)

| Field | Value |
|-------|-------|
| Phone | `09120000000` |
| Password | `password` |

Run `php artisan db:seed --class=TherapistSeeder` if the demo account does not exist.

---

## Authentication

### Register therapist

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/auth/register` |
| **Auth** | Not required |

**Request body**

```json
{
  "name": "Dr. Sara Mohammadi",
  "phone": "09123334444",
  "password": "securePassword123"
}
```

| Field | Type | Rules |
|-------|------|-------|
| `name` | string | Required, max 255 characters |
| `phone` | string | Required, unique, max 20 characters |
| `password` | string | Required, must meet Laravel default password rules |

**Success response — `201 Created`**

```json
{
  "user": {
    "id": 1,
    "role": "therapist",
    "name": "Dr. Sara Mohammadi",
    "phone": "09123334444",
    "therapist_id": null,
    "created_at": "2026-06-16T10:00:00.000000Z",
    "updated_at": "2026-06-16T10:00:00.000000Z"
  },
  "token": "1|abc123def456..."
}
```

**Validation error — `422 Unprocessable Entity`**

```json
{
  "message": "The phone has already been taken.",
  "errors": {
    "phone": ["The phone has already been taken."]
  }
}
```

---

### Login

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/auth/login` |
| **Auth** | Not required |

**Request body**

```json
{
  "phone": "09120000000",
  "password": "password"
}
```

**Success response — `200 OK`**

```json
{
  "user": {
    "id": 1,
    "role": "therapist",
    "name": "Demo Therapist",
    "phone": "09120000000",
    "therapist_id": null,
    "created_at": "2026-06-16T10:00:00.000000Z",
    "updated_at": "2026-06-16T10:00:00.000000Z"
  },
  "token": "2|xyz789..."
}
```

---

### Get current user

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/auth/me` |
| **Auth** | Required |

**Success response — `200 OK`**

```json
{
  "data": {
    "id": 1,
    "role": "therapist",
    "name": "Demo Therapist",
    "phone": "09120000000",
    "therapist_id": null,
    "created_at": "2026-06-16T10:00:00.000000Z",
    "updated_at": "2026-06-16T10:00:00.000000Z"
  }
}
```

---

### Logout

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/auth/logout` |
| **Auth** | Required |

**Success response — `200 OK`**

```json
{
  "message": "Logged out successfully."
}
```

---

## Patient Management

All routes below require therapist authentication.

### List patients

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/therapist/patients` |
| **Auth** | Required (therapist) |

**Success response — `200 OK`**

```json
{
  "data": [
    {
      "id": 2,
      "therapist_id": 1,
      "name": "Ali Rezaei",
      "phone": "09121234567",
      "created_at": "2026-06-16T11:00:00.000000Z",
      "updated_at": "2026-06-16T11:00:00.000000Z"
    },
    {
      "id": 3,
      "therapist_id": 1,
      "name": "Maryam Karimi",
      "phone": "09129876543",
      "created_at": "2026-06-15T09:30:00.000000Z",
      "updated_at": "2026-06-15T09:30:00.000000Z"
    }
  ]
}
```

---

### Create patient

Automatically assigns `therapist_id` to the authenticated therapist.

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/therapist/patients` |
| **Auth** | Required (therapist) |

**Request body**

```json
{
  "name": "Ali Rezaei",
  "phone": "09121234567",
  "password": "12345678"
}
```

| Field | Type | Rules |
|-------|------|-------|
| `name` | string | Required, max 255 characters |
| `phone` | string | Required, unique, max 20 characters |
| `password` | string | Required, must meet Laravel default password rules |

**Success response — `201 Created`**

```json
{
  "data": {
    "id": 2,
    "therapist_id": 1,
    "name": "Ali Rezaei",
    "phone": "09121234567",
    "created_at": "2026-06-16T11:00:00.000000Z",
    "updated_at": "2026-06-16T11:00:00.000000Z"
  }
}
```

Share the `phone` and `password` with the patient so they can log in to the mobile app.

---

### Get patient

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/therapist/patients/{patient}` |
| **Auth** | Required (therapist) |

**Example:** `GET /therapist/patients/2`

**Success response — `200 OK`**

```json
{
  "data": {
    "id": 2,
    "therapist_id": 1,
    "name": "Ali Rezaei",
    "phone": "09121234567",
    "created_at": "2026-06-16T11:00:00.000000Z",
    "updated_at": "2026-06-16T11:00:00.000000Z"
  }
}
```

**Error — `404 Not Found`** if the ID does not exist or is not a patient.

**Error — `403 Forbidden`** if the patient belongs to another therapist.

---

### Update patient

Partial updates are supported — send only the fields you want to change.

| | |
|---|---|
| **Method** | `PUT` or `PATCH` |
| **URL** | `/therapist/patients/{patient}` |
| **Auth** | Required (therapist) |

**Request body**

```json
{
  "name": "Ali Rezaei Updated",
  "phone": "09121111111",
  "password": "newPassword123"
}
```

| Field | Type | Rules |
|-------|------|-------|
| `name` | string | Optional (use `sometimes`), max 255 characters |
| `phone` | string | Optional (use `sometimes`), unique except current patient |
| `password` | string | Optional (use `sometimes`), must meet password rules |

**Success response — `200 OK`**

```json
{
  "data": {
    "id": 2,
    "therapist_id": 1,
    "name": "Ali Rezaei Updated",
    "phone": "09121111111",
    "created_at": "2026-06-16T11:00:00.000000Z",
    "updated_at": "2026-06-16T12:30:00.000000Z"
  }
}
```

---

### Delete patient

| | |
|---|---|
| **Method** | `DELETE` |
| **URL** | `/therapist/patients/{patient}` |
| **Auth** | Required (therapist) |

**Success response — `200 OK`**

```json
{
  "message": "Patient deleted successfully."
}
```

Deleting a patient also removes their related records (measurements, interventions, alerts, etc.) via database cascades.

---

## Patient Data (Dashboard Read APIs)

View synced data submitted by a patient. Results are ordered by newest `date` and `time` first.

All endpoints require that `{patient}` belongs to the authenticated therapist.

---

### Patient measurements

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/therapist/patients/{patient}/measurements` |
| **Auth** | Required (therapist) |

**Success response — `200 OK`**

```json
{
  "data": [
    {
      "id": 10,
      "user_id": 2,
      "date": "2026-06-16",
      "time": "08:32",
      "q_number": 2,
      "a_number": 3,
      "created_at": "2026-06-16T08:35:00.000000Z",
      "updated_at": "2026-06-16T08:35:00.000000Z"
    },
    {
      "id": 9,
      "user_id": 2,
      "date": "2026-06-16",
      "time": "08:30",
      "q_number": 0,
      "a_number": 2,
      "created_at": "2026-06-16T08:35:00.000000Z",
      "updated_at": "2026-06-16T08:35:00.000000Z"
    }
  ]
}
```

#### Reference: assessment values

**`q_number` (question)**

| Value | Meaning |
|-------|---------|
| `0` | Burden |
| `1` | Belongingness |
| `2` | Suicide desire |

**`a_number` (answer)**

| Value | Meaning |
|-------|---------|
| `0` | Not at all |
| `1` | Very little |
| `2` | Moderate |
| `3` | High |
| `4` | Very high |

---

### Patient interventions

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/therapist/patients/{patient}/interventions` |
| **Auth** | Required (therapist) |

**Success response — `200 OK`**

```json
{
  "data": [
    {
      "id": 5,
      "user_id": 2,
      "date": "2026-06-16",
      "time": "14:00",
      "q_number": 2,
      "a_number": 4,
      "created_at": "2026-06-16T14:05:00.000000Z",
      "updated_at": "2026-06-16T14:05:00.000000Z"
    }
  ]
}
```

---

### Patient social problems

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/therapist/patients/{patient}/social-problems` |
| **Auth** | Required (therapist) |

**Success response — `200 OK`**

```json
{
  "data": [
    {
      "id": 3,
      "user_id": 2,
      "problem": "Conflict with a coworker",
      "reason": "Miscommunication during a team meeting",
      "solutions": "Talk privately; ask for mediation",
      "evaluations": "Private talk scored highest",
      "bestindex": 0,
      "plan": "Schedule a one-on-one conversation tomorrow",
      "date": "2026-06-16",
      "time": "16:45",
      "created_at": "2026-06-16T16:50:00.000000Z",
      "updated_at": "2026-06-16T16:50:00.000000Z"
    }
  ]
}
```

---

### Patient word games

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/therapist/patients/{patient}/word-games` |
| **Auth** | Required (therapist) |

**Success response — `200 OK`**

```json
{
  "data": [
    {
      "id": 7,
      "user_id": 2,
      "point": 120,
      "date": "2026-06-16",
      "time": "11:20",
      "created_at": "2026-06-16T11:25:00.000000Z",
      "updated_at": "2026-06-16T11:25:00.000000Z"
    }
  ]
}
```

---

### Patient safety plans

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/therapist/patients/{patient}/safety-plans` |
| **Auth** | Required (therapist) |

**Success response — `200 OK`**

```json
{
  "data": [
    {
      "id": 2,
      "user_id": 2,
      "question_one": "What triggers my distress?",
      "question_two": "What warning signs do I notice?",
      "thinking_feelings": "Racing thoughts, feeling hopeless",
      "self_help": "Deep breathing, listening to music",
      "others_help": "Call my sister, text my therapist",
      "close_people_list": "Sister - 09121111111",
      "close_friends_thoughts": "They care about me and want to help",
      "phone_calls": "Crisis line: 123",
      "protected_places": "Living room, park near home",
      "date": "2026-06-16",
      "time": "09:00",
      "created_at": "2026-06-16T09:05:00.000000Z",
      "updated_at": "2026-06-16T09:05:00.000000Z"
    }
  ]
}
```

---

## Risk Alerts

Alerts are generated automatically when a patient syncs a measurement or intervention with:

- `q_number = 2` (suicide desire)
- `a_number >= 3` (high or very high)

| `a_number` | Risk level | Value stored |
|------------|------------|--------------|
| `3` | High | `3` |
| `4` | Critical | `4` |

### List all alerts

Returns alerts for **your patients only**, newest first.

| | |
|---|---|
| **Method** | `GET` |
| **URL** | `/therapist/alerts` |
| **Auth** | Required (therapist) |

**Success response — `200 OK`**

```json
{
  "data": [
    {
      "id": 1,
      "patient": {
        "id": 2,
        "therapist_id": 1,
        "name": "Ali Rezaei",
        "phone": "09121234567",
        "created_at": "2026-06-16T11:00:00.000000Z",
        "updated_at": "2026-06-16T11:00:00.000000Z"
      },
      "source_type": "measurement",
      "source_id": 10,
      "risk_level": 4,
      "reviewed_at": null,
      "created_at": "2026-06-16T14:05:00.000000Z",
      "updated_at": "2026-06-16T14:05:00.000000Z"
    },
    {
      "id": 2,
      "patient": {
        "id": 2,
        "therapist_id": 1,
        "name": "Ali Rezaei",
        "phone": "09121234567",
        "created_at": "2026-06-16T11:00:00.000000Z",
        "updated_at": "2026-06-16T11:00:00.000000Z"
      },
      "source_type": "intervention",
      "source_id": 5,
      "risk_level": 3,
      "reviewed_at": null,
      "created_at": "2026-06-16T08:35:00.000000Z",
      "updated_at": "2026-06-16T08:35:00.000000Z"
    }
  ]
}
```

| Field | Description |
|-------|-------------|
| `source_type` | `"measurement"` or `"intervention"` |
| `source_id` | ID of the record that triggered the alert |
| `risk_level` | `3` = high, `4` = critical |
| `reviewed_at` | `null` until reviewed (reserved for future use) |

---

## Route Summary

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/auth/register` | Register a new therapist account |
| `POST` | `/auth/login` | Login and receive token |
| `GET` | `/auth/me` | Get current user profile |
| `POST` | `/auth/logout` | Revoke current token |
| `GET` | `/therapist/patients` | List your patients |
| `POST` | `/therapist/patients` | Create a new patient |
| `GET` | `/therapist/patients/{patient}` | Get a single patient |
| `PUT/PATCH` | `/therapist/patients/{patient}` | Update a patient |
| `DELETE` | `/therapist/patients/{patient}` | Delete a patient |
| `GET` | `/therapist/patients/{patient}/measurements` | Patient assessment history |
| `GET` | `/therapist/patients/{patient}/interventions` | Patient intervention history |
| `GET` | `/therapist/patients/{patient}/social-problems` | Patient social problem records |
| `GET` | `/therapist/patients/{patient}/word-games` | Patient word game scores |
| `GET` | `/therapist/patients/{patient}/safety-plans` | Patient safety plans |
| `GET` | `/therapist/alerts` | Risk alerts for all your patients |

---

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| `200` | Success |
| `201` | Resource created (register, create patient) |
| `401` | Missing or invalid token |
| `403` | Not a therapist, or patient belongs to another therapist |
| `404` | Patient not found |
| `422` | Validation failed |
| `500` | Server error |

**Forbidden — `403` (non-therapist token on therapist routes)**

```json
{
  "message": "Only therapists can access this resource."
}
```

**Unauthorized — `401`**

```json
{
  "message": "Unauthenticated."
}
```

---

## Typical Therapist Workflow

1. **Register or log in** → store the `token`.
2. **Create patients** via `POST /therapist/patients` and share credentials with each patient.
3. **Monitor alerts** via `GET /therapist/alerts` (check regularly for high/critical risk).
4. **Review patient progress** using the dashboard read endpoints for measurements, interventions, social problems, word games, and safety plans.

### Example cURL — full workflow

```bash
# 1. Login as demo therapist
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"phone":"09120000000","password":"password"}'

# 2. Create a patient (replace TOKEN)
curl -X POST http://localhost:8000/api/therapist/patients \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN" \
  -d '{"name":"Ali Rezaei","phone":"09121234567","password":"12345678"}'

# 3. List patients
curl -X GET http://localhost:8000/api/therapist/patients \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN"

# 4. View risk alerts
curl -X GET http://localhost:8000/api/therapist/alerts \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN"

# 5. View patient measurements (patient id = 2)
curl -X GET http://localhost:8000/api/therapist/patients/2/measurements \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN"
```

---

## Related Documentation

- Patient mobile app sync endpoints: `docs/README-PATIENT.md`
- Patient sync endpoints (`POST /measurements/sync`, etc.) are used by the mobile app, not the therapist dashboard.
