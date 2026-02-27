# Indigenous News Platform - Backend API

Laravel 11 API with PostgreSQL and PostGIS support.

## Features

- JWT Authentication
- Role-based access control (Citizen, Editor, Admin)
- Ward-based geo-fencing
- Breaking news detection (3+ reports in 30 mins)
- Report submission with media upload
- Confirmation and dispute system
- Reputation scoring
- Audit logging
- AI service integration

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Database Schema

### Users
- id, name, email, password, role, ward_id, reputation_score

### Wards
- id, name, code, municipality, province, geometry (PostGIS)

### Reports
- id, user_id, ward_id, original_language, title, body, status, ai_tags, neutrality_score

### ReportMedia
- id, report_id, type, url, thumbnail_url, duration

### Confirmations
- id, report_id, user_id

### Disputes
- id, report_id, user_id, reason

### AuditLogs
- id, user_id, action, model_type, model_id, changes, ip_address

## API Endpoints

### Authentication
- POST /api/auth/register
- POST /api/auth/login
- POST /api/auth/logout
- GET /api/user

### Wards
- GET /api/wards
- GET /api/wards/{id}

### Reports
- GET /api/reports
- POST /api/reports
- GET /api/reports/{id}
- PATCH /api/reports/{id}/status (Editor/Admin only)

### Confirmations
- POST /api/reports/{reportId}/confirmations
- DELETE /api/reports/{reportId}/confirmations

### Disputes
- POST /api/reports/{reportId}/disputes
- DELETE /api/reports/{reportId}/disputes

## Seeded Users

**Admin:**
- Email: admin@indigenousnews.co.za
- Password: admin123

**Editors:**
- thandi.editor@indigenousnews.co.za / password123
- sipho.editor@indigenousnews.co.za / password123
- nomsa.editor@indigenousnews.co.za / password123

**Citizens:**
- zanele@example.com / password123
- bongani@example.com / password123

## Testing

```bash
php artisan test
```

## Security Features

- JWT token authentication
- CSRF protection
- Rate limiting
- Input validation
- File upload validation (max 10MB audio, 5MB images)
- Audit logging for all mutations
- Role-based authorization

## Breaking News Detection

The system automatically detects breaking news when:
- 3 or more reports are submitted in the same ward
- Within a 30-minute window
- Logs alert for notification system integration
