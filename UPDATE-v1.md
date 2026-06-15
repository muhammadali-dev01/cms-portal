# CMS Portal - UPDATE v1

**Project:** CMS Portal  
**Documentation version:** v1  
**Last updated:** 2026-06-15  
**Recommended file:** `UPDATE-v1.md`

This file documents the CMS Portal project state, completed features, database structure, routes, frontend pages, bug fixes, deployment notes, and next tasks. It is meant as a handoff document for future development and AI-assisted continuation.

---

## 1. Project Overview

CMS Portal is a Laravel-based content management system for managing public website content and admin workflows. It includes authentication, user and role management, posts, pages, media, menus, reusable headers/footers, settings, backups, activity logs, a visual page builder, and a developing theme system with built-in themes, ZIP import, activation, draft/publish workflow, version snapshots, and export.

### Tech Stack

| Layer | Technology | Notes |
|---|---|---|
| Backend | PHP 8.4, Laravel 13 | Main application framework |
| Auth | Laravel Breeze | Login, registration, password reset, profile |
| Frontend | Blade, Alpine.js, Tailwind CSS | Admin UI, public UI, builder UI |
| Build | Vite | Asset pipeline |
| Database | MySQL/MariaDB | Local XAMPP database; app DB `cms-portal`, test DB `cms_portal_test` |
| Testing | PHPUnit 12 | Feature tests for theme service |
| Sanitization | mews/purifier | HTML/content purification support |
| Local server | XAMPP Apache/MySQL/PHP | Project runs locally under XAMPP |

### Important Paths

| Purpose | Path |
|---|---|
| Project root | `C:\xampp\htdocs\cms\cms-portal` |
| Theme plan | `C:\xampp\htdocs\cms\cms-portal\CMS_Theme_Implementation_Plan.docx` |
| Downloaded theme ZIPs | `C:\xampp\htdocs\cms\crystalo-interior-design-html-template.zip`, `C:\xampp\htdocs\cms\sarab-1.0.0.zip` |
| PHP config | `C:\xampp\php84\php.ini` |
| PHP config backup | `C:\xampp\php84\php.ini.bak_theme_upload_20260615_101905` |

---

## 2. Features Implemented

### Authentication and Authorization

| Feature | Status | Description / Key Functionality |
|---|---|---|
| Login/logout | Completed | Standard authenticated session login and logout routes. |
| Registration | Completed | Breeze registration flow. |
| Password reset | Completed | Forgot password and reset password token routes. |
| Email verification routes | Completed | Verification notice/link/resend routes exist. |
| Profile management | Completed | Edit, update, and delete profile routes. |
| Role-based access | Completed | User roles: Admin, Editor, Post Editor, Page Editor. |
| Permission system | Completed | `User::hasPermission()`, effective permissions, custom permission overrides. |
| Admin middleware | Completed | Admin routes protected by auth/admin/activity/permission middleware. |

### User Management

| Feature | Status | Description / Key Functionality |
|---|---|---|
| User CRUD | Completed | Admin can list, create, edit, update, and delete users. |
| Role update | Completed | Dedicated PATCH route for updating a user role. |
| Role screens | Completed | Admin role index and role detail pages. |
| Session management | Completed | View sessions, destroy one session, destroy all sessions. |
| Admin seed user | Completed | `DatabaseSeeder` creates default admin account. |

### Content Management

| Feature | Status | Description / Key Functionality |
|---|---|---|
| Pages CRUD | Completed | Admin pages index/create/edit/update/delete. |
| Visual page builder | Completed / Extended | Builder with topbar, panels, canvas, modals, widgets, save/publish flow. |
| Page versioning | Completed | Page versions list/show/restore routes. |
| Posts CRUD | Completed | Admin posts index/create/edit/update/delete. |
| Categories | Completed | Category list/create/delete. |
| Tags and post tags | Completed / Basic | Database support exists for tags and post-tag pivot. |
| Public rendering | Completed | Public home, blog, post, page, and media routes. |

### Dashboard, Settings, Media, and Backup

| Feature | Status | Description / Key Functionality |
|---|---|---|
| Dashboard | Completed | Admin dashboard route and page. |
| Activity logs | Completed | Activity logs table, service, and admin page. |
| Settings | Completed | Settings index/update and section editing routes. |
| Media library | Completed | Media listing, upload, delete, and public media route. |
| Backups | Completed | Backup index, create backup, restore backup. |

