# Estately — Real Estate Marketplace

A small monolithic **Laravel** application built for a portfolio. Estately is a boutique real-estate marketplace where visitors can browse homes for sale and rent, filter listings, view property details, and send inquiries — backed by a lightweight management dashboard for full CRUD.

The focus is on clean, maintainable architecture (**Controller → Service → Repository**), typed data transfer with **Spatie Laravel Data**, a fully Dockerized setup, and a polished, design-led UI.

## Tech stack

- **Laravel 13** (PHP 8.4) — monolithic app, Blade views
- **spatie/laravel-data** — DTOs for validation and inter-layer data transfer
- **MySQL 8** — persistence
- **Docker / Docker Compose** — one-command spin-up
- Custom CSS design system (Fraunces + Plus Jakarta Sans), no build step

## Architecture

The codebase follows a layered, dependency-inverted design:

- **Controllers** (`app/Http/Controllers`) — thin HTTP layer, no business logic
- **Services** (`app/Services`) — business logic (filtering, slug generation, orchestration)
- **Repositories** (`app/Repositories`) — data access behind interfaces (`Contracts/`) with Eloquent implementations (`Eloquent/`), bound in `RepositoryServiceProvider`
- **Data / DTOs** (`app/Data`) — `PropertyData`, `PropertyFilterData`, `InquiryData` via Spatie Data
- **Enums** (`app/Enums`) — `PropertyType`, `ListingStatus`

## Features

- **Home** — hero, search bar, featured listings, key stats
- **Listings** — filter by keyword, type, status, city, price range and bedrooms, plus sorting and pagination
- **Property details** — gallery, specs, description, and an inquiry form
- **Dashboard** (`/manage`) — metrics, property CRUD, and an inbox of submitted inquiries

## Running with Docker

```bash
cd estately
docker compose up --build -d
```

On first boot the app runs migrations, seeds demo data (12 properties + sample inquiries), caches config, and serves the site.

- App: http://localhost:8000
- Dashboard: http://localhost:8000/manage

Useful commands:

```bash
docker compose logs -f app   # follow logs
docker compose down          # stop
docker compose down -v       # stop and reset the database
```

## Notes

This is a showcase project. The dashboard is intentionally left without authentication for demo simplicity, and property images are loaded from Unsplash (internet required to display them).
