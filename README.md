# Hyper-Local Indigenous News Platform

A production-ready monorepo for citizen journalism in IsiZulu, IsiXhosa, and English.

## Architecture

- **Frontend**: React + TypeScript + Tailwind CSS (PWA)
- **Backend**: Laravel 11 + PostgreSQL + PostGIS
- **AI Service**: Python FastAPI microservice
- **Infrastructure**: Docker Compose

## Core Principles

1. Indigenous-language version is the source of truth
2. AI assists but never auto-publishes
3. Human editorial review required before publication
4. Low-data, offline-first architecture
5. Ward-based geo-fencing
6. Breaking news detection (3+ reports in 30 mins per ward)

## Quick Start

### Prerequisites

- Docker & Docker Compose
- Node.js 18+ (for local development)
- PHP 8.2+ (for local development)
- Python 3.11+ (for local development)

### Setup

```bash
# Clone repository
git clone <repo-url>
cd Hyper-Local-indegenous-news-platform

# Start all services
docker-compose up -d

# Backend setup
cd apps/backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan jwt:secret

# Frontend setup
cd apps/frontend
npm install
npm run build

# AI Service setup
cd apps/ai-service
pip install -r requirements.txt
```

### Access Points

- Frontend: http://localhost:3000
- Backend API: http://localhost:8000/api
- AI Service: http://localhost:8001
- API Docs: http://localhost:8000/api/documentation

## Project Structure

```
/apps
  /frontend     - React PWA application
  /backend      - Laravel API
  /ai-service   - Python FastAPI microservice
/docker         - Docker configurations
```

## Features

### Citizen Reporter
- Submit reports in IsiZulu, IsiXhosa, or English
- Voice recording (max 60 seconds)
- Image upload with compression
- Offline queue support
- Track report status

### Editor
- Review submitted reports
- Verify or dispute content
- Manage translations
- Monitor breaking news alerts

### Admin
- User management
- Ward configuration
- Reputation scoring
- Audit logs

## Development

### Frontend
```bash
cd apps/frontend
npm run dev
```

### Backend
```bash
cd apps/backend
php artisan serve
```

### AI Service
```bash
cd apps/ai-service
uvicorn main:app --reload --port 8001
```

## Testing

```bash
# Backend tests
cd apps/backend
php artisan test

# Frontend tests
cd apps/frontend
npm test
```

## Security

- JWT authentication
- CSRF protection
- Rate limiting
- Input validation
- Media file validation
- Audit logging

## License

Proprietary