### Menus, Headers, and Footers

| Feature | Status | Description / Key Functionality |
|---|---|---|
| Menus | Completed | Menu create/edit/update/delete and set default. |
| Menu items | Completed | Database support for menu item hierarchy/order. |
| Header templates | Completed | Header template CRUD and set default. |
| Footer templates | Completed | Footer template CRUD and set default. |
| Public header/footer override | Completed | Public layout can respect configured header/footer pages. |

### Page Builder and Widgets

| Feature | Status | Description / Key Functionality |
|---|---|---|
| Builder shell | Completed | `admin/pages/create.blade.php` with builder partials. |
| Builder topbar | Completed | Save/publish, preview, shortcuts, import/export controls. |
| Builder panels | Completed | Left widget panel and right settings panel. |
| Widget library | Completed / Modularized | Many widgets: heroes, cards, forms, media, pricing, tables, tabs, accordions, counters, etc. |
| Widget configs | Completed / In progress historically | Widgets have config folders for defaults, panels, render, scripts, registration, icons. |
| Theme mode | Completed | Builder can save/publish theme content. |
| Theme-mode shortcut fix | Completed | `Ctrl+S` saves theme draft when editing a theme. |

### Theme Management

| Feature | Status | Description / Key Functionality |
|---|---|---|
| Theme backend foundation | Completed | Theme migrations, models, service, controller, routes. |
| Theme lifecycle fields | Completed | `source_type`, `status`, `draft_config`, `published_config`, `published_version_id`, `last_published_at`, `updated_by`. |
| Theme versions | Completed | Version snapshots in `theme_versions`. |
| Theme assets | Completed | Installed theme asset inventory in `theme_assets`. |
| Theme import audit | Completed | Import success/failure tracking in `theme_imports`. |
| Active assignment | Completed | `active_theme_assignments` supports active theme by scope. |
| Built-in themes | Completed | ThemeSeeder seeds Aura, Obsidian, Ember, and Default. |
| Theme manager UI | Completed | Active card, built-in/imported tabs, version tab, import modal. |
| Theme import page | Completed | Dedicated ZIP upload/install page with drag/drop. |
| ZIP validation | Completed / Extended | Size limit, blocked extensions, path traversal checks; plain HTML ZIP support is being reviewed. |
| Draft save | Completed | `POST /admin/themes/{theme}/save-draft`. |
| Publish draft | Completed | `POST /admin/themes/{theme}/publish`. |
| Restore version | Completed | Restore a theme snapshot. |
| Export | Completed | Theme JSON export endpoint. |
| Theme tests | Completed | `ThemeServiceTest`: 6 tests, 23 assertions passing. |
| Upload limit | Completed | Theme ZIP limit configurable; default 100MB; PHP ini updated. |

---

## 3. Database Schema

### Main Tables

| Table | Purpose | Important Fields / Relationships |
|---|---|---|
| `users` | Users and roles | `name`, `email`, `password`, `role`, `custom_permissions`. |
| `categories` | Content categories | Used by posts/categories module. |
| `tags` | Tags | Connected through `post_tag`. |
| `posts` | Blog/content posts | Post content, status, category/tag relationships. |
| `post_tag` | Pivot | Many-to-many post/tag relation. |
| `pages` | CMS pages | Title, slug, content, status, metadata. |
| `page_versions` | Page snapshots | `page_id`, version number, content snapshot, status. |
| `media` | Media library | File path, type, size, metadata. |
| `settings` | Site settings | Key/value settings such as home/header/footer page ids. |
| `activity_logs` | Audit logs | User, action, subject, properties, IP, user agent. |
| `menus` | Navigation menus | Menu metadata and default/menu location state. |
| `menu_items` | Menu links | Parent/child menu item hierarchy. |
| `header_footer_templates` | Header/footer templates | Template type/content/default state. |
| `themes` | Theme metadata | Theme identity, settings, active/builtin flags, lifecycle fields. |
| `theme_versions` | Theme snapshots | `theme_id`, `version_number`, `content`, `status`, `change_note`. |
| `theme_assets` | Theme files | `theme_id`, path, type, mime, size, checksum. |
| `theme_imports` | Theme import audit | `theme_id`, filename, format, status, validation errors. |
| `active_theme_assignments` | Active theme scopes | `theme_id`, `scope`, `is_active`, `activated_by`, `activated_at`. |
| `cache`, `jobs`, `failed_jobs` | Laravel framework tables | Cache and queue infrastructure. |

