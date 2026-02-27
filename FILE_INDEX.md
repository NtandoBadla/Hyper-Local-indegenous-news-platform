# 📑 PROJECT FILE INDEX

Complete reference guide for all files in the Hyper-Local Indigenous News Platform.

---

## 📁 ROOT LEVEL FILES

| File | Purpose | Type |
|------|---------|------|
| `README.md` | Main project documentation and setup guide | Documentation |
| `docker-compose.yml` | Orchestrates all services (frontend, backend, AI, DB) | Configuration |
| `.gitignore` | Specifies files to exclude from version control | Configuration |
| `API_DOCUMENTATION.md` | Complete API endpoint reference with examples | Documentation |
| `ARCHITECTURE.md` | System architecture, deployment, and scaling guide | Documentation |
| `CONTRIBUTING.md` | Guidelines for contributing to the project | Documentation |
| `PROJECT_SUMMARY.md` | High-level project overview and features | Documentation |
| `PRODUCTION_CHECKLIST.md` | Pre-launch checklist for production deployment | Documentation |
| `DELIVERY_SUMMARY.md` | Summary of what has been delivered | Documentation |
| `BANNER.txt` | ASCII art project banner | Visual |
| `setup.sh` | Automated setup script for Unix/Linux/Mac | Script |
| `setup.bat` | Automated setup script for Windows | Script |

---

## 📱 FRONTEND (apps/frontend/)

### Configuration Files
| File | Purpose |
|------|---------|
| `package.json` | NPM dependencies and scripts |
| `tsconfig.json` | TypeScript compiler configuration |
| `tailwind.config.js` | Tailwind CSS customization |
| `postcss.config.js` | PostCSS configuration for Tailwind |
| `README.md` | Frontend-specific documentation |

### Public Assets
| File | Purpose |
|------|---------|
| `public/index.html` | HTML entry point for React app |
| `public/manifest.json` | PWA manifest for installability |

### Source Code - Entry Points
| File | Purpose |
|------|---------|
| `src/index.tsx` | React application entry point |
| `src/App.tsx` | Main application component with routing |
| `src/index.css` | Global styles with Tailwind imports |
| `src/serviceWorkerRegistration.ts` | PWA service worker registration |

### Source Code - Types
| File | Purpose |
|------|---------|
| `src/types/index.ts` | TypeScript type definitions for the entire app |

### Source Code - Services
| File | Purpose |
|------|---------|
| `src/services/api.ts` | Axios HTTP client with JWT interceptors |
| `src/services/db.ts` | IndexedDB service for offline queue |

### Source Code - Contexts
| File | Purpose |
|------|---------|
| `src/contexts/AuthContext.tsx` | Authentication state management |
| `src/contexts/LanguageContext.tsx` | Multi-language support (zu, xh, en) |

### Source Code - Components
| File | Purpose |
|------|---------|
| `src/components/Home.tsx` | Home page with report feed and ward filter |
| `src/components/ReportForm.tsx` | Report submission form with voice & image upload |
| `src/components/ReportCard.tsx` | Individual report display with status badges |

---

## 🔧 BACKEND (apps/backend/)

### Configuration Files
| File | Purpose |
|------|---------|
| `composer.json` | PHP dependencies and autoloading |
| `.env.example` | Environment variables template |
| `config/services.php` | Third-party service configuration |
| `README.md` | Backend-specific documentation |

### Routes
| File | Purpose |
|------|---------|
| `routes/api.php` | All API endpoint definitions |

### Models (app/Models/)
| File | Purpose |
|------|---------|
| `User.php` | User model with JWT authentication |
| `Ward.php` | Ward model with PostGIS support |
| `Report.php` | Report model with status workflow |
| `ReportMedia.php` | Media attachments (audio/images) |
| `Confirmation.php` | Community confirmations |
| `Dispute.php` | Content disputes |
| `AuditLog.php` | Activity audit logging |

### Controllers (app/Http/Controllers/)
| File | Purpose |
|------|---------|
| `AuthController.php` | Registration, login, logout, profile |
| `ReportController.php` | Report CRUD, status updates, breaking news |
| `WardController.php` | Ward listing and details |
| `ConfirmationController.php` | Confirm/unconfirm reports |
| `DisputeController.php` | Dispute/undispute reports |

### Middleware (app/Http/Middleware/)
| File | Purpose |
|------|---------|
| `AuditLogMiddleware.php` | Logs all mutations for accountability |

### Migrations (database/migrations/)
| File | Purpose |
|------|---------|
| `2024_01_01_000001_create_users_table.php` | Users table schema |
| `2024_01_01_000002_create_wards_table.php` | Wards table with PostGIS |
| `2024_01_01_000003_create_reports_table.php` | Reports table schema |
| `2024_01_01_000004_create_report_media_table.php` | Media attachments schema |
| `2024_01_01_000005_create_confirmations_table.php` | Confirmations schema |
| `2024_01_01_000006_create_disputes_table.php` | Disputes schema |
| `2024_01_01_000007_create_audit_logs_table.php` | Audit logs schema |

### Seeders (database/seeders/)
| File | Purpose |
|------|---------|
| `DatabaseSeeder.php` | Seeds 5 wards, 3 editors, 1 admin, 2 citizens |

