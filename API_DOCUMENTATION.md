# API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication

All protected endpoints require JWT token in Authorization header:
```
Authorization: Bearer {token}
```

---

## Authentication Endpoints

### Register User
**POST** `/auth/register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "ward_id": 1
}
```

**Response:** `201 Created`
```json
{
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "citizen",
      "ward_id": 1,
      "reputation_score": 0
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  },
  "message": "User registered successfully"
}
```

### Login
**POST** `/auth/login`

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:** `200 OK`
```json
{
  "data": {
    "user": { ... },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  }
}
```

### Get Current User
**GET** `/user`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "citizen",
    "ward_id": 1,
    "reputation_score": 50
  }
}
```

### Logout
**POST** `/auth/logout`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "message": "Successfully logged out"
}
```

---

## Ward Endpoints

### List All Wards
**GET** `/wards`

**Response:** `200 OK`
```json
{
  "data": [
    {
      "id": 1,
      "name": "Ward 1 - Durban Central",
      "code": "ETH-W001",
      "municipality": "eThekwini",
      "province": "KwaZulu-Natal"
    }
  ]
}
```

### Get Ward Details
**GET** `/wards/{id}`

**Response:** `200 OK`
```json
{
  "data": {
    "id": 1,
    "name": "Ward 1 - Durban Central",
    "code": "ETH-W001",
    "municipality": "eThekwini",
    "province": "KwaZulu-Natal",
    "reports": [ ... ]
  }
}
```

---

## Report Endpoints

### List Reports
**GET** `/reports`

**Query Parameters:**
- `ward_id` (optional): Filter by ward
- `language` (optional): Filter by language (zu, xh, en)
- `status` (optional): Filter by status (citizen, developing, verified, disputed)
- `page` (optional): Page number for pagination

**Response:** `200 OK`
```json
{
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "ward_id": 1,
      "original_language": "zu",
      "title": "Isibhedlela sidinga usizo",
      "body": "Isibhedlela saseThekwini...",
      "status": "citizen",
      "confirmations_count": 5,
      "disputes_count": 0,
      "created_at": "2024-01-15T10:30:00Z",
      "user": { ... },
      "ward": { ... },
      "media": [ ... ]
    }
  ],
  "current_page": 1,
  "last_page": 5,
  "per_page": 20,
  "total": 100
}
```

### Submit Report
**POST** `/reports`

**Headers:** 
- `Authorization: Bearer {token}`
- `Content-Type: multipart/form-data`

**Form Data:**
- `ward_id` (required): Ward ID
- `original_language` (required): zu, xh, or en
- `title` (required): Report title
- `body` (required): Report body
- `audio` (optional): Audio file (max 10MB)
- `images[]` (optional): Image files (max 5MB each, max 3 images)

**Response:** `201 Created`
```json
{
  "data": {
    "id": 1,
    "title": "Report title",
    "body": "Report body",
    "status": "citizen",
    "media": [
      {
        "id": 1,
        "type": "image",
        "url": "/storage/images/abc123.jpg"
      }
    ]
  },
  "message": "Report submitted successfully"
}
```

### Get Report Details
**GET** `/reports/{id}`

**Response:** `200 OK`
```json
{
  "data": {
    "id": 1,
    "title": "Report title",
    "body": "Report body",
    "status": "citizen",
    "user": { ... },
    "ward": { ... },
    "media": [ ... ]
  }
}
```

### Update Report Status (Editor/Admin Only)
**PATCH** `/reports/{id}/status`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "status": "verified"
}
```

**Response:** `200 OK`
```json
{
  "data": { ... },
  "message": "Report status updated"
}
```

---

## Confirmation Endpoints

### Confirm Report
**POST** `/reports/{reportId}/confirmations`

**Headers:** `Authorization: Bearer {token}`

**Response:** `201 Created`
```json
{
  "data": {
    "id": 1,
    "report_id": 1,
    "user_id": 2
  },
  "message": "Report confirmed"
}
```

### Remove Confirmation
**DELETE** `/reports/{reportId}/confirmations`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "message": "Confirmation removed"
}
```

---

## Dispute Endpoints

### Dispute Report
**POST** `/reports/{reportId}/disputes`

**Headers:** `Authorization: Bearer {token}`

**Request Body:**
```json
{
  "reason": "Information is inaccurate"
}
```

**Response:** `201 Created`
```json
{
  "data": {
    "id": 1,
    "report_id": 1,
    "user_id": 2,
    "reason": "Information is inaccurate"
  },
  "message": "Report disputed"
}
```

### Remove Dispute
**DELETE** `/reports/{reportId}/disputes`

**Headers:** `Authorization: Bearer {token}`

**Response:** `200 OK`
```json
{
  "message": "Dispute removed"
}
```

---

## Error Responses

### 401 Unauthorized
```json
{
  "error": "Unauthenticated"
}
```

### 403 Forbidden
```json
{
  "error": "Unauthorized"
}
```

### 404 Not Found
```json
{
  "error": "Resource not found"
}
```

### 422 Validation Error
```json
{
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### 500 Server Error
```json
{
  "error": "Internal server error"
}
```

---

## Rate Limiting

- 60 requests per minute per IP address
- 1000 requests per hour per authenticated user

## Pagination

All list endpoints support pagination:
- Default: 20 items per page
- Max: 100 items per page
- Use `?page=2` to navigate pages