### Key Relationships

| Model | Relationships |
|---|---|
| `Theme` | has many versions/assets/imports; has one assignment; belongs to published version. |
| `ThemeVersion` | belongs to theme. |
| `ThemeAsset` | belongs to theme. |
| `ThemeImport` | belongs to theme, nullable for failed imports. |
| `ActiveThemeAssignment` | belongs to theme. |
| `User` | has many activity logs; role/permission helpers. |
| `Page` | has page versions. |
| `Post` | related to categories/tags depending on model implementation. |
| `Menu` | has menu items. |

### Important Migrations

| Migration | Purpose |
|---|---|
| `2026_04_28_101602_add_role_to_users_table.php` | Adds user role support. |
| `2026_04_28_101718_create_categories_table.php` | Creates categories. |
| `2026_04_28_101838_create_tags_table.php` | Creates tags. |
| `2026_04_28_101950_create_posts_table.php` | Creates posts. |
| `2026_04_28_102105_create_post_tag_table.php` | Creates post/tag pivot. |
| `2026_04_28_102202_create_pages_table.php` | Creates pages. |
| `2026_04_28_102253_create_media_table.php` | Creates media. |
| `2026_04_28_102333_create_settings_table.php` | Creates settings. |
| `2026_05_04_160000_create_activity_logs_table.php` | Creates activity logs. |
| `2026_05_05_125321_create_page_versions_table.php` | Creates page versioning. |
| `2026_05_05_create_header_footer_templates_table.php` | Creates header/footer templates. |
| `2026_05_05_create_menus_table.php` and related menu migrations | Creates menus/menu items. |
| `2026_05_12_074114_create_themes_table.php` | Creates base themes table. |
| `2026_06_11_000001_extend_themes_table_add_versioning_columns.php` | Adds theme lifecycle fields. |
| `2026_06_11_000002_create_theme_versions_table.php` | Creates theme versions. |
| `2026_06_11_000003_create_theme_assets_table.php` | Creates theme assets. |
| `2026_06_11_000004_create_theme_imports_table.php` | Creates theme import audit table. |
| `2026_06_11_000005_create_active_theme_assignments_table.php` | Creates active theme assignment table. |---

## 4. API / Route Endpoints

Most endpoints are Laravel web routes. Admin endpoints require authentication and admin/admin-auth middleware; many also use permission middleware.

### Public Routes

| Method | Route | Purpose | Auth |
|---|---|---|---|
| GET | `/` | Public home page | No |
| GET | `/blog` | Public blog listing | No |
| GET | `/blog/{slug}` | Public post detail | No |
| GET | `/pages/{slug}` | Public CMS page | No |
| GET | `/media/{path}` | Serve public media | No |

### Auth/Profile Routes

| Method | Route | Purpose | Auth |
|---|---|---|---|
| GET/POST | `/login` | Login form/session creation | No |
| POST | `/logout` | Logout | Yes |
| GET/POST | `/register` | Registration | No |
| GET/POST | `/forgot-password` | Password reset request | No |
| GET/POST | `/reset-password/{token}` | Reset password | No |
| GET/POST | `/confirm-password` | Password confirmation | Yes |
| GET/PATCH/DELETE | `/profile` | Profile edit/update/delete | Yes |

### Admin Core Routes

| Method | Route | Purpose | Auth |
|---|---|---|---|
| GET | `/admin/dashboard` | Dashboard | Yes |
| GET | `/admin/activity-logs` | Activity logs | Yes |
| GET/POST | `/admin/settings` | Settings view/update | Yes |
| GET | `/admin/settings/sections/{section}` | Edit settings section | Yes |
| GET/POST | `/admin/slug` | Generate slug | Yes |
| GET | `/admin/backup` | Backup page | Yes |
| POST | `/admin/backup/create` | Create backup | Yes |
| POST | `/admin/backup/restore` | Restore backup | Yes |

### Admin Content Routes

| Method | Route | Purpose | Auth |
|---|---|---|---|
| GET | `/admin/pages` | List pages | Yes |
| GET | `/admin/pages/create` | Page builder/create page | Yes |
| POST | `/admin/pages` | Store page | Yes |
| GET | `/admin/pages/{page}/edit` | Edit page | Yes |
| PUT | `/admin/pages/{page}` | Update page | Yes |
| DELETE | `/admin/pages/{page}` | Delete page | Yes |
| GET | `/admin/pages/{page}/versions` | Page versions | Yes |
| GET | `/admin/pages/{page}/versions/{version}` | Show page version | Yes |
| POST | `/admin/pages/{page}/versions/{version}/restore` | Restore page version | Yes |
| GET | `/admin/posts` | List posts | Yes |
| GET | `/admin/posts/create` | Create post | Yes |
| POST | `/admin/posts` | Store post | Yes |
| GET | `/admin/posts/{post}/edit` | Edit post | Yes |
| PUT | `/admin/posts/{post}` | Update post | Yes |
| DELETE | `/admin/posts/{post}` | Delete post | Yes |
| GET | `/admin/categories` | List categories | Yes |
| POST | `/admin/categories` | Store category | Yes |
| DELETE | `/admin/categories/{category}` | Delete category | Yes |

### Admin Media / Structure Routes

| Method | Route | Purpose | Auth |
|---|---|---|---|
| GET | `/admin/media` | Media library | Yes |
| POST | `/admin/media/upload` | Upload media | Yes |
| DELETE | `/admin/media/{medium}` | Delete media | Yes |
| GET/POST | `/admin/menus` | List/store menus | Yes |
| GET | `/admin/menus/create` | Create menu | Yes |
| GET | `/admin/menus/{menu}/edit` | Edit menu | Yes |
| PUT | `/admin/menus/{menu}` | Update menu | Yes |
| DELETE | `/admin/menus/{menu}` | Delete menu | Yes |
| POST | `/admin/menus/{menu}/set-default` | Set default menu | Yes |
| GET/POST | `/admin/headers` | List/store headers | Yes |
| GET | `/admin/headers/create` | Create header | Yes |
| GET | `/admin/headers/{headerTemplate}/edit` | Edit header | Yes |
| PUT | `/admin/headers/{headerTemplate}` | Update header | Yes |
| DELETE | `/admin/headers/{headerTemplate}` | Delete header | Yes |
| POST | `/admin/headers/{headerTemplate}/set-default` | Set default header | Yes |
| GET/POST | `/admin/footers` | List/store footers | Yes |
| GET | `/admin/footers/create` | Create footer | Yes |
| GET | `/admin/footers/{footerTemplate}/edit` | Edit footer | Yes |
| PUT | `/admin/footers/{footerTemplate}` | Update footer | Yes |
| DELETE | `/admin/footers/{footerTemplate}` | Delete footer | Yes |
| POST | `/admin/footers/{footerTemplate}/set-default` | Set default footer | Yes |

### Admin User Routes

| Method | Route | Purpose | Auth |
|---|---|---|---|
| GET | `/admin/users` | List users | Yes |
| GET | `/admin/users/create` | Create user | Yes |
| POST | `/admin/users` | Store user | Yes |
| GET | `/admin/users/{user}/edit` | Edit user | Yes |
| PUT | `/admin/users/{user}` | Update user | Yes |
| DELETE | `/admin/users/{user}` | Delete user | Yes |
| PATCH | `/admin/users/{user}/role` | Update role | Yes |
| GET | `/admin/roles` | Roles index | Yes |
| GET | `/admin/roles/{role}` | Role details | Yes |
| GET | `/admin/sessions` | Sessions index | Yes |
| DELETE | `/admin/sessions/{sessionId}` | Destroy session | Yes |
| DELETE | `/admin/sessions` | Destroy all sessions | Yes |

### Admin Theme Routes

| Method | Route | Purpose | Auth |
|---|---|---|---|
| GET | `/admin/themes` | Theme manager | Yes |
| GET | `/admin/themes/create` | Theme import page | Yes |
| POST | `/admin/themes/import` | Upload/import ZIP | Yes |
| POST | `/admin/themes` | Legacy import alias | Yes |
| GET | `/admin/themes/{theme}` | Theme JSON detail | Yes |
| PUT | `/admin/themes/{theme}` | Update theme metadata | Yes |
| DELETE | `/admin/themes/{theme}` | Delete theme | Yes |
| POST | `/admin/themes/{theme}/activate` | Activate theme | Yes |
| GET | `/admin/themes/{theme}/preview` | Theme preview | Yes |
| GET | `/admin/themes/{theme}/customize` | Theme builder/customizer | Yes |
| POST | `/admin/themes/{theme}/save-draft` | Save draft config | Yes |
| POST | `/admin/themes/{theme}/publish` | Publish draft | Yes |
| GET | `/admin/themes/{theme}/export` | Export JSON | Yes |
| GET | `/admin/themes/{theme}/versions` | Version list | Yes |
| POST | `/admin/themes/{theme}/versions/{version}/restore` | Restore version | Yes |
| POST | `/admin/themes/{theme}/settings` | Legacy settings endpoint | Yes |
| POST | `/admin/themes/{theme}/save-content` | Legacy save-content endpoint | Yes |

---

## 5. Frontend Components / Pages

### Layouts and Public Pages

| File | Purpose |
|---|---|
| `resources/views/layouts/admin.blade.php` | Admin layout/sidebar shell. |
| `resources/views/layouts/app.blade.php` | Authenticated app layout. |
| `resources/views/layouts/guest.blade.php` | Guest/auth layout. |
| `resources/views/layouts/public.blade.php` | Public website layout. |
| `resources/views/public/home.blade.php` | Public homepage. |
| `resources/views/public/blog.blade.php` | Public blog listing. |
| `resources/views/public/post.blade.php` | Public post detail. |
| `resources/views/public/page.blade.php` | Public CMS page detail. |
| `resources/views/public/partials/builder-content.blade.php` | Renders builder content on public pages. |

### Admin Pages

| Area | Views |
|---|---|
| Dashboard | `admin/dashboard.blade.php` |
| Activity logs | `admin/activity-logs/index.blade.php` |
| Backup | `admin/backup/index.blade.php` |
| Categories | `admin/categories/index.blade.php` |
| Media | `admin/media/index.blade.php` |
| Menus | `admin/menus/index.blade.php`, `create.blade.php`, `edit.blade.php` |
| Headers | `admin/headers/index.blade.php`, `create.blade.php`, `edit.blade.php` |
| Footers | `admin/footers/index.blade.php`, `edit.blade.php` |
| Pages | `admin/pages/index.blade.php`, `create.blade.php`, `edit.blade.php`, `versions.blade.php` |
| Posts | `admin/posts/index.blade.php`, `create.blade.php`, `edit.blade.php` |
| Roles | `admin/roles/index.blade.php`, `show.blade.php` |
| Sessions | `admin/sessions/index.blade.php` |
| Settings | `admin/settings/index.blade.php` |
| Themes | `admin/themes/index.blade.php`, `create.blade.php`, `customize.blade.php`, `preview.blade.php`, `partials/theme-grid.blade.php` |
| Users | `admin/users/index.blade.php`, `create.blade.php`, `edit.blade.php` |

### Reusable Components

| Component | Purpose |
|---|---|
| `application-logo` | Application logo. |
| `auth-session-status` | Auth status message. |
| `danger-button`, `primary-button`, `secondary-button` | Standard button components. |
| `dropdown`, `dropdown-link` | Dropdown UI. |
| `input-error`, `input-label`, `text-input` | Form components. |
| `modal` | Modal wrapper. |
| `nav-link`, `responsive-nav-link` | Navigation links. |
| `menu-widget` | Menu rendering component. |

### Builder Frontend Architecture

| Partial | Purpose |
|---|---|
| `_topbar.blade.php` | Save/publish controls, preview, theme-mode buttons. |
| `_panel_left.blade.php` | Widget selection/tools. |
| `_panel_right.blade.php` | Widget/page settings. |
| `_canvas.blade.php` | Visual builder canvas. |
| `_modals.blade.php` | Builder modals. |
| `_scripts.blade.php` | Alpine state, save/publish, theme-mode logic. |
| `_widget-loader.blade.php` | Widget loading. |

State is handled mostly with Alpine.js objects in Blade views. Laravel controllers persist state. `fetch()`/AJAX is used for theme activation, deletion, version loading, export, draft save, and publish.

---

## 6. Bugs Fixed

