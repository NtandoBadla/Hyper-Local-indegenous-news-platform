# Project Summary

## Hyper-Local Indigenous News Platform

A production-ready monorepo for citizen journalism in IsiZulu, IsiXhosa, and English.

---

## 📁 Project Structure

```
Hyper-Local-indegenous-news-platform/
├── apps/
│   ├── frontend/              # React + TypeScript + Tailwind PWA
│   │   ├── src/
│   │   │   ├── components/    # React components
│   │   │   ├── contexts/      # Auth & Language contexts
│   │   │   ├── services/      # API & IndexedDB services
│   │   │   ├── types/         # TypeScript definitions
│   │   │   └── utils/         # Utility functions
│   │   ├── public/            # Static assets
│   │   └── package.json
│   │
│   ├── backend/               # Laravel 11 API
│   │   ├── app/
│   │   │   ├── Models/        # Eloquent models
│   │   │   ├── Http/
│   │   │   │   ├── Controllers/
│   │   │   │   └── Middleware/
│   │   ├── database/
│   │   │   ├── migrations/    # Database schema
│   │   │   └── seeders/       # Sample data
│   │   ├── routes/
│   │   │   └── api.php        # API routes
│   │   ├── tests/             # PHPUnit tests
│   │   └── composer.json
│   │
│   └── ai-service/            # Python FastAPI microservice
│       ├── main.py            # FastAPI application
│       ├── requirements.txt   # Python dependencies
│       └── test_main.py       # Pytest tests
│
├── docker/                    # Docker configurations
│   ├── backend/
│   ├── frontend/
│   └── ai-service/
│
├── docker-compose.yml         # Service orchestration
├── README.md                  # Main documentation
├── API_DOCUMENTATION.md       # API reference
├── ARCHITECTURE.md            # System architecture
├── CONTRIBUTING.md            # Contribution guidelines
├── setup.sh                   # Unix setup script
└── setup.bat                  # Windows setup script
```

---

## ✨ Key Features Implemented

### Frontend (React PWA)
✅ Multi-language support (IsiZulu, IsiXhosa, English)
✅ Ward-based filtering
✅ Report submission form with validation
✅ Voice recording (max 60 seconds)
✅ Image upload (max 3 images)
✅ Offline queue with IndexedDB
✅ Service worker for PWA
✅ JWT authentication
✅ Status badges (Citizen, Developing, Verified, Disputed)
✅ Responsive design with Tailwind CSS

### Backend (Laravel 11)
✅ JWT authentication with role-based access
✅ User roles: Citizen, Editor, Admin
✅ PostgreSQL with PostGIS support
✅ Ward-based geo-fencing
✅ Report CRUD operations
✅ Media upload handling (audio & images)
✅ Breaking news detection (3+ reports in 30 mins)
✅ Confirmation & dispute system
✅ Reputation scoring
✅ Audit logging middleware
✅ AI service integration
✅ Database migrations & seeders

### AI Service (Python FastAPI)
✅ Audio transcription endpoint (Whisper placeholder)
✅ Content classification
✅ Neutrality checking
✅ Hate speech detection
✅ Keyword extraction
✅ Category tagging
✅ RESTful API with OpenAPI docs

### Infrastructure
✅ Docker Compose orchestration
✅ PostgreSQL with PostGIS
✅ Redis for caching/queues
✅ Nginx reverse proxy
✅ Multi-stage Docker builds

---

## 🎯 Core Principles Adherence

| Principle | Implementation |
|-----------|----------------|
| **Indigenous language as source of truth** | `original_language` field stored; translations reference original |
| **AI assists, never publishes** | All reports start as 'citizen' status; editor approval required |
| **Human editorial review** | Status workflow with editor role; audit logs for accountability |
| **Low-data, offline-first** | IndexedDB queue; service worker; WebP compression |
| **Ward-based geo-fencing** | PostGIS geometry; ward_id foreign keys; spatial queries |
| **Breaking news detection** | Monitors 3+ reports per ward in 30-minute window |

---

## 🗄️ Database Schema

### Core Tables
- **users**: Authentication, roles, reputation
- **wards**: Geographic boundaries (PostGIS)
- **reports**: News submissions with status workflow
- **report_media**: Audio and image attachments
- **confirmations**: Community verification
- **disputes**: Content challenges
- **audit_logs**: Complete activity tracking

### Relationships
- User → Reports (1:N)
- Ward → Reports (1:N)
- Report → Media (1:N)
- Report → Confirmations (1:N)
- Report → Disputes (1:N)

---

## 🔐 Security Features

