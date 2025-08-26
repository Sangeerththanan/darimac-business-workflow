# Laravel Submission App - Setup Guide

## Overview
This Laravel web application provides:
- Google OAuth + username/password authentication
- Form submissions with QR code generation
- PDF export functionality
- API endpoints for Flutter integration
- Audit logging for QR code scans

## Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite (default) or MySQL/PostgreSQL

## Installation Steps

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Google OAuth
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing one
3. Enable Google+ API
4. Create OAuth 2.0 credentials
5. Add authorized redirect URI: `http://localhost:8000/auth/google/callback`
6. Update `.env` file:
```env
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### 4. Database Setup
```bash
php artisan migrate
```

### 5. Storage Setup
```bash
php artisan storage:link
```

### 6. Start Development Server
```bash
php artisan serve
npm run dev
```

## Features

### Authentication
- **Regular Login/Register**: Standard email/password authentication
- **Google OAuth**: One-click login with Google account
- **Routes**: `/login`, `/register`, `/auth/google`

### Submissions Management
- **Create Submission**: Form with name, address, contact number
- **QR Code Generation**: Automatic QR code creation for each submission
- **List View**: Display all user submissions with QR codes
- **PDF Export**: Download submission details as styled PDF
- **Routes**: `/submissions/*`

### API Endpoints (for Flutter)
- `GET /api/v1/submissions/{id}` - Get submission details
- `POST /api/v1/audit-log` - Log QR code scan
- `GET /api/v1/submissions/{id}/audit-logs` - Get scan history

## File Structure

### Controllers
- `SubmissionController` - Handles CRUD operations for submissions
- `GoogleController` - Manages Google OAuth authentication
- `AuditController` - API endpoints for Flutter integration

### Models
- `User` - User authentication and relationships
- `Submission` - Form submissions with QR codes
- `AuditLog` - Tracks QR code scans

### Views
- `layouts/app.blade.php` - Main application layout
- `auth/*` - Authentication views
- `submissions/*` - Submission management views
- `dashboard.blade.php` - User dashboard

### Database
- `users` table - User accounts with Google ID support
- `submissions` table - Form data and QR code paths
- `audit_logs` table - QR scan tracking

## Usage

### Creating Submissions
1. Login to the application
2. Navigate to "New Submission"
3. Fill in name, address, and contact number
4. Submit form - QR code is automatically generated

### Viewing Submissions
1. Go to "My Submissions"
2. View QR codes and submission details
3. Download PDF reports
4. Track scan history

### QR Code Scanning (Flutter Integration)
1. Scan QR code with Flutter app
2. App calls `/api/v1/submissions/{id}` to get details
3. App calls `/api/v1/audit-log` to log the scan
4. Scan history is tracked in audit_logs table

## Security Features
- CSRF protection on all forms
- User authorization policies
- Rate limiting on login attempts
- Secure file storage for QR codes

## Customization
- Modify validation rules in `SubmissionController`
- Customize PDF template in `resources/views/submissions/pdf.blade.php`
- Adjust QR code styling in submission views
- Add additional fields to submission form as needed

## Troubleshooting

### Common Issues
1. **Google OAuth not working**: Check client ID/secret and redirect URI
2. **QR codes not displaying**: Run `php artisan storage:link`
3. **PDF generation errors**: Ensure dompdf package is installed
4. **Database errors**: Run migrations with `php artisan migrate`

### Development Commands
```bash
# Clear caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations
php artisan migrate:fresh --seed

# Generate application key
php artisan key:generate
```

## API Documentation

### Get Submission Details
```http
GET /api/v1/submissions/{id}
```
Returns submission data for QR code scanning.

### Log QR Scan
```http
POST /api/v1/audit-log
Content-Type: application/json

{
    "submission_id": 1,
    "metadata": {
        "device": "mobile",
        "app_version": "1.0.0"
    }
}
```

### Get Audit Logs
```http
GET /api/v1/submissions/{submissionId}/audit-logs
```
Returns paginated scan history for a submission.
