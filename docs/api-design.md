# Kampala Gigs API Documentation

## Overview

**Base URL:** `/api`
**Authentication:** Laravel Sanctum personal access tokens
**Token format:** Bearer
**Default request header:** `Accept: application/json`
**JSON request header:** `Content-Type: application/json`

For protected endpoints, include:

```http
Authorization: Bearer YOUR_TOKEN
```

## 1. Authentication

### Register

`POST /api/register`

Creates an account and returns an access token.

**Request body:**

```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "job_seeker"
}
```

Allowed roles:
- `employer`
- `job_seeker`

Admin registration is not permitted through this endpoint.

**Responses:**
- `201` — Account created; user and token returned.
- `422` — Validation errors.

### Login

`POST /api/login`

**Request body:**

```json
{
  "email": "jane@example.com",
  "password": "password123"
}
```

**Responses:**
- `200` — Login successful; user and token returned.
- `422` — Invalid credentials or validation errors.
- `429` — Too many requests.

### Get authenticated user

`GET /api/user`

**Authentication:** Required.

Returns the authenticated user's ID, name, email, and role inside a `data` object.

### Logout

`POST /api/logout`

**Authentication:** Required.

Revokes the current access token.

**Response:** `200` — Logout confirmation.

This endpoint does not revoke every token belonging to the user.

## 2. Public listings

### List approved listings

`GET /api/listings`

Returns approved job listings, with featured listings prioritized.

**Supported query parameters:**

| Parameter | Purpose |
|---|---|
| `search` | Searches listing titles, tags, locations, descriptions, companies, and districts |
| `tag` | Filters by skill or category tag |
| `district` | Filters by district |
| `job_type` | Filters by opportunity type |
| `page` | Selects the pagination page |

The endpoint returns six listings per page.

**Response:** `200` — Paginated `ListingResource` collection.

### View a listing

`GET /api/listings/{id}`

Returns an individual approved listing.

**Responses:**
- `200` — Listing returned.
- `404` — Listing not found or not approved.

### Listing resource fields

The implemented `ListingResource` returns:

```json
{
  "id": 1,
  "title": "Graphic Designer",
  "company": "Example Company",
  "location": "Kampala",
  "district": "Central",
  "job_type": "Full-time",
  "salary_ugx": 500000,
  "whatsapp_number": "256700000000",
  "email": "jobs@example.com",
  "website": "https://example.com",
  "tags": "Design, Photoshop",
  "description": "Example job description.",
  "logo": null,
  "featured": false
}
```

Values above are illustrative. Nullable fields may be `null`.

## 3. Job seeker endpoints

**Authentication:** Required.
**Role:** `job_seeker`.

### List my applications

`GET /api/applications`

Returns the authenticated job seeker's applications, including their associated listing information.

Results are paginated ten per page.

**Response:** `200` — Paginated application resource collection.

### Submit an application

`POST /api/applications`

**Request body:**

```json
{
  "listing_id": 1,
  "cover_letter": "I am interested in this opportunity and believe my experience is suitable for the position."
}
```

Validation:
- `listing_id` is required and must reference an existing listing.
- `cover_letter` is required.
- Cover letter length: 30–5000 characters.
- The listing must be approved.
- A job seeker cannot apply twice to the same listing.

**Responses:**
- `201` — Application submitted.
- `404` — Listing not found or not approved.
- `409` — Duplicate application.
- `422` — Validation errors.

### View an application

`GET /api/applications/{id}`

Returns an application belonging to the authenticated job seeker.

**Responses:**
- `200` — Application returned.
- `404` — Application not found or does not belong to the authenticated user.

### Job application resource fields

The resource includes:
- `id`
- `listing_id`
- `status`
- `cover_letter`
- `created_at`
- `listing` — included when the listing relationship is loaded.

## 4. Employer endpoints

**Authentication:** Required.
**Role:** `employer`.

These endpoints allow employers to review applications submitted to their own listings.

### List applications for my listings

`GET /api/employer/applications`

Returns applications associated with listings owned by the authenticated employer.

The response includes:
- Application ID
- Application status
- Cover letter
- Applicant ID, name, and email
- Listing ID, title, and company

Results are paginated ten per page.

**Response:** `200`.

### View an application

`GET /api/employer/applications/{id}`

Returns an application associated with one of the authenticated employer's listings.

**Responses:**
- `200` — Application returned.
- `404` — Application not found or not associated with the employer's listings.

### Update application status

`PATCH /api/employer/applications/{id}/status`

**Request body:**

```json
{
  "status": "shortlisted"
}
```

Allowed statuses:
- `pending`
- `shortlisted`
- `accepted`
- `rejected`

**Responses:**
- `200` — Application status updated.
- `404` — Application not found or not associated with the employer's listings.
- `422` — Invalid status or validation errors.

**Ownership protection:** Employers can only retrieve and update applications associated with their own listings.

## 5. Administrator endpoints

**Authentication:** Required.
**Role:** `admin`.

Administrator routes use both Sanctum authentication middleware and administrator-role middleware.

### List pending listings

`GET /api/admin/listings/pending`

Returns pending listings for moderation.

Results are paginated ten per page.

**Response:** `200` — Paginated listing resource collection.

### Approve a listing

`PATCH /api/admin/listings/{id}/approve`

Approves a pending listing.

**Response:** `200` — Confirmation message and updated listing resource.

### Reject a listing

`PATCH /api/admin/listings/{id}/reject`

Rejects a pending listing.

**Response:** `200` — Confirmation message and updated listing resource.

Both moderation actions operate on pending listings.

## 6. Flutterwave webhook

`POST /api/flutterwave/webhook`

Receives webhook requests through the Flutterwave webhook controller.

This endpoint is separate from the authenticated user API routes.

Webhook verification and payment-processing behavior are handled by the webhook controller.

## 7. HTTP response codes

| Status | Meaning |
|---|---|
| `200` | Request successful |
| `201` | Resource created |
| `401` | Authentication required or missing |
| `403` | Authenticated user lacks permission |
| `404` | Resource not found or inaccessible |
| `409` | Duplicate application conflict |
| `422` | Validation failure |
| `429` | Request rate limit exceeded |

Validation responses use Laravel's JSON validation error format when the request expects JSON.

## 8. Rate limiting

The registration and login endpoints each use a route-level throttle of **5 requests per minute**.

This documentation does not specify a general 60-requests-per-minute limit for every API endpoint.

## 9. Example API workflows

### Job seeker workflow

1. Register using `POST /api/register` with role `job_seeker`.
2. Save the returned Bearer token.
3. Browse approved listings using `GET /api/listings`.
4. Submit an application using `POST /api/applications`.
5. View applications using `GET /api/applications`.

### Employer workflow

1. Register using `POST /api/register` with role `employer`.
2. Save the returned Bearer token.
3. Use the employer application endpoints to review applications associated with the employer's listings.
4. View an application using `GET /api/employer/applications/{id}`.
5. Update its status using `PATCH /api/employer/applications/{id}/status`.

### Administrator workflow

1. Authenticate with an administrator account.
2. Use the Bearer token for protected administrator requests.
3. Retrieve pending listings using `GET /api/admin/listings/pending`.
4. Approve or reject a pending listing using the corresponding PATCH endpoint.

---

## Implementation scope

The API currently provides authentication, public listing access, job seeker applications, employer application management, administrator listing moderation, and a Flutterwave webhook endpoint.

Employer listing creation, editing, deletion, and management endpoints are not currently exposed through this API. The API provides integration groundwork; it does not, by itself, constitute a completed mobile application or separate API frontend.