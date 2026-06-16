# Patient Mobile App — API Documentation

This document describes the REST API endpoints available to **patients** in the Eltiam crisis intervention application.

---

## Overview

| Item | Detail |
|------|--------|
| Base URL | `http://localhost:8000/api` (adjust for your environment) |
| Format | JSON only |
| Authentication | Laravel Sanctum (Bearer token) |
| Role | `patient` |

### Important notes

- **Patients cannot self-register.** Your therapist creates your account and provides your phone number and password.
- After login, store the returned `token` securely and send it on every authenticated request.
- The app is **offline-first**: save records locally, then batch-sync them when connectivity is restored.
- Sync endpoints **ignore any `user_id` in the payload** — records are always linked to the authenticated patient.
- All sync requests must wrap records in a top-level `data` array.

### Required headers

```http
Content-Type: application/json
Accept: application/json
Authorization: Bearer {your_token}   # required for protected routes
```

---

## Authentication

### Login

Obtain an API token using the credentials provided by your therapist.

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/auth/login` |
| **Auth** | Not required |

**Request body**

```json
{
  "phone": "09121234567",
  "password": "12345678"
}
```

| Field | Type | Rules |
|-------|------|-------|
| `phone` | string | Required, max 20 characters |
| `password` | string | Required |

**Success response — `200 OK`**

```json
{
  "user": {
    "id": 2,
    "role": "patient",
    "name": "Ali Rezaei",
    "phone": "09121234567",
    "therapist_id": 1,
    "created_at": "2026-06-16T10:00:00.000000Z",
    "updated_at": "2026-06-16T10:00:00.000000Z"
  },
  "token": "1|abc123def456..."
}
```

**Error response — `422 Unprocessable Entity` (invalid credentials)**

```json
{
  "message": "The provided credentials are incorrect.",
  "errors": {
    "phone": ["The provided credentials are incorrect."]
  }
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
    "id": 2,
    "role": "patient",
    "name": "Ali Rezaei",
    "phone": "09121234567",
    "therapist_id": 1,
    "created_at": "2026-06-16T10:00:00.000000Z",
    "updated_at": "2026-06-16T10:00:00.000000Z"
  }
}
```

---

### Logout

Revokes the current access token.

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

## Offline Sync Endpoints

All sync endpoints follow the same pattern:

- Send a batch of locally stored records inside `data`.
- The server inserts all records in a single database transaction.
- Returns the number of successfully inserted records.
- Any `user_id` field in your local payload is **ignored**.

**Common success response — `200 OK`**

```json
{
  "success": true,
  "inserted": 15
}
```

**Common validation error — `422 Unprocessable Entity`**

```json
{
  "message": "The data field is required.",
  "errors": {
    "data": ["The data field is required."]
  }
}
```

---

### Sync measurements

Daily assessment answers (burden, belongingness, suicide desire).

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/measurements/sync` |
| **Auth** | Required |

**Request body**

```json
{
  "data": [
    {
      "date": "2026-06-16",
      "time": "08:30",
      "q_number": 0,
      "a_number": 2
    },
    {
      "date": "2026-06-16",
      "time": "08:31",
      "q_number": 1,
      "a_number": 1
    },
    {
      "date": "2026-06-16",
      "time": "08:32",
      "q_number": 2,
      "a_number": 3
    }
  ]
}
```

| Field | Type | Rules |
|-------|------|-------|
| `data` | array | Required, min 1 item |
| `data.*.date` | string | Required, valid date (`YYYY-MM-DD`) |
| `data.*.time` | string | Required, max 20 characters |
| `data.*.q_number` | integer | Required, `0`, `1`, or `2` |
| `data.*.a_number` | integer | Required, `0`–`4` |

#### Question numbers (`q_number`)

| Value | Meaning |
|-------|---------|
| `0` | Burden |
| `1` | Belongingness |
| `2` | Suicide desire |

#### Answer numbers (`a_number`)

| Value | Meaning |
|-------|---------|
| `0` | Not at all |
| `1` | Very little |
| `2` | Moderate |
| `3` | High |
| `4` | Very high |

> **Risk alert:** When `q_number = 2` and `a_number >= 3`, the server automatically creates a risk alert for your therapist. You do not need to call a separate endpoint.

---

### Sync interventions

Same structure and validation as measurements.

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/interventions/sync` |
| **Auth** | Required |

**Request body**

```json
{
  "data": [
    {
      "date": "2026-06-16",
      "time": "14:00",
      "q_number": 2,
      "a_number": 4
    }
  ]
}
```

| Field | Type | Rules |
|-------|------|-------|
| `data.*.date` | string | Required, valid date |
| `data.*.time` | string | Required, max 20 characters |
| `data.*.q_number` | integer | Required, `0`, `1`, or `2` |
| `data.*.a_number` | integer | Required, `0`–`4` |

---

### Sync social problems

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/social-problems/sync` |
| **Auth** | Required |

**Request body**