| Date | Bug | Fix | Status |
|---|---|---|---|
| 2026-06-11 | Codex thread stuck because old working directory no longer existed. | Continued work in `C:\xampp\htdocs\cms\cms-portal`. | Fixed/workaround |
| 2026-06-11 | Hidden UTF-8 BOM broke `PublicController.php` namespace parsing. | Removed BOM bytes. | Fixed |
| 2026-06-11 | Hidden BOM in public layout file. | Removed BOM bytes. | Fixed |
| 2026-06-11 | Theme builder mode referenced undefined `saveThemeContent()` and `publishTheme()`. | Added builder JS methods. | Fixed |
| 2026-06-11 | `Ctrl+S` in theme mode called page save. | Made shortcut theme-aware. | Fixed |
| 2026-06-11 | Theme import drag/drop called missing `handleDrop()`. | Added Alpine handler. | Fixed |
| 2026-06-11 | PHPUnit used SQLite but PHP lacked `pdo_sqlite`. | Switched tests to MySQL `cms_portal_test`. | Fixed |
| 2026-06-15 | Theme ZIP upload limit hard-coded at 50MB. | Added `config/themes.php`, raised default to 100MB, updated UI/service/request. | Fixed |
| 2026-06-15 | PHP upload settings were too low. | Set `upload_max_filesize=100M`, `post_max_size=110M`, `memory_limit=256M`, restarted Apache. | Fixed |
| 2026-06-15 | Downloaded HTML template ZIPs missing root `theme.json`. | Investigation started; HTML ZIP support is in progress. | In Progress |

---

## 7. Current Status

### Working

- Laravel routes list successfully.
- Admin theme routes list successfully.
- Theme backend foundation is implemented.
- Theme manager UI exists and is no longer blank.
- Built-in themes are seeded.
- Draft/publish/version workflow works in service tests.
- MySQL test database is configured and tests pass.
- Theme upload limit is configurable and set to 100MB.
- Apache/XAMPP restart has been completed after PHP upload changes.

### Verified Recently

```bash
php artisan migrate
php artisan db:seed --class=ThemeSeeder
php artisan route:list --name=admin.themes
php artisan test tests\Feature\ThemeServiceTest.php
```

Latest known focused test result:

```text
Tests: 6 passed, 23 assertions
```

### In Development / Known Issues

| Item | Status |
|---|---|
| Plain HTML theme ZIP import | In progress. `sarab-1.0.0.zip` and downloaded Crystalo ZIP have no root `theme.json`. |
| Duplicate theme import | `crystalo-interior-design-html-template` is already installed, so duplicate import should fail unless overwrite/rename is added. |
| Backup ZIP limit | Backup module still has separate 50MB copy/validation. Theme upload was changed separately. |
| Header/footer route duplication | Routes file contains duplicated header/footer route groups; should be cleaned later. |
| Dirty worktree | Several theme implementation files are modified/untracked; review before commit. |

---

## 8. Upcoming Tasks / TODO

### High Priority

| Task | Reason |
|---|---|
| Complete HTML-template ZIP import support | Needed for downloaded themes such as Sarab. |
| Add tests for HTML-template ZIP import | Protects conversion behavior. |
| Test theme import through browser/admin UI | Confirms upload size, validation, CSRF, redirect, database rows. |
| Test theme export through browser/admin UI | Confirms downloadable JSON behavior. |
| Review public rendering against theme plan | Avoid breaking existing public header/footer/home behavior. |
| Clean duplicate header/footer routes | Improves maintainability. |

### Medium Priority

| Task | Reason |
|---|---|
| Better validation messages for theme imports | Improves admin UX. |
| Add controller endpoint tests for themes | Current tests focus on service. |
| Add delete/restore/activation edge-case tests | More coverage. |
| Add backup upload config | Backup upload still uses separate 50MB limit. |
| Add overwrite/rename flow for duplicate theme slugs | Needed for reinstalling a theme ZIP. |

### Future Enhancements

| Task | Reason |
|---|---|
| ThemePart Phase 2 | Canonical theme header/footer/template parts. |
| Theme-aware asset pipeline | Cleaner CSS/JS inclusion for imported themes. |
| Preview theme assignment scopes | Uses `active_theme_assignments` beyond site scope. |
| Theme marketplace/install wizard | Better import UX. |
| Production deployment checklist | Needed before public hosting. |

---

## 9. Deployment Info

### Current Hosting

Not publicly deployed. Current environment is local XAMPP.

### Local Environment

