---
description: "Use when working on the Codex Learning Platform Laravel project: courses, payments, enrollments, admin panel, student views, bank transfer workflow, PostgreSQL schema."
applyTo: "**/*.php, **/*.blade.php, **/routes/*.php, **/database/**"
---
# Codex Learning Platform — Development Instructions

## Project Identity
- **Name**: Codex Learning Platform
- **Stack**: Laravel (PHP) + Blade + PostgreSQL
- **Domain**: E-learning with manual bank transfer (RIB) payment

## Core Business Rules
1. Students pay via **bank transfer only** — no online payment gateway.
2. Payment flow: select course → view IBAN/amount/reference → transfer → upload proof → admin approves → student enrolled.
3. Payment status is one of: `pending`, `approved`, `rejected`.
4. Enrollment `access_granted` must be `true` before a student can view course video content.
5. Two roles only: `admin` and `student` (stored in `users.role` column).

## Database Conventions (PostgreSQL)
- Tables: `users`, `courses`, `payments`, `enrollments`
- Always use Laravel migrations for schema changes — never raw SQL.
- Foreign keys: `user_id`, `course_id` on `payments` and `enrollments`.
- Use `decimal` for monetary columns (`price`, `amount`).
- The `proof` column on `payments` stores a file path (not base64).

## Security Rules — ALWAYS ENFORCE
- **CSRF**: Every form includes `@csrf`. Never disable CSRF middleware.
- **SQL injection**: Use Eloquent ORM or query builder with parameter binding. Never concatenate user input into raw queries.
- **XSS**: Use `{{ }}` for all output. Never use `{!! !!}` with user-supplied data.
- **File uploads**: Validate type (image/pdf), enforce max size, store with hashed filename, serve through authorized controller route.
- **Authorization**: Admin routes protected by `AdminMiddleware`. Students can only access their own data (payments, enrollments).
- **Passwords**: Always use `bcrypt` / `Hash::make()`. Never store plaintext.
- **Secrets**: All credentials in `.env`, never hardcoded.

## Code Patterns
- **Models**: `User`, `Course`, `Payment`, `Enrollment` — use Eloquent relationships (`hasMany`, `belongsTo`).
- **Controllers**: `CourseController`, `PaymentController`, `AdminController` — keep thin, use form requests for validation.
- **Middleware**: `AdminMiddleware` checks `auth()->user()->role === 'admin'`.
- **Views**: Blade templates in `resources/views/{courses,payments,admin}/`.
- **Routes**: Student routes at `/courses`, `/course/{id}`, `/payment`, `/my-courses`. Admin routes at `/admin/*`.

## When Generating Code
- Always add server-side validation in controllers or form request classes.
- Always scope student queries: `where('user_id', auth()->id())`.
- Always check enrollment before serving video URLs.
- Use `Storage::disk('local')` for payment proofs, not the public disk.
- Use resource routes where applicable (`Route::resource`).
- Add `$fillable` or `$guarded` to every model — never leave mass assignment unprotected.
