# Management Surat

## Purpose

- Laravel 13 application for the company letter archive: authenticated dashboard, Surat Keluar, Surat Masuk, multiple PDF/image attachments with inline preview, Excel/PDF export, admin user management, and password change/reset. Also: CSV import, date-range filters, status workflow updates with optional notes, soft delete with restore, incoming-letter dispositions with follow-up status, audit log, activity dashboard chart, attachment rename, DB backup/restore with scheduled snapshots, bulk actions on letter lists, granular permissions per user, and offline-capable PWA.

## Ownership

- Owns `app/`, `routes/`, `resources/views/`, `resources/css/`, `database/`, `tests/`, and Laravel configuration in this folder.
- Reference behaviour: the Glide app at `https://management-surat.glide.page/dl/6471c6` (list fields: nomor surat, perihal, tujuan/pengirim, alamat).

## Local Contracts

- **Authentication**: session login via `AuthController` (`login`, `login.store`, `logout`); all app routes use `auth`, login routes use `guest`; guests redirect to `/login`. Login attempts are throttled at 5 per minute per lowercased email + IP; success clears the counter. Demo accounts are seeded by `UserSeeder` (`admin@surat.test`, `operator@surat.test`, `viewer@surat.test`, password `password`).
- **Permissions** (`users.role` + `users.permissions` JSON): role defaults live in `User::DEFAULT_PERMISSIONS`; when `permissions` is a JSON array it replaces the role defaults. Each action checks its own permission server-side via `abort_unless` 403: `letters.view` (list/detail), `letters.create` (create/store), `letters.update` (edit/update/status), `letters.delete` (delete/trash/restore/force-delete), `letters.import`, `letters.export`, `attachments.manage`, `dispositions.manage`, `users.manage`, `backup.manage`, `api.token`, `activity.view`. Blade and sidebar links mirror the matching `User::can*()` helper; never gate access with `isAdmin()` alone.
- **Models**: `App\Models\Letter` — constants `TYPES`, `STATUSES`, `STATUSES_BY_TYPE`; helpers `typeLabel()`, `statusLabel()`, `statusClasses()`, `party()`, `partyLabel()`, `statusesFor()`, `attachments()`, `dispositions()`; scopes `ofType()` and `search()`. `App\Models\LetterAttachment` belongs to a letter and stores `path`, `nama`, `ukuran`. `App\Models\LetterDisposition` belongs to a letter, stores `kepada`, `instruksi`, `batas_waktu`, `status`, `catatan`, `created_by`; constants `STATUSES` (`baru`, `diproses`, `selesai`) with `statusLabel()`, `statusClasses()`, `isOverdue()`, and `creator()`.
- **User model**: `ROLES` labels (`admin` Administrator, `operator` Operator, `viewer` Pimpinan); per-action helpers `canViewLetters()`, `canCreateLetters()`, `canUpdateLetters()`, `canDeleteLetters()`, `canImportLetters()`, `canManageAttachments()`, `canManageDispositions()`, `canManageUsers()`, `canBackup()`, `canExport()`, `canManageApiToken()`, `canViewActivity()`, plus `isAdmin()`, `hasPermission()`, `roleLabel()`, `roleClasses()`, `initials()`.
- **Routes**: `login`, `login.store`, `logout`, `dashboard`, `letters.index/create/store/show/edit/update/destroy`, `letters.import`, `letters.bulk`, `letters.status`, `letters.trash`, `letters.restore`, `letters.force-delete`, `letters.attachments.store/destroy/rename`, `dispositions.store/update/destroy`, `letters.export.excel`, `letters.export.pdf`, `activity.index`, `backup.download`, `backup.restore`, `users.index/create/store/edit/update/destroy`, `users.reset-password`, `password.edit/update`, `api-token.edit/store/destroy`. API: `api/letters` and `api/letters/{letter}` (Bearer token). PWA: `/manifest.json`, `/sw.js`.
- **Validation** (`LetterController::validated`): nomor_surat, tanggal, perihal, and the direction-specific party (`tujuan` for keluar, `pengirim` for masuk) are required; status must belong to the type's status list.
- **Attachments**: stored on the `public` disk under `lampiran/` with original name in `letter_attachments.nama`; `public/storage` symlink is required (`php artisan storage:link`). Attachment uploads accept PDF, JPG, PNG, GIF, or WebP, max 30 MB each, up to 5 files per request. Renaming is allowed (admin/operator); detail page lists files, previews PDF in an iframe and images inline, and provides open/download links.
- **Pagination**: the letter index paginates 10 letters per page using the app-styled view `pagination/app.blade.php` (Indonesian summary "Menampilkan X–Y dari Z surat", numbered pages, previous/next); query string filters and sorting are preserved across pages. `letters.trash` and user management keep the framework default pagination.
- **List sorting**: `letters.index` accepts `sort` (`nomor_surat`, `perihal`, `party`, `alamat`, `tanggal`, `status`) and `dir` (`asc`/`desc`); unknown values fall back to newest first. `party` maps to `pengirim` for masuk and `tujuan` for keluar; `status` sorts by workflow position from `StatusesFor()`. Column headers use the `x-sort-th` component (`resources/views/components/sort-th.blade.php`) and toggle direction on repeated clicks; below `md` the filter form shows sort and direction selects.
- **Import CSV**: users with `letters.import` can upload a CSV (header: nomor_surat, tanggal, perihal, tujuan/pengirim, alamat, status, keterangan) on the letter index; rows are inserted as letters of the selected type. Date-range filters (`from`/`to`) and global search over nomor surat, perihal, party, alamat, keterangan, and attachment names are supported.
- **Status workflow**: `letters.status` route updates status with an optional note; the note is appended to `keterangan` with a `[Status: ...]` prefix.
- **Dispositions**: only letters with `type = masuk` accept dispositions (`DispositionController`, 404 otherwise); users need `dispositions.manage` to add, update status/notes, or delete. Recipient is free text (`kepada`), instruction and optional `batas_waktu` are required/optional respectively; status defaults to `baru` and moves through `diproses` / `selesai`, with notes appended to `catatan` as `[Status: ...]`. The detail page shows open counts and overdue badges; audit actions are `disposition_create`, `disposition_update`, `disposition_delete`.
- **Soft delete & restore**: `letters.destroy` now soft-deletes a letter (keeps attachments/files). Restore/force-delete routes (`letters.restore`, `letters.force-delete`) live on the trash page; force delete removes attachments and files.
- **Audit log**: `activity_logs` records create/update/delete/status/import/restore/force-delete, login/logout, user management, password change/reset, attachments, backup/restore, API token, and exports with user, action, subject, description, and properties; page at `/aktivitas`.
- **Backup & restore**: `backup.download` and `backup.restore` expose DB backup/restore (SQLite file copy or mysqldump/mysql); available to admins via `/backup/unduh`. The `backup:database` command writes snapshots to `storage/app/backups` (daily at 01:00 via `routes/console.php`, keeps the latest 14 files, overridable with `--keep` and `--path`).
- **Bulk actions**: the letter index posts selected `ids` to `letters.bulk` with `action = status|delete`; status updates require `letters.update` and delete (soft delete) requires `letters.delete`. Only letters of the route's `type` are affected; one `bulk_status` or `bulk_delete` audit entry is recorded per operation. The selection toolbar is desktop-only.
- **Operations**: `docker-compose.yml` runs `app` (Apache), `db` (MySQL), `queue` (`queue:work`), and `scheduler` (`schedule:work`). The app service healthchecks `GET /up`; queue and scheduler start only after the app container is healthy.
- **API access**: users with `api.token` can generate a hashed Bearer token at `/api-token`; endpoints `/api/letters` (list) and `/api/letters/{letter}` (detail) require `letters.view` on the token owner and return JSON.
- **PWA**: manifest at `/manifest.json` and service worker at `/sw.js` provide installable shell caching.
- **Dashboard analytics**: dashboard shows total counts and a 6-month trend bar chart (outgoing/incoming per month).
- **User management**: admin-only routes under `/pengguna`; index supports search by name/email and pagination; create requires a password; editing may change name, email, and role; admin can reset a user's password; deletion is blocked for the current user and the last administrator.
- **Password**: authenticated users change their own password at `/kata-sandi` with current-password verification.
- **Exports**: `LetterExportController` honors the active `q` and `status` filters. Excel uses PhpSpreadsheet (`.xlsx`, styled header, frozen row, auto filter); PDF uses barryvdh/laravel-dompdf (A4 landscape, template `letters/export-pdf.blade.php`). Both are available to every role.
- **UI**: shared layout `layouts/app.blade.php`; login `auth/login.blade.php`; pages `dashboard.blade.php`, `letters/{index,create,edit,show,_form}.blade.php`; component classes (`.card`, `.btn-primary`, `.form-input`, `.btn-danger`, `.nav-link`, …) live in `resources/css/app.css`. The desktop sidebar collapses to an icon rail via `#sidebar-toggle` (state on `html[data-sidebar="collapsed"]`, persisted in `localStorage` key `sidebar`; labels carry `.sidebar-text`); below `lg` it is replaced by the header nav.
- **Seed data**: `LetterSeeder` provides representative outgoing/incoming letters with Indonesian numbering (`422/HRD/PSP/SMI/XII/2026`); no attachment is seeded.
- **Database**: SQLite file `database/database.sqlite` locally; tests use in-memory SQLite.

