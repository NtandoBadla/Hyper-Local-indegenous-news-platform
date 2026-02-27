# Architecture & Deployment Guide

## System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                     CLIENT LAYER                             │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  React PWA (TypeScript + Tailwind)                   │   │
│  │  - Multi-language UI (zu, xh, en)                    │   │
│  │  - Offline-first with IndexedDB                      │   │
│  │  - Service Worker for caching                        │   │
│  │  - Voice recording & image upload                    │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                            ↓ HTTPS
┌─────────────────────────────────────────────────────────────┐
│                     API LAYER                                │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Laravel 11 API                                      │   │
│  │  - JWT Authentication                                │   │
│  │  - Role-based access control                         │   │
│  │  - Breaking news detection                           │   │
│  │  - Media upload handling                             │   │
│  │  - Audit logging                                     │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                   AI SERVICE LAYER                           │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  Python FastAPI Microservice                         │   │
│  │  - Audio transcription (Whisper)                     │   │
│  │  - Content classification                            │   │
│  │  - Neutrality checking                               │   │
│  │  - Hate speech detection                             │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                   DATA LAYER                                 │
│  ┌─────────────────┐  ┌─────────────────┐                   │
│  │  PostgreSQL     │  │  Redis          │                   │
│  │  + PostGIS      │  │  (Cache/Queue)  │                   │
│  └─────────────────┘  └─────────────────┘                   │
└─────────────────────────────────────────────────────────────┘
```

## Core Principles Implementation

### 1. Indigenous Language as Source of Truth
- `original_language` field stored in database
- All translations reference the original
- AI never modifies original content

### 2. No Auto-Publishing
- All reports start with `status: 'citizen'`
- Editor review required to change status
- AI provides suggestions only, never publishes

### 3. Human Editorial Review
- Editor role with special permissions
- Status workflow: citizen → developing → verified/disputed
- Audit logs track all status changes

### 4. Low-Data, Offline-First
- IndexedDB for offline queue
- Service Worker for asset caching
- WebP image compression
- Audio compression before upload

### 5. Ward-Based Geo-Fencing
- PostGIS for spatial queries
- Reports tied to specific wards
- Breaking news detection per ward

### 6. Breaking News Detection
- Monitors reports per ward
- Triggers alert when ≥3 reports in 30 minutes
- Logged for notification system integration

## Database Schema

### Users Table
```sql
- id (PK)
- name
- email (unique)
- password (hashed)
- role (enum: citizen, editor, admin)
- ward_id (FK)
- reputation_score (integer)
- timestamps
```

### Wards Table
```sql
- id (PK)
- name
- code (unique)
- municipality
- province
- geometry (PostGIS POLYGON)
- timestamps
```

### Reports Table
```sql
- id (PK)
- user_id (FK)
- ward_id (FK)
- original_language (enum: zu, xh, en)
- title
- body (text)
- status (enum: citizen, developing, verified, disputed)
- ai_tags (json)
- neutrality_score (decimal)
- timestamps
- indexes: (ward_id, created_at), (status, created_at)
```

### ReportMedia Table
```sql
- id (PK)
- report_id (FK)
- type (enum: image, audio)
- url
- thumbnail_url
- duration (for audio)
- timestamps
```

### Confirmations Table
```sql
- id (PK)
- report_id (FK)
- user_id (FK)
- timestamps
- unique: (report_id, user_id)
```

### Disputes Table
```sql
- id (PK)
- report_id (FK)
- user_id (FK)
- reason (text)
- timestamps
- unique: (report_id, user_id)
```

### AuditLogs Table
```sql
- id (PK)
- user_id (FK)
- action
- model_type
- model_id
- changes (json)
- ip_address
- timestamps
- indexes: (model_type, model_id), (created_at)
```

## Deployment

### Development Environment

```bash
# Start all services
docker-compose up -d

# Backend setup
cd apps/backend
composer install
php artisan migrate --seed

# Frontend setup
cd apps/frontend
npm install
npm start

# AI Service setup
cd apps/ai-service
pip install -r requirements.txt
uvicorn main:app --reload
```

### Production Deployment

#### Prerequisites
- Ubuntu 20.04+ or similar Linux distribution
- Docker & Docker Compose
- SSL certificate (Let's Encrypt recommended)
- Domain name

#### Steps

1. **Clone Repository**
```bash
git clone <repo-url>
cd Hyper-Local-indegenous-news-platform
```

2. **Configure Environment**
```bash
# Backend
cp apps/backend/.env.example apps/backend/.env
# Edit .env with production values

# Frontend
cp apps/frontend/.env.example apps/frontend/.env
# Set REACT_APP_API_URL to production API URL
```

3. **Build and Start Services**
```bash
docker-compose -f docker-compose.prod.yml up -d
```

4. **Initialize Database**
```bash
docker exec indigenous_news_backend php artisan migrate --seed
docker exec indigenous_news_backend php artisan storage:link
```

5. **Configure Nginx Reverse Proxy**
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com;

    ssl_certificate /etc/letsencrypt/live/yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/yourdomain.com/privkey.pem;

    location / {
        proxy_pass http://localhost:3000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }

    location /api {
        proxy_pass http://localhost:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

6. **Setup Monitoring**
- Configure log rotation
- Setup application monitoring (e.g., Sentry)
- Configure database backups
- Setup uptime monitoring

## Security Checklist

- [ ] Change all default passwords
- [ ] Generate new JWT secret
- [ ] Configure CORS properly
- [ ] Enable rate limiting
- [ ] Setup SSL/TLS certificates
- [ ] Configure firewall rules
- [ ] Enable database encryption at rest
- [ ] Setup regular backups
- [ ] Configure audit logging
- [ ] Implement CSP headers
- [ ] Enable HSTS
- [ ] Setup intrusion detection

## Performance Optimization

### Frontend
- Enable Gzip compression
- Use CDN for static assets
- Implement lazy loading
- Optimize images (WebP format)
- Enable service worker caching

### Backend
- Enable Redis caching
- Configure database connection pooling
- Optimize database queries with indexes
- Enable OPcache for PHP
- Configure queue workers for async tasks

### Database
- Regular VACUUM operations
- Optimize PostGIS queries
- Configure appropriate indexes
- Setup read replicas for scaling

## Monitoring & Logging

### Application Logs
- Laravel logs: `apps/backend/storage/logs/`
- AI service logs: stdout/stderr
- Frontend errors: Browser console + Sentry

### Metrics to Monitor
- API response times
- Database query performance
- Breaking news alerts triggered
- User registration rate
- Report submission rate
- Media upload success rate
- AI service response times

### Alerts
- High error rate (>5% of requests)
- Database connection failures
- Disk space low (<10% free)
- High memory usage (>90%)
- Breaking news detected

## Backup Strategy

### Daily Backups
- Database full backup
- Media files incremental backup
- Configuration files

### Weekly Backups
- Full system backup
- Audit logs archive

### Retention Policy
- Daily backups: 7 days
- Weekly backups: 4 weeks
- Monthly backups: 12 months

## Scaling Considerations

### Horizontal Scaling
- Load balancer for API servers
- Database read replicas
- Redis cluster for caching
- CDN for media files

### Vertical Scaling
- Increase server resources as needed
- Optimize database configuration
- Tune PHP-FPM workers

## Support & Maintenance

### Regular Tasks
- Weekly: Review audit logs
- Weekly: Check breaking news patterns
- Monthly: Database optimization
- Monthly: Security updates
- Quarterly: Performance review
- Quarterly: User feedback analysis

### Emergency Procedures
- Database restore procedure
- Service rollback procedure
- Incident response plan
- Communication protocol
