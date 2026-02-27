# Indigenous News Platform - Frontend

React + TypeScript + Tailwind CSS Progressive Web App.

## Features

- Multi-language support (IsiZulu, IsiXhosa, English)
- Ward-based filtering
- Report submission with voice recording and image upload
- Offline queue with IndexedDB
- PWA with service worker
- JWT authentication
- Real-time status badges
- Low-bandwidth optimized

## Setup

```bash
npm install
npm start
```

## Build for Production

```bash
npm run build
```

## Project Structure

```
src/
├── components/
│   ├── Home.tsx              # Main feed page
│   ├── ReportForm.tsx        # Report submission form
│   └── ReportCard.tsx        # Report display component
├── contexts/
│   ├── AuthContext.tsx       # Authentication state
│   └── LanguageContext.tsx   # Multi-language support
├── services/
│   ├── api.ts                # Axios API client
│   └── db.ts                 # IndexedDB for offline queue
├── types/
│   └── index.ts              # TypeScript definitions
└── App.tsx                   # Main application
```

## Features

### Multi-Language Support
- IsiZulu (primary)
- IsiXhosa (primary)
- English (bridge language)

### Report Submission
- Text input
- Voice recording (max 60 seconds)
- Image upload (max 3 images)
- Ward selection
- Language selection

### Offline Support
- Reports queued in IndexedDB when offline
- Automatic sync when connection restored
- Service worker for offline functionality

### Status Badges
- Citizen Report (blue)
- Developing (yellow)
- Verified (green)
- Disputed (red)

## Environment Variables

Create `.env` file:

```
REACT_APP_API_URL=http://localhost:8000/api
REACT_APP_AI_SERVICE_URL=http://localhost:8001
```

## PWA Configuration

The app is configured as a Progressive Web App with:
- Service worker for offline support
- Manifest.json for installability
- Optimized caching strategy

## Performance Optimizations

- WebP image format support
- Compressed audio upload
- Lazy loading
- Code splitting
- Tailwind CSS purging