## Known Gaps

Prioritized list of missing or unsafe behaviour found in the code and production data. Remove an entry when it is implemented; do not treat it as a wishlist of unrelated features.

- **P0 attachments**: `LetterAttachmentController::store` writes to the `public` disk, so attachments are reachable without authentication; there is no authenticated file-serving route, and `letter_attachments` stores no `mime`, `hash`, or `uploaded_by`.
- **P0 dashboard**: the `dashboard` route only requires `auth`; it renders `recentActivities` for every user even though `activity.view` exists, and shows letter counts without checking `letters.view`.
- **P0 import**: `import` inserts rows without validating dates or statuses, detects no duplicates, and falls back to `nomor_surat = '- '` (including a trailing space); no dry-run, per-row error report, template download, or update mode.
- **P0 numbering**: `letters.nomor_surat` has no unique index; production holds 257 `"-"` rows and 28 duplicate groups, and outgoing letters have no agenda number.
- **P0 backup**: scheduled snapshots exist, but the UI only downloads and uploads a file; no snapshot list, integrity check, or restore from snapshot.
- **P1 workflow**: dispositions keep `kepada` as free text with no link to `users`, so there is no personal inbox, notification, or overdue reminder; the app has no notification system (mailer `log`, queue runs without jobs).
- **P1 letter fields**: no tanggal terima, sifat, kode klasifikasi, penandatangan, nomor agenda, or unit/lokasi; no master data for instansi, kategori, or internal recipients (85% of production rows lack alamat).
- **P1 output**: no letter template or print view (kop surat, lembar disposisi); exports cover lists only.
- **P2 reporting/ops**: dashboard has no aging, settlement time, top instansi, or period filter; activity log has no filters, export, retention, IP/user agent, or failed-login entries; the API is read-only without token expiry, scopes, or an explicit rate limit; attachments have no ZIP download, DOCX/XLSX preview, or quota; no 2FA or password policy.
- **P3 UX**: bulk selection is desktop-only; no saved filters, unified cross-type search, or keyboard shortcuts.