### Tests (tests/Feature/)
| File | Purpose |
|------|---------|
| `AuthenticationTest.php` | Tests registration, login, profile |
| `ReportSubmissionTest.php` | Tests report creation, media upload, breaking news |

---

## 🤖 AI SERVICE (apps/ai-service/)

| File | Purpose |
|------|---------|
| `main.py` | FastAPI application with 3 endpoints |
| `requirements.txt` | Python dependencies |
| `test_main.py` | Pytest test suite |
| `README.md` | AI service documentation |

### Endpoints in main.py
- `POST /transcribe` - Audio to text transcription
- `POST /classify` - Content classification and tagging
- `POST /neutrality-check` - Bias and hate speech detection
- `GET /health` - Health check endpoint

---

## 🐳 DOCKER (docker/)

### Backend Docker
| File | Purpose |
|------|---------|
| `docker/backend/Dockerfile` | PHP-FPM + Nginx container |
| `docker/backend/nginx.conf` | Nginx configuration for Laravel |

### Frontend Docker
| File | Purpose |
|------|---------|
| `docker/frontend/Dockerfile` | Multi-stage build for React app |
| `docker/frontend/nginx.conf` | Nginx configuration for SPA |

### AI Service Docker
| File | Purpose |
|------|---------|
| `docker/ai-service/Dockerfile` | Python FastAPI container |

---

## 📊 FILE STATISTICS

### By Type
- **Documentation**: 10 files
- **Configuration**: 12 files
- **Source Code (Frontend)**: 11 files
- **Source Code (Backend)**: 20 files
- **Source Code (AI)**: 2 files
- **Docker**: 6 files
- **Tests**: 3 files
- **Scripts**: 2 files

### By Language
- **TypeScript/JavaScript**: 11 files
- **PHP**: 20 files
- **Python**: 2 files
- **Markdown**: 10 files
- **JSON**: 3 files
- **YAML**: 1 file
- **Shell/Batch**: 2 files
- **Dockerfile**: 3 files
- **Nginx Config**: 2 files

### Total Files: 54

---

## 🎯 KEY FILES FOR GETTING STARTED

### Must Read First
1. `README.md` - Start here
2. `DELIVERY_SUMMARY.md` - What's included
3. `PROJECT_SUMMARY.md` - Feature overview

### For Development
1. `apps/frontend/README.md` - Frontend setup
2. `apps/backend/README.md` - Backend setup
3. `apps/ai-service/README.md` - AI service setup

### For Deployment
1. `ARCHITECTURE.md` - Deployment guide
2. `PRODUCTION_CHECKLIST.md` - Pre-launch checklist
3. `docker-compose.yml` - Service orchestration

### For API Integration
1. `API_DOCUMENTATION.md` - Complete API reference
2. `apps/backend/routes/api.php` - Route definitions

### For Contributing
1. `CONTRIBUTING.md` - Development guidelines
2. `.gitignore` - What not to commit

---

## 🔍 FINDING SPECIFIC FUNCTIONALITY

### Authentication
- Frontend: `src/contexts/AuthContext.tsx`
- Backend: `app/Http/Controllers/AuthController.php`
- Routes: `routes/api.php` (lines 8-11)

### Report Submission
- Frontend: `src/components/ReportForm.tsx`
- Backend: `app/Http/Controllers/ReportController.php`
- Model: `app/Models/Report.php`
- Migration: `database/migrations/2024_01_01_000003_create_reports_table.php`

### Multi-Language Support
- Frontend: `src/contexts/LanguageContext.tsx`
- Translations: Embedded in LanguageContext

### Offline Queue
- Frontend: `src/services/db.ts`
- Uses IndexedDB for offline storage

### Breaking News Detection
- Backend: `app/Http/Controllers/ReportController.php` (checkBreakingNews method)

### AI Integration
- AI Service: `apps/ai-service/main.py`
- Backend Integration: `app/Http/Controllers/ReportController.php` (triggerAITranscription)

### Ward Management
- Backend: `app/Http/Controllers/WardController.php`
- Model: `app/Models/Ward.php`
- Migration: `database/migrations/2024_01_01_000002_create_wards_table.php`

### Audit Logging
- Middleware: `app/Http/Middleware/AuditLogMiddleware.php`
- Model: `app/Models/AuditLog.php`

---

## 📝 NOTES

- All timestamps are stored in UTC
- All passwords are hashed with bcrypt
- All API responses follow consistent JSON structure
- All migrations are timestamped for proper ordering
- All tests use RefreshDatabase trait
- All Docker services are networked together
- All environment variables have examples in .env.example

---

## 🔄 FILE RELATIONSHIPS

### Frontend Flow
```
index.tsx → App.tsx → [AuthContext, LanguageContext] → Components
                                                      ↓
                                                   api.ts → Backend API
                                                      ↓
                                                   db.ts → IndexedDB
```

### Backend Flow
```
api.php → Controllers → Models → Database
                     ↓
                  Middleware (Audit Logging)
```

### Data Flow
```
User → Frontend → Backend API → Database
                            ↓
                        AI Service (async)
```

---

**Last Updated**: [Current Date]
**Total Files**: 54
**Total Lines of Code**: ~5,000+