```json
{
  "data": [
    {
      "problem": "Conflict with a coworker",
      "reason": "Miscommunication during a team meeting",
      "solutions": "Talk privately; ask for mediation",
      "evaluations": "Private talk scored highest",
      "bestindex": 0,
      "plan": "Schedule a one-on-one conversation tomorrow",
      "date": "2026-06-16",
      "time": "16:45"
    }
  ]
}
```

| Field | Type | Rules |
|-------|------|-------|
| `data.*.problem` | string | Required |
| `data.*.reason` | string | Optional |
| `data.*.solutions` | string | Optional |
| `data.*.evaluations` | string | Optional |
| `data.*.bestindex` | integer | Optional |
| `data.*.plan` | string | Optional |
| `data.*.date` | string | Required, valid date |
| `data.*.time` | string | Required, max 20 characters |

---

### Sync word games

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/word-games/sync` |
| **Auth** | Required |

**Request body**

```json
{
  "data": [
    {
      "point": 120,
      "date": "2026-06-16",
      "time": "11:20"
    },
    {
      "point": 85,
      "date": "2026-06-15",
      "time": "19:00"
    }
  ]
}
```

| Field | Type | Rules |
|-------|------|-------|
| `data.*.point` | integer | Required |
| `data.*.date` | string | Required, valid date |
| `data.*.time` | string | Required, max 20 characters |

---

### Sync safety plans

| | |
|---|---|
| **Method** | `POST` |
| **URL** | `/safety-plans/sync` |
| **Auth** | Required |

**Request body**

```json
{
  "data": [
    {
      "question_one": "What triggers my distress?",
      "question_two": "What warning signs do I notice?",
      "thinking_feelings": "Racing thoughts, feeling hopeless",
      "self_help": "Deep breathing, listening to music",
      "others_help": "Call my sister, text my therapist",
      "close_people_list": "Sister - 09121111111, Friend - 09122222222",
      "close_friends_thoughts": "They care about me and want to help",
      "phone_calls": "Crisis line: 123",
      "protected_places": "Living room, park near home",
      "date": "2026-06-16",
      "time": "09:00"
    }
  ]
}
```

| Field | Type | Rules |
|-------|------|-------|
| `data.*.question_one` | string | Optional |
| `data.*.question_two` | string | Optional |
| `data.*.thinking_feelings` | string | Optional |
| `data.*.self_help` | string | Optional |
| `data.*.others_help` | string | Optional |
| `data.*.close_people_list` | string | Optional |
| `data.*.close_friends_thoughts` | string | Optional |
| `data.*.phone_calls` | string | Optional |
| `data.*.protected_places` | string | Optional |
| `data.*.date` | string | Required, valid date |
| `data.*.time` | string | Required, max 20 characters |

---

## Route Summary

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `POST` | `/auth/login` | No | Login and receive token |
| `GET` | `/auth/me` | Yes | Get current user profile |
| `POST` | `/auth/logout` | Yes | Revoke current token |
| `POST` | `/measurements/sync` | Yes | Batch sync daily assessments |
| `POST` | `/interventions/sync` | Yes | Batch sync interventions |
| `POST` | `/social-problems/sync` | Yes | Batch sync social problem records |
| `POST` | `/word-games/sync` | Yes | Batch sync word game scores |
| `POST` | `/safety-plans/sync` | Yes | Batch sync safety plans |

---

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| `200` | Success |
| `401` | Missing or invalid token |
| `403` | Authenticated but not allowed (should not occur for patient routes) |
| `422` | Validation failed |
| `500` | Server error |

**Unauthorized — `401`**

```json
{
  "message": "Unauthenticated."
}
```

---

## Recommended Offline Sync Flow

1. Store all patient activity locally (SQLite, AsyncStorage, etc.) while offline.
2. When the device is online, authenticate (or reuse a stored token).
3. Group unsynced records by type (measurements, interventions, etc.).
4. POST each group to the matching `/sync` endpoint.
5. On `{ "success": true, "inserted": N }`, mark those local records as synced.
6. If validation fails (`422`), fix the local data and retry.
7. If the token is expired or invalid (`401`), prompt the patient to log in again.

### Example cURL — login then sync measurements

```bash
# 1. Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"phone":"09121234567","password":"12345678"}'

# 2. Sync (replace TOKEN with value from login response)
curl -X POST http://localhost:8000/api/measurements/sync \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN" \
  -d '{
    "data": [
      {"date":"2026-06-16","time":"08:30","q_number":0,"a_number":1},
      {"date":"2026-06-16","time":"08:31","q_number":2,"a_number":3}
    ]
  }'
```

---

## Endpoints patients cannot access

The following routes are **therapist-only** and will return `403 Forbidden` for patient tokens:

- `POST /auth/register`
- `GET|POST|PUT|DELETE /therapist/patients`
- `GET /therapist/patients/{id}/measurements|interventions|social-problems|word-games|safety-plans`
- `GET /therapist/alerts`

See `docs/README-THERAPIST.md` for therapist API documentation.
