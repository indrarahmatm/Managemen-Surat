# DOX framework

- DOX is a highly performant AGENTS.md hierarchy installed here
- Agent must follow DOX instructions across any edits

## Core Contract

- AGENTS.md files are binding work contracts for their subtrees
- Work products, source materials, instructions, records, assets, and durable docs must stay understandable from the nearest applicable AGENTS.md plus every parent AGENTS.md above it

## Read Before Editing

1. Read the root AGENTS.md
2. Identify every file or folder you expect to touch
3. Walk from the repository root to each target path
4. Read every AGENTS.md found along each route
5. If a parent AGENTS.md lists a child AGENTS.md whose scope contains the path, read that child and continue from there
6. Use the nearest AGENTS.md as the local contract and parent docs for repo-wide rules
7. If docs conflict, the closer doc controls local work details, but no child doc may weaken DOX

Do not rely on memory. Re-read the applicable DOX chain in the current session before editing.

## Update After Editing

Every meaningful change requires a DOX pass before the task is done.

Update the closest owning AGENTS.md when a change affects:

- purpose, scope, ownership, or responsibilities
- durable structure, contracts, workflows, or operating rules
- required inputs, outputs, permissions, constraints, side effects, or artifacts
- user preferences about behavior, communication, process, organization, or quality
- AGENTS.md creation, deletion, move, rename, or index contents

Update parent docs when parent-level structure, ownership, workflow, or child index changes. Update child docs when parent changes alter local rules. Remove stale or contradictory text immediately. Small edits that do not change behavior or contracts may leave docs unchanged, but the DOX pass still must happen.

## Hierarchy

- Root AGENTS.md is the DOX rail: project-wide instructions, global preferences, durable workflow rules, and the top-level Child DOX Index
- Child AGENTS.md files own domain-specific instructions and their own Child DOX Index
- Each parent explains what its direct children cover and what stays owned by the parent
- The closer a doc is to the work, the more specific and practical it must be

## Child Doc Shape

- Create a child AGENTS.md when a folder becomes a durable boundary with its own purpose, rules, responsibilities, workflow, materials, or quality standards
- Work Guidance must reflect the current standards of the project or user instructions; if there are no specific standards or instructions yet, leave it empty
- Verification must reflect an existing check; if no verification framework exists yet, leave it empty and update it when one exists

Default section order:
- Purpose
- Ownership
- Local Contracts
- Work Guidance
- Verification
- Child DOX Index

## Style

- Keep docs concise, current, and operational
- Document stable contracts, not diary entries
- Put broad rules in parent docs and concrete details in child docs
- Prefer direct bullets with explicit names
- Do not duplicate rules across many files unless each scope needs a local version
- Delete stale notes instead of explaining history
- Trim obvious statements, repeated rules, misplaced detail, and warnings for risks that no longer exist

## Closeout

1. Re-check changed paths against the DOX chain
2. Update nearest owning docs and any affected parents or children
3. Refresh every affected Child DOX Index
4. Remove stale or contradictory text
5. Run existing verification when relevant
6. Report any docs intentionally left unchanged and why

## Purpose

- **Management Surat**: A web-based letter archive for recording, searching, and monitoring outgoing (surat keluar) and incoming (surat masuk) company letters, replacing a Glide spreadsheet-style app with a Laravel application.

## Ownership

- Root owns: project-wide configuration, shared skills, root-level documentation, and the DOX framework itself
- Child `management-surat/` owns: Laravel application code (PHP backend, Blade views, frontend assets, tests, database layer, and Laravel-specific configuration)

## Local Contracts

- **Primary stack**: Laravel 13.x / PHP 8.3, Blade, Tailwind CSS 4, Vite 8, SQLite for local development (MySQL/MariaDB supported via `.env`)
- **Core domains**: Dashboard summary, Surat Keluar, Surat Masuk, letter CRUD, keyword search, status filter, pagination, multiple PDF/image attachments with inline preview and rename, Excel/PDF export, admin user management, password change/reset, CSV import, date-range filters, status workflow updates with optional notes, soft delete with restore, audit log, and DB backup
- **Auth & roles**: session login (`AuthController`); roles `admin` (full access), `operator` (create/edit), `viewer` (read-only + export); demo accounts seeded by `UserSeeder`
- **Data model**: `letters` table shared by both directions; `type` = `keluar|masuk`, `nomor_surat`, `tanggal`, `perihal`, `tujuan` (keluar), `pengirim` (masuk), `alamat`, `status`, `keterangan`; attachments live in `letter_attachments` (many per letter)
- **Statuses**: Surat Keluar = `draft`, `terkirim`, `selesai`; Surat Masuk = `baru`, `diproses`, `selesai`
- **Routes**: named `login`, `logout`, `dashboard`, `letters.*`, `letters.attachments.*`, `users.*`, `users.reset-password`, `password.edit/update`; list/create under `/surat/{type}`, detail/edit under `/surat/{letter}`, attachments under `/surat/{letter}/lampiran`, exports under `/surat/{type}/ekspor/{excel|pdf}`, users under `/pengguna`, trash under `/surat/sampah`, audit log at `/aktivitas`, backup at `/backup/unduh`
- **Lampiran**: multiple PDF or image (JPG/PNG/GIF/WebP) per letter, max 30 MB each, stored on the `public` disk; `php artisan storage:link` must exist for preview URLs; renaming is supported; `public/storage` symlink is required for preview URLs
- **User management**: admin-only CRUD at `/pengguna`; self password change at `/kata-sandi`; admin password reset per user
- **Export packages**: `phpoffice/phpspreadsheet` (xlsx) and `barryvdh/laravel-dompdf` (pdf)
- **Environment**: `.env` at `management-surat/.env` (not committed); `.env.example` provides template
- **Git**: root repo tracks the whole project; `management-surat/` is not a separate git repo
- **Dependencies**: managed via `composer.json` (PHP) and `package.json` (JS) in `management-surat/`

## Work Guidance

- Follow Laravel conventions: use `php artisan make:*` for new files, named routes via `route()`, validation in the controller
- Check sibling files for structure, approach, and naming before creating or editing
- Reuse the layout and form components in `resources/views/layouts` and `resources/views/letters` before writing new ones
- Use descriptive names (e.g., `statusClasses` not `colors`)
- When creating models, also create factories and seeders
- Run `composer show --direct` or `composer show <vendor/package>` to confirm package versions before relying on APIs
- Check `package.json` for JS package versions
- Only create documentation files if explicitly requested
- Be concise in explanations — focus on what's important

## Verification

- Run the narrowest test set covering the change: `php artisan test --compact --filter=testName` or file path
- Rerun tests after each change; full suite: `php artisan test --compact`
- Run `vendor/bin/pint app database routes tests --format agent` after modifying PHP files (no git repo, so do not use `--dirty` or `--test`)
- If frontend changes: run `npm run build`, or `npm run dev` / `composer run dev` during development
- Inspect DB changes with `php artisan db:show` or `php artisan migrate:fresh --seed`

## Child DOX Index

- `management-surat/AGENTS.md` — Laravel application contract for `/management-surat/` (backend, views, assets, tests, DB)
