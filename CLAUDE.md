# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

```bash
# Initial setup
composer setup

# Start all dev servers (Laravel, queue, log tail, Vite) concurrently
composer dev

# Run tests (clears config first)
composer test

# Run a single test file
php artisan test tests/Feature/ExampleTest.php

# Run a specific Pest test by name
php artisan test --filter="test name"

# Run migrations
php artisan migrate

# Seed the database (creates admin user + super_admin role)
php artisan db:seed

# Lint / format code
./vendor/bin/pint
```

## Architecture Overview

This is a **Laravel 12 + Filament 5** staff management portal using Pest for testing.

### Key Packages
- **Filament 5** — admin panel, all UI built via Filament resources/pages/schemas
- **bezhansalleh/filament-shield** — role/permission management integrated into Filament
- **spatie/laravel-permission** — underlying RBAC (roles: `super_admin`, `staff`)

### Authorization Model

Two parallel authorization mechanisms work together:
1. **`UserType` enum** (`admin`, `staff`, `intern`, `guest`) — stored on `users.type`
2. **Spatie roles** — `super_admin`, `staff`, and others managed by FilamentShield

A `Gate::before()` in `AppServiceProvider` grants blanket access to any user with `type=admin` OR `super_admin` role. The `UserObserver` automatically assigns/removes the `super_admin` role when `users.type` changes to/from `admin`.

### Staff Onboarding Flow

Non-admin users with the `staff` role who lack a `staff` record are forced through onboarding:

1. `EnsureStaffProfileComplete` middleware (registered on the entire admin panel) intercepts all requests
2. It redirects to `StaffResource::getUrl('onboarding')` unless the user is admin or already has a staff record
3. `StaffOnboarding` page (extends `CreateRecord`) creates the `Staff` record and sets `user_id` to the current user

### Data Models

```
User (users)
  ├── hasOne Staff (staff) via user_id
  └── type: UserType enum

Staff (staff)
  ├── belongsTo User
  ├── hasOne StaffProfile (staff_profile) via staff_id
  └── hasMany StaffWhereabouts via sw_staff_id

StaffProfile (staff_profile)
  └── belongsTo Staff
```

### Filament Resource Structure

Resources are organized under `app/Filament/Resources/` with subdirectories per resource:

```
Staff/
  StaffResource.php          — resource definition, registers pages/relations
  Schemas/
    StaffForm.php            — form schema (static configure() pattern)
    StaffInfolist.php        — infolist schema
  Tables/
    StaffTable.php           — table definition
  Pages/
    ListStaff, CreateStaff, EditStaff, ViewStaff, StaffOnboarding
  RelationManagers/
    ProfileRelationManager.php
Users/
  UserResource.php + Pages/ + Schemas/ + Tables/
StaffProfiles/
  StaffProfileResource.php + Pages/ + Schemas/ + Tables/
```

Schemas use a **static `configure()` method** pattern — never instantiate them directly.

### Testing

Tests use Pest with an in-memory SQLite database. Feature tests are in `tests/Feature/`, unit tests in `tests/Unit/`.

### Policies

`StaffPolicy`, `UserPolicy`, and `RolePolicy` live in `app/Policies/`. FilamentShield auto-generates permissions based on these policies.
