@echo off
REM Hyper-Local Indigenous News Platform - Setup Script (Windows)

echo ==========================================
echo Indigenous News Platform - Setup
echo ==========================================
echo.

REM Check if Docker is installed
docker --version >nul 2>&1
if errorlevel 1 (
    echo X Docker is not installed. Please install Docker Desktop first.
    exit /b 1
)

docker-compose --version >nul 2>&1
if errorlevel 1 (
    echo X Docker Compose is not installed. Please install Docker Compose first.
    exit /b 1
)

echo + Docker and Docker Compose are installed
echo.

REM Start Docker services
echo Starting Docker services...
docker-compose up -d

echo Waiting for services to be ready...
timeout /t 10 /nobreak >nul

REM Backend setup
echo.
echo Setting up Laravel backend...
docker exec indigenous_news_backend composer install
docker exec indigenous_news_backend cp .env.example .env
docker exec indigenous_news_backend php artisan key:generate
docker exec indigenous_news_backend php artisan jwt:secret
docker exec indigenous_news_backend php artisan migrate --seed
docker exec indigenous_news_backend php artisan storage:link

echo + Backend setup complete

REM Frontend setup
echo.
echo Setting up React frontend...
cd apps\frontend
if not exist "node_modules" (
    call npm install
)
cd ..\..

echo + Frontend setup complete

REM AI Service setup
echo.
echo Setting up AI service...
cd apps\ai-service
if not exist "venv" (
    python -m venv venv
)
call venv\Scripts\activate.bat
pip install -r requirements.txt
call deactivate
cd ..\..

echo + AI service setup complete

echo.
echo ==========================================
echo + Setup Complete!
echo ==========================================
echo.
echo Access the application:
echo   Frontend:    http://localhost:3000
echo   Backend API: http://localhost:8000/api
echo   AI Service:  http://localhost:8001
echo.
echo Default credentials:
echo   Admin:   admin@indigenousnews.co.za / admin123
echo   Editor:  thandi.editor@indigenousnews.co.za / password123
echo   Citizen: zanele@example.com / password123
echo.
echo To start development:
echo   Frontend: cd apps\frontend ^&^& npm start
echo   Backend:  cd apps\backend ^&^& php artisan serve
echo   AI:       cd apps\ai-service ^&^& uvicorn main:app --reload
echo.
echo To stop services:
echo   docker-compose down
echo.

pause
