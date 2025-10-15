# Overview

This is a Laravel 12 web application that replicates the PFI Mega Life insurance company landing page (https://pfimegalife.co.id/) with a complete CMS admin panel for content management. The application allows administrators to manage all website content including hero sliders, about section, products, and fund performance data through an intuitive admin interface.

**Project Type**: Insurance Company Landing Page with Admin CMS  
**Purpose**: Provide a professional insurance company website with full content management capabilities  
**Current State**: Production-ready, fully functional with sample data

## Recent Changes (October 15, 2025)

- Created complete PFI Mega Life landing page replica with Laravel
- Implemented full CRUD admin panel for managing all content
- Set up database schema with migrations for sliders, products, funds, about section
- Built authentication system using Laravel Breeze
- Created responsive frontend matching PFI Mega Life design with blue branding
- Implemented image upload system with proper validation
- Seeded database with sample content matching original website
- Configured Laravel server to run on port 5000
- **Fixed CSS loading issue**: Updated frontend and admin layouts to use relative asset paths instead of @vite directive to work correctly in Replit's webview environment
- **Fixed navigation and forms**: Replaced all `route()` helper calls with relative paths to fix login, admin access, and form submissions in Replit's webview
- **Fixed login redirect**: Updated AuthenticatedSessionController to redirect to /admin instead of non-existent 'dashboard' route after successful login

# User Preferences

Preferred communication style: Simple, everyday language.

# Project Architecture

## Application Structure

This is a full-stack Laravel CMS application with two main sections:

### Frontend (Public Landing Page)
- **URL**: / (homepage)
- Replicates PFI Mega Life insurance website design
- Features:
  - Hero carousel slider with multiple banners
  - About Us section with company history
  - Product showcase (3 categories: Proteksi, Investasi, Syariah)
  - Unit Performance section displaying fund data
  - Professional blue color scheme (#0066CC)
  - Fully responsive design

### Admin Panel (CMS)
- **URL**: /admin (requires authentication)
- **Login**: admin@pfimegalife.local / password
- Full CRUD management for:
  - **Sliders**: Hero banner carousel management with images, titles, descriptions, buttons
  - **Products**: Insurance product categories with images and links
  - **Funds**: Investment fund data (NAV/Unit, Total Units, AUM) with multi-currency support
  - **About Section**: Company information and history
  - **Profile**: User account management

## Backend Architecture

**Framework**: Laravel 12 (PHP 8.2)
- **Database**: SQLite (database/database.sqlite)
- **Authentication**: Laravel Breeze with session-based auth
- **ORM**: Eloquent ORM for database interactions
- **Validation**: Server-side validation on all forms
- **File Storage**: Public uploads directory (public/uploads/)

### Database Schema

**Tables Created:**
1. **sliders** - Hero carousel slides
   - title, description, image, button_text, button_link, order, is_active
2. **products** - Insurance products
   - name, description, image, category, link, order, is_active
3. **funds** - Investment fund performance data
   - name, code, currency, nav_unit, total_unit, aum, type, order, is_active
4. **about_section** - About company content
   - title, content, image, button_text, button_link
5. **users** - Admin users (Laravel Breeze)
6. **site_settings** - Key-value settings storage

### Controllers

**Admin Controllers** (app/Http/Controllers/Admin/):
- DashboardController - Admin homepage with statistics
- SliderController - Full CRUD for sliders with image upload
- ProductController - Full CRUD for products with image upload
- FundController - Full CRUD for investment funds
- AboutController - Edit about section content

**Frontend Controllers**:
- HomeController - Public landing page displaying all content

### Models

- Slider, Product, Fund, AboutSection, SiteSetting
- All models have fillable fields and proper casting
- Image handling with automatic cleanup on delete/update

## Frontend Architecture

**Template Engine**: Blade
- Frontend layout: layouts/frontend.blade.php
- Admin layout: layouts/admin.blade.php
- Partials: header, footer components

**CSS Framework**: Tailwind CSS v3
- Admin panel uses Tailwind from Laravel Breeze
- Custom blue branding for public pages
- Responsive grid layouts

**JavaScript Libraries**:
- **Swiper.js**: Hero carousel slider
- **Alpine.js**: Interactive components
- **Font Awesome**: Icons
- **Axios**: HTTP client

## Image Upload System

**Storage Location**: public/uploads/
- /sliders/ - Hero slider images
- /products/ - Product category images  
- /about/ - About section image

**Features**:
- Image validation (jpeg, jpg, png, gif, webp)
- Max file size: 2MB
- Automatic old image deletion on update
- Secure filename handling

## Development Workflow

**Server**: PHP 8.2 built-in server on port 5000
- Command: `php artisan serve --host=0.0.0.0 --port=5000`

**Build System**: Vite
- Asset compilation: `npm run build`
- Production assets in public/build/

**Database Management**:
- Migrations: `php artisan migrate`
- Seeding: `php artisan db:seed`

## Access Information

### Admin Panel
- **URL**: /admin
- **Email**: admin@pfimegalife.local
- **Password**: password
- Change these credentials in production!

### Database
- **Type**: SQLite
- **Location**: database/database.sqlite
- **Seeded**: Yes, with sample PFI Mega Life content

## Security Features

- CSRF protection on all forms
- XSS protection via Blade escaping
- Authentication middleware on admin routes
- File upload validation (type, size)
- SQL injection protection via Eloquent ORM
- Password hashing with bcrypt

## Frontend Design

**Color Scheme**:
- Primary Blue: #0066CC
- Secondary: #0052A3
- Professional insurance company aesthetic

**Sections**:
1. Navigation header with logo
2. Hero carousel with Swiper.js
3. About Us with image and content
4. Products showcase (3 cards)
5. Unit Performance table
6. Footer with company info

## Production Deployment Notes

**Before deploying to production**:
1. Change admin credentials in DatabaseSeeder
2. Update APP_ENV to 'production' in .env
3. Set APP_DEBUG to false
4. Configure proper database (MySQL/PostgreSQL)
5. Set up cloud storage for uploads (S3, etc.)
6. Enable HTTPS
7. Configure caching (Redis recommended)
8. Set up proper backups

## File Structure

```
app/
├── Http/Controllers/
│   ├── Admin/ (CMS controllers)
│   └── HomeController.php
├── Models/ (Eloquent models)
database/
├── migrations/ (Database schema)
├── seeders/DatabaseSeeder.php
public/
├── uploads/ (User-uploaded images)
resources/views/
├── admin/ (Admin panel views)
├── frontend/ (Public views)
└── layouts/ (Layout templates)
routes/
└── web.php (All routes)
```

## External Dependencies

**PHP Packages**:
- laravel/framework ^12.0
- laravel/breeze ^2.3 (Authentication)
- guzzlehttp/guzzle (HTTP client)

**NPM Packages**:
- vite (Build tool)
- tailwindcss (CSS framework)
- alpinejs (JS framework)
- axios (HTTP client)

## Notes

- Uses SQLite for simplicity (switch to MySQL/PostgreSQL for production)
- All admin routes protected by authentication middleware
- Frontend is SEO-friendly with semantic HTML
- Images are served directly from public/uploads/
- Sample data matches original PFI Mega Life website content