## Work Guidance

- Keep surat keluar and surat masuk in the same `letters` table and controller; branch by `type` rather than duplicating resources.
- Reuse `letters/_form.blade.php` for create and edit; labels for the party field follow the letter type. Forms with attachments must set `enctype="multipart/form-data"`.
- Format dates with `->locale('id')->translatedFormat(...)`; app locale is `id`.
- Tailwind CSS 4 `@apply` cannot reference custom classes from the same layer — repeat utilities instead of composing `.btn` inside `.btn-primary`.
- Frontend assets are built to `public/build`; run `npm run build` after view/CSS changes before serving.
- Do not widen access in views only; enforce the matching permission in the controller and mirror it with the same `User::can*()` helper in Blade and navigation.

## Verification

- `php artisan test --compact` — 69 tests covering dashboard, list filtering, list sorting/pagination, CRUD, search, bulk status/delete, login/logout throttling, per-action permission authorization (including create vs update separation, import, attachments, trash), incoming-letter dispositions (create, status/notes, delete, validation, authorization), multiple PDF attachments, Excel/PDF exports, backup download/restore/scheduled command, user management, and password changes.
- CI: `.github/workflows/ci.yml` at the repository root runs `composer install`, `npm run build`, `vendor/bin/pint --test`, and `php artisan test --compact` in `management-surat/`.
- `vendor/bin/pint app database routes tests --format agent`
- `npm run build`
- Smoke test: `php artisan serve`, then check guest redirect, `/login`, authenticated `/`, `/surat/keluar`, `/surat/masuk`, `/surat/{type}/tambah`, `/surat/{id}`, `/surat/{id}/edit`, and both export URLs.

## Child DOX Index

- None.