| Service | Notes |
|---|---|
| Apache | XAMPP Apache. |
| MySQL/MariaDB | XAMPP MySQL. |
| PHP | XAMPP PHP 8.4 under `C:\xampp\php84`. |
| Project root | `C:\xampp\htdocs\cms\cms-portal`. |

### Environment Variables

```env
APP_NAME="CMS Portal"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost/cms/cms-portal/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cms-portal
DB_USERNAME=root
DB_PASSWORD=

THEME_UPLOAD_MAX_MB=100
```

### PHPUnit Test Database

```xml
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_DATABASE" value="cms_portal_test"/>
<env name="DB_HOST" value="127.0.0.1"/>
<env name="DB_PORT" value="3306"/>
<env name="DB_USERNAME" value="root"/>
<env name="DB_PASSWORD" value=""/>
```

### Build / Run Commands

```bash
composer install --prefer-dist
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run build
```

Development:

```bash
php artisan serve
npm run dev
php artisan queue:listen
php artisan test
```

Theme verification:

```bash
php artisan migrate
php artisan db:seed --class=ThemeSeeder
php artisan route:list --name=admin.themes
php artisan test tests\Feature\ThemeServiceTest.php
```

### PHP Upload Settings

`C:\xampp\php84\php.ini` was updated:

```ini
memory_limit = 256M
post_max_size = 110M
upload_max_filesize = 100M
```

Apache/XAMPP must be restarted after changing these values. Restart was completed.

---

## 10. Change Log

| Version | Date | Changes |
|---|---|---|
| v1.0 | 2026-04 to 2026-05 | CMS foundation: auth, users, roles, posts, pages, media, settings. |
| v1.1 | 2026-05 | Page builder, page versions, menus, header/footer templates, activity logs, backup module. |
| v1.2 | 2026-05 to 2026-06 | Large page-builder widget library and modular widget config structure. |
| v1.3 | 2026-06-11 | Theme backend: migrations, models, service, controller, routes, seeder. |
| v1.4 | 2026-06-11 | Theme manager UI, theme import UI, builder theme-mode save/publish fix. |
| v1.5 | 2026-06-11 | MySQL PHPUnit setup and ThemeService tests: 6 passed, 23 assertions. |
| v1.6 | 2026-06-15 | Theme ZIP upload limit raised/configurable; PHP upload limits updated; Apache restarted. |
| v1.7 | 2026-06-15 | Downloaded theme ZIP import/export/install testing started; HTML template ZIP support under review. |

---

## Appendix A - Important Files

| File | Purpose |
|---|---|
| `config/themes.php` | Theme upload config. |
| `app/Http/Requests/ThemeImportRequest.php` | Theme upload validation. |
| `app/Services/ThemeService.php` | Theme import/export/activation/draft/publish/restore logic. |
| `app/Http/Controllers/ThemeController.php` | Theme admin endpoints. |
| `app/Models/Theme.php` | Main theme model. |
| `app/Models/ThemeVersion.php` | Theme versions. |
| `app/Models/ThemeAsset.php` | Theme assets. |
| `app/Models/ThemeImport.php` | Import audit rows. |
| `app/Models/ActiveThemeAssignment.php` | Active theme assignment. |
| `resources/views/admin/themes/index.blade.php` | Theme manager UI. |
| `resources/views/admin/themes/create.blade.php` | Theme import page. |
| `resources/views/admin/themes/partials/theme-grid.blade.php` | Theme card grid. |
| `resources/views/admin/pages/partials/_scripts.blade.php` | Builder JS, including theme mode. |
| `resources/views/admin/pages/partials/_topbar.blade.php` | Builder topbar, including theme buttons. |
| `database/seeders/ThemeSeeder.php` | Built-in theme seeder. |
| `tests/Feature/ThemeServiceTest.php` | Theme service feature tests. |

## Appendix B - Handoff Notes

- Use this file, `UPDATE-v1.md`, as the main project state document.
- Tests should run against `cms_portal_test`, not the real `cms-portal` database.
- Do not run destructive database commands on the live local database unless intentionally resetting local data.
- Continue theme import work with the two downloaded ZIPs in `C:\xampp\htdocs\cms`.
- Crystalo is already installed by slug, so duplicate install requires either rename/overwrite support or manual cleanup.
- Sarab is a plain downloaded HTML template ZIP and needs the HTML-template import path to finish.
