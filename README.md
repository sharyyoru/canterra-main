# Canterra Platform

A comprehensive real estate platform featuring property management services and property listings.

## Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Vue.js 3 with Inertia.js
- **Styling**: Tailwind CSS
- **Database**: Supabase (PostgreSQL)
- **CMS**: Sanity.io (Headless)
- **Build Tool**: Vite

## Architecture

### Public Websites

1. **Central Landing Page** (`/`)
   - Company overview
   - Redirect hub to Management and Properties
   - General lead capture

2. **Canterra Management** (`/management`)
   - Services listing
   - Project portfolio
   - Blog (filtered by "management" category)
   - Contact form

3. **Canterra Properties** (`/properties`)
   - Property listings with advanced search/filter
   - Property detail pages with image gallery
   - Context-aware lead forms
   - Blog (filtered by "properties" category)

### Admin Dashboard (`/admin`)
- Lead management (CRM Lite)
- Lead status tracking
- Notes and timeline
- CSV export

## Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- Supabase account
- Sanity.io account

### 1. Install PHP Dependencies

```bash
composer install
```

### 2. Install Node Dependencies

```bash
npm install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your credentials:

```env
# Supabase
SUPABASE_URL=https://your-project.supabase.co
SUPABASE_KEY=your-anon-key
SUPABASE_SERVICE_KEY=your-service-role-key
DB_HOST=db.your-project.supabase.co
DB_PASSWORD=your-database-password

# Sanity
SANITY_PROJECT_ID=your-project-id
SANITY_DATASET=production
SANITY_TOKEN=your-api-token

# Admin Email (for notifications)
ADMIN_EMAIL=admin@canterra.com
```

### 4. Supabase Database Setup

Run these SQL statements in your Supabase SQL editor:

```sql
-- Leads table
CREATE TABLE leads (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    message TEXT,
    source VARCHAR(50) DEFAULT 'landing',
    property_id VARCHAR(255),
    property_title VARCHAR(255),
    status VARCHAR(50) DEFAULT 'new',
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Lead notes table
CREATE TABLE lead_notes (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    lead_id UUID REFERENCES leads(id) ON DELETE CASCADE,
    note TEXT NOT NULL,
    user_id VARCHAR(255) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- Indexes
CREATE INDEX idx_leads_status ON leads(status);
CREATE INDEX idx_leads_source ON leads(source);
CREATE INDEX idx_leads_created_at ON leads(created_at DESC);
CREATE INDEX idx_lead_notes_lead_id ON lead_notes(lead_id);

-- Enable Row Level Security (optional but recommended)
ALTER TABLE leads ENABLE ROW LEVEL SECURITY;
ALTER TABLE lead_notes ENABLE ROW LEVEL SECURITY;
```

### 5. Sanity CMS Setup

```bash
cd sanity
npm install
```

Update `sanity/sanity.config.ts` with your project ID, then:

```bash
npm run dev
```

This opens Sanity Studio at `http://localhost:3333`

### 6. Run Development Servers

**Laravel:**
```bash
php artisan serve
```

**Vite (Frontend):**
```bash
npm run dev
```

**Sanity Studio:**
```bash
cd sanity && npm run dev
```

## Content Management

### Sanity CMS Schemas

- **Properties**: Listings with images, amenities, pricing
- **Amenities**: Amenity items for properties
- **Services**: Management service offerings
- **Projects**: Portfolio items
- **Blogs**: Articles with category tagging
- **Authors**: Blog authors
- **Pages**: Static content pages
- **Site Settings**: Global configuration

### Blog Categories

- `management` - Shows on Management website
- `properties` - Shows on Properties website
- `both` - Shows on both websites

### Property Status Toggles

- `isActive` - Visible on website
- `isFeatured` - Shown in featured sections
- `isSoldOut` - Marked as sold
- `isRented` - Marked as rented

## Lead Management

### Lead Sources
- `landing` - Central landing page
- `management` - Management website
- `properties` - Properties website
- `property_detail` - Specific property page

### Lead Statuses
- `new` - Fresh lead
- `contacted` - Initial contact made
- `qualified` - Qualified prospect
- `converted` - Successful conversion
- `lost` - Lost opportunity

## Email Notifications

Configure SMTP in `.env` for lead notifications:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@canterra.com
ADMIN_EMAIL=admin@canterra.com
```

## Production Build

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Phase 2 Features (Future)

- [ ] Multi-language support (Arabic) via Sanity localization
- [ ] External CRM integration (Bitrix API)
- [ ] Agency multi-tenant platform
- [ ] Agency registration and approval workflow
- [ ] Agency-specific property management

## License

Proprietary - All rights reserved.