✅ JWT token authentication
✅ Password hashing (bcrypt)
✅ CSRF protection
✅ Input validation
✅ File upload validation
✅ Rate limiting
✅ SQL injection prevention (Eloquent ORM)
✅ XSS protection
✅ Audit logging
✅ Role-based authorization

---

## 📊 API Endpoints

### Authentication
- POST `/api/auth/register`
- POST `/api/auth/login`
- POST `/api/auth/logout`
- GET `/api/user`

### Wards
- GET `/api/wards`
- GET `/api/wards/{id}`

### Reports
- GET `/api/reports` (with filters)
- POST `/api/reports`
- GET `/api/reports/{id}`
- PATCH `/api/reports/{id}/status` (Editor/Admin)

### Confirmations
- POST `/api/reports/{id}/confirmations`
- DELETE `/api/reports/{id}/confirmations`

### Disputes
- POST `/api/reports/{id}/disputes`
- DELETE `/api/reports/{id}/disputes`

---

## 🧪 Testing

### Backend Tests
- Authentication flow
- Report submission
- Breaking news detection
- Authorization checks
- Media upload validation

### Frontend Tests
- Component rendering
- Form validation
- Offline queue
- Authentication flow

### AI Service Tests
- Transcription endpoint
- Classification accuracy
- Neutrality scoring
- Hate speech detection

---

## 🚀 Quick Start

### Using Docker (Recommended)
```bash
# Windows
setup.bat

# Unix/Linux/Mac
chmod +x setup.sh
./setup.sh
```

### Manual Setup
```bash
# Start services
docker-compose up -d

# Backend
cd apps/backend
composer install
php artisan migrate --seed

# Frontend
cd apps/frontend
npm install
npm start

# AI Service
cd apps/ai-service
pip install -r requirements.txt
uvicorn main:app --reload
```

---

## 👥 Seeded Users

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@indigenousnews.co.za | admin123 |
| Editor | thandi.editor@indigenousnews.co.za | password123 |
| Editor | sipho.editor@indigenousnews.co.za | password123 |
| Editor | nomsa.editor@indigenousnews.co.za | password123 |
| Citizen | zanele@example.com | password123 |
| Citizen | bongani@example.com | password123 |

---

## 📈 Scalability Considerations

- Horizontal scaling with load balancers
- Database read replicas
- Redis cluster for caching
- CDN for media files
- Queue workers for async tasks
- Microservice architecture

---

## 🔄 Status Workflow

```
Citizen Report → Developing → Verified
                           ↘ Disputed
```

Only editors and admins can change status.

---

## 📱 PWA Features

- Installable on mobile devices
- Offline functionality
- Push notifications (ready for implementation)
- Background sync
- App-like experience

---

## 🌍 Language Support

- **IsiZulu (zu)**: Primary indigenous language
- **IsiXhosa (xh)**: Primary indigenous language
- **English (en)**: Bridge language

All UI elements translated. Content stored in original language.

---

## 📝 Documentation

- `README.md`: Project overview and setup
- `API_DOCUMENTATION.md`: Complete API reference
- `ARCHITECTURE.md`: System design and deployment
- `CONTRIBUTING.md`: Development guidelines
- `apps/backend/README.md`: Backend-specific docs
- `apps/frontend/README.md`: Frontend-specific docs
- `apps/ai-service/README.md`: AI service docs

---

## 🎓 Technologies Used

### Frontend
- React 18
- TypeScript
- Tailwind CSS
- React Router
- Axios
- IndexedDB (idb)
- Service Workers

### Backend
- Laravel 11
- PHP 8.2
- PostgreSQL 15
- PostGIS
- JWT Auth
- Redis

### AI Service
- Python 3.11
- FastAPI
- Pydantic
- Uvicorn

### Infrastructure
- Docker
- Docker Compose
- Nginx
- Git

---

## 🔮 Future Enhancements

- [ ] Integrate actual Whisper model for transcription
- [ ] Add push notifications
- [ ] Implement real-time updates (WebSockets)
- [ ] Add translation service
- [ ] Implement advanced analytics
- [ ] Add mobile apps (React Native)
- [ ] Integrate SMS gateway for feature phones
- [ ] Add moderation dashboard
- [ ] Implement content recommendations
- [ ] Add export functionality

---

## 📄 License

Proprietary - All rights reserved

---

## 🤝 Support

For issues, questions, or contributions:
1. Check existing documentation
2. Search closed issues
3. Open a new issue with details
4. Follow contribution guidelines

---

**Built with ❤️ for indigenous communities**
