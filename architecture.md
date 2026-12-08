# System Architecture Blueprint Prompt

Copy and paste the prompt below into any AI coding assistant or give it to your development team to replicate this architectural pattern in a new project.

---

```markdown
You are a senior software architect. Implement the following project architecture pattern based on a robust Laravel Service-Repository and modular Layered Architecture.

### 1. High-Level Architectural Rules
- **No queries in Controllers or Services (`app/Services/`)**: Never run `DB::*`, `Model::where(...)`, or any database queries inside `app/Http/Controllers/` or `app/Services/`. All DB interactions, queries, joins, and persistence MUST live in **Repositories** (`app/Repositories/`).
- **No business logic in Controllers or Repositories**: All domain logic, external API calls, orchestration, and business checks belong in **Services**.
- **Dual Controllers**: Strict separation between **Web Controllers** (returns Blade views, handles session/web auth, breadcrumbs, ACL) and **API Controllers** (stateless, returns standardized JSON response).
- **Audit & Soft Deletion**: Models and base repositories track UUIDs, `created_by`, `updated_by`, and soft-status `is_active`.

---

### 2. Core Architecture Components

#### A. Repositories Layer (`app/Repositories/Sql/`)
- Base class: `SqlBaseRepository` providing CRUD:
  - `all()` (filters by `is_active = true`)
  - `find($id)` (filters by `id` and `is_active = true`)
  - `create($model)` (auto-generates UUID v1 and sets `created_by = Auth::id()`)
  - `update($model)` (sets `updated_by = Auth::id()`)
  - `delete($id)` (soft delete: sets `is_active = 0`, sets `updated_by`)
  - `hardDelete($id)`
- Concrete classes (e.g. `Sql[Entity]Repository` extends `SqlBaseRepository`):
  - Encapsulate custom filtering, complex joins, aggregation, and ordering.

#### B. Services Layer (`app/Services/`)
- Base class: `BaseService` injecting repository:
  - Standard delegate methods: `all()`, `find($id)`, `create($data)`, `update($data)`, `delete($id)`.
  - Built-in permission and access helpers:
    - `getAccess(?string $roleId = null)`: Fetches the `ModuleAccess` permissions object (`can_read`, `can_create`, `can_update`, `can_delete`) for the module and current user's role via `ModuleAccess::findByMRoleIdByMCMSModuleCode(...)`.
    - `can(string $action = 'can_read', ?string $roleId = null)`: Convenient boolean check directly on the service.
- Concrete service classes (e.g. `[Entity]Service` extends `BaseService`, `SidebarMenuService`):
  - **Strictly zero database queries** (no `DB::table()`, `DB::select()`, or direct Eloquent queries). Always inject and delegate data access to the appropriate Repository in `app/Repositories/Sql/`.
  - Handle business validation, authorization decisions, status transitions, data transformation.
  - Return standardized response structures, e.g. `['success' => bool, 'data' => mixed, 'message' => string]`.
  - Provide module metadata (`findModuleCode()`, `findModuleName()`).

#### C. Controllers Layer (`app/Http/Controllers/`)
- **Web Controllers (`app/Http/Controllers/Web/`)**:
  - Extend base `Controller`.
  - Inject relevant `[Entity]Service`.
  - Handle locale resolution from query string (`?lang=`) or session fallback (no `{lang}` route prefix/segment).
  - Check role/module permissions via Access Facade/Helper (e.g. `abort(403)` if unauthorized).
  - Prepare view data: breadcrumbs, metadata, and `$access` object fetched via `ModuleAccess::findByMRoleIdByMCMSModuleCode($user->m_role_id, $service->findModuleCode())` (passed to Blade views to conditionally display `can_create`, `can_read`, `can_update`, and `can_delete` action buttons).
  - Render Blade view.
- **API Controllers (`app/Http/Controllers/Api/`)**:
  - Extend `BaseController` (defines `sendResponse($message, $data)` and `sendError($error, $messages, $code)`).
  - Inject relevant `[Entity]Service`.
  - Check action authorization using the service (`$this->[entity]Service->can('can_read'|'can_create'|'can_update'|'can_delete')`), returning 403 `sendError('Unauthorized access.', [], 403)` on rejection.
  - Parse request payloads, pass to Service, and return JSON.
  - **Auth / Login (`AuthController`)**:
    - Uses **Laravel Passport** (OAuth2 / Password grant / Personal Access Client).
    - Validates credentials, issues Passport access tokens (`$user->createToken('Personal Access Token')->accessToken` or OAuth2 client grant flow).
    - Protects API routes with `auth:api` middleware.

#### D. Models Layer (`app/Models/`)
- Eloquent models configured for UUID primary keys (`$keyType = 'string'`, `$incrementing = false`).
- `User` model integrates `Laravel\Passport\HasApiTokens` alongside `Authenticatable`.
- Define `$fillable`, `$casts`, and Eloquent relationships (`belongsTo`, `hasMany`, `belongsToMany`).
- No direct database queries or raw SQL logic inside models.

#### E. Middleware Layer (`app/Http/Middleware/`)
- `LanguageMiddleware` / `LangMiddleware`:
  - **Default Locale**: Resolves dynamically from `m_base_setup.default_lang` via `BaseSetupService`, with graceful fallback to `config('app.locale', 'en')`.
  - **Locale Switching & Dynamic Keys**: Verifies active locales against available directories in `lang/{key}` (specifically validating presence of `general.php` / `label.php`). When requested via `?lang={key}` or session, sets `app()->setLocale($key)` and persists to session.
- `AuthorizationMiddleware`: Verify role-based permissions against module codes and actions (`can_read`, `can_create`, `can_update`, `can_delete`).
- `HttpLogMiddleware`:
  - Registered globally on both `web` and `api` middleware stacks (`bootstrap/app.php`) to record user activity.
  - Persists non-excluded requests to `t_http_log` via the `THttpLog` model on the dedicated `log` database connection (`config/database.php`, overridable via `DB_LOG_*` env vars).
  - Records `id` (`time() . mt_rand(1000, 9999)`), `method`, `full_url`, `domain`, `path`, `path_index` (first 255 chars), `title` (resolved from HTML `<title>`, route name, or `METHOD /path`), `ip`, `header`, `file`, `body`, `user_id`, and `created_at`.
  - Excludes static/health routes (`up`, `favicon.ico`, `assets/*`, `plugins/*`, `storage/*`) via `excludedRoutes()`, and wraps persistence in `try/catch` so logging failures never interrupt the HTTP response.

#### F. Providers Layer (`app/Providers/`)
- Dedicated Service Providers per module/domain (e.g. `AppServiceProvider`, `BaseSetupServiceProvider`, `CMSAccessProvider`).
- Bind repositories/services into the service container.
- Register singleton helpers, view composers, and custom Blade directives.

#### G. Helpers & Facades Layer (`app/Helpers/` & `app/Facades/`)
- Static helpers and Facades for transversal concerns:
  - `CMSAccessMenuHelper` / `CMSAccessHelper`: Menu rendering, access permission checks.
  - `GeneralHelper`: String formatting, reference generation, date transforms.
  - `UploadSetupHelper`: Attribute builder for dynamic upload setups and modal cropper integrations (`upload_setup_attrs($moduleId, $name, $extra)`).
  - `TranslationHelper`: Dynamic translation lookups.
  - `NotificationHelper`: System alerts and notification dispatches.

#### H. File Upload & Media Lifecycle (`app/Services/UploadService.php`)
- Managed upload system governed by configuration (`m_upload_setup`):
  - **Asynchronous/Temporary Uploads**: Files uploaded via `POST /api/v1/upload-file` or `POST /api/v1/upload-cropped-image` stored as `tmp_{uuid}` with `is_temporary = 1` in `t_upload`.
  - **Blade Form Integration**: File inputs tagged with `upload_file` class and `{!! upload_setup_attrs(...) !!}` paired with hidden input target for relative path or URL. Client uploader (`public/assets/js/uploader.js`) handles instant preview, dimension verification, and Cropper.js modals.
  - **Preview Placement Standard**: In form fields, the upload preview container (`.upload-preview-container`) must be positioned **above** the input file element (`.input-icon` / `<input type="file">`), with `.upload-preview-card` styled with `margin-bottom: 8px` to ensure clean vertical hierarchy where users see existing or selected media directly above the file picker.
  - **Finalization Lifecycle**: Entity services (`UserService`, etc.) call `UploadService::finalizeUpload($path)` during `create()` and `update()`, stripping `tmp_` prefix to make storage permanent and marking `is_temporary = 0` in `t_upload`.

#### I. Client-Side Helpers & Sluggable Utility (`public/assets/js/helper.js`)
- **Global Helper API (`window.AppHelper`)**:
  - `AppHelper.slugify(text)`: Converts string to a clean, URL-friendly slug (normalizes unicode accents, strips illegal characters, converts spaces/underscores to hyphens).
  - `AppHelper.initSluggable(source, target, force)`: Binds `blur` event on a source field (`#name` or `#title`) to auto-populate the target slug input (`#slug`) when empty.
  - **Form Layout Conventions**: In add/edit views, place `#name` / `#title` first, followed by a dedicated **SEO Section Card** grouping `#slug` and `#meta_description`. Call `AppHelper.initSluggable('#name', '#slug')` inside `@section('js')`.

#### J. Publishing Lifecycle Standard (`is_published`)
- For entities featuring publishing attributes (`is_published`, `published_at`, `published_by`, `published_by_name`):
  - **Database & Model**:
    - `is_published`: `tinyint` / `boolean` (`1` = Published, `0` = Draft/Unpublished).
    - `published_at`: `datetime` / `timestamp` (Nullable).
    - `published_by`: `varchar(36)` / `uuid` (Nullable, user UUID).
    - `published_by_name`: `varchar(200)` (Nullable, user full name/username).
  - **Backend Hook (`SqlBaseRepository`)**:
    - During `create()` and `update()`, `preparePublishAttributes()` checks if the table has `is_published`.
    - If `is_published == 1`:
      - `published_at` defaults to current timestamp (`Carbon::now()`) if not supplied.
      - `published_by` is auto-filled with authenticated user ID (`Auth::id()`).
      - `published_by_name` is auto-filled with authenticated user name (`Auth::user()->name`).
    - If `is_published == 0`:
      - Normalized to `0`.
  - **UI / Blade Form Standard**:
    - `is_published` uses a toggle switch component (`.ui-switch`) paired with a fallback `<input type="hidden" name="is_published" value="0">`.
    - `published_at` uses `<input type="datetime-local">` (defaults to current local time).
    - Exclude manual form inputs for `published_by` and `published_by_name` (handled securely server-side).
    - Client interaction managed by `AppHelper.initPublishedToggle('#is_published', '#published_at', '#field_published_at')` in `public/assets/js/helper.js` (dynamically shows/hides datetime picker and populates current datetime when enabled).

#### K. Localization / Languages (`resources/lang/` or `lang/`)
- Default system locale originates from active `m_base_setup.default_lang` (fallback: `config('app.locale', 'en')`).
- Organized by locale subdirectories (`en/`, `id/`, etc.) where `{key}` matches the language code.
- Core language dictionary: `general.php` (contains primary navigation, module labels, actions, and UI terms), along with `label.php`, `form.php`, `message.php`, and `validation.php`.
- Views and controllers reference translations via `__('file.key')` or `__('general.key')`.
- Dynamic language switcher adapts to available `lang/{key}` directories featuring `general.php`.

#### L. Blade Views (`resources/views/`)
- Structured under `resources/views/admin/sections/[module]/`:
  - `[module]_list.blade.php`: DataTable / listing, action buttons (add, edit, delete modals/links).
  - `[module]_add.blade.php`: Create form with CSRF and validation alerts.
  - `[module]_edit.blade.php`: Update form prefilled with record data.
  - `[module]_detail.blade.php`: Read-only detail overview of the record.
  - Partials: `modals/`, `cards/`, `components/`.
- Views consume data passed by Web Controller only; zero business computation in templates.

#### M. Record Detail Views Standard (`[module]_detail.blade.php`)
- **No Form Elements**: Detail views are strictly read-only informational cards. Do **NOT** use `<form>`, `<input readonly disabled>`, `<select readonly disabled>`, or `<textarea readonly disabled>` controls.
- **Direct Label & Value Printing**:
  - Encapsulate each field in `.field.detail-item` (with optional grid span such as `.span-2`).
  - Render labels using `.detail-label` (`font-size: 11.5px`, uppercase, muted color).
  - Render values using `.detail-value` (`font-size: 14.5px`, medium weight).
  - When a value is null or empty, display a hyphen (`-`) styled with `.detail-value--empty` (italicized, light color).
  - Long text or multi-line descriptions (e.g., `description`, `content`) use `.detail-value.detail-value--text` (`white-space: pre-wrap; background: var(--bg-hover); border: 1px solid var(--border-soft); padding: 12px 14px; border-radius: 8px;`).
- **Images & GLightbox Preview**:
  - Image attributes (e.g., `image_src`, `photo`, `thumbnail`) must be rendered using `.upload-preview-card` containing a thumbnail `<img>` and preview link.
  - Both image and preview link must use `class="glightbox"` with `data-gallery="[module]-images"` and `data-title="[Label]"` to open high-resolution previews in GLightbox.
- **Documents & Downloadable Files**:
  - File attributes (e.g., `file`, `attachment`, `brochure`) must be rendered using a document card layout with an SVG file icon, status label ("File Ready"), and direct `<a href="..." target="_blank">Download file</a>` link.
- **Badges & Booleans**:
  - Boolean flags (e.g., `is_active`, `is_published`, `status`) must be displayed as UI badges (`.badge.success.dot` or `.badge.dot`) rather than checkboxes or raw 1/0 text.
- **Audit & Metadata Section**:
  - Bottom of the card contains an "Audit & System Information" divider followed by standard audit `.detail-item` elements for `created_at`, `created_by`, `updated_at`, and `updated_by`.
- **Top and Bottom Actions**:
  - Action buttons follow the **Action Button Helper Standard** (`App\Helpers\ActionButtonHelper` & global helpers in `app/Helpers/Helpers.php`):
    - **Placement**: Primary actions (`btn_save`, `btn_update`, `Edit` + `Delete`) are placed on the **left**; `btn_cancel` (Cancel / Back) is placed on the **right** in both `.hero-actions` and `.form-actions`.
    - **Helpers & Localized Defaults (`lang/{en,id}/form.php`)**:
      - `btn_add($url, $label = null, $extraClass = null)`: `Add` (EN) / `Tambah` (ID) — used in `*_list` and `*_list_ajax` `.hero-actions`.
      - `btn_save($label = null, $formId = null, $extraClass = null)`: `Save` (EN) / `Simpan` (ID) — used in `*_add`.
      - `btn_update($label = null, $formId = null, $extraClass = null)`: `Update` (EN) / `Simpan Perubahan` (ID) — used in `*_edit`.
      - `btn_cancel($url, $label = null, $extraClass = null)`: `Cancel` (EN) / `Batal` (ID) — used in `*_add`, `*_edit`, `*_detail`.
      - `btn_detail($url, $title = null, $extraClass = null)`: `Detail` (EN) / `Detail` (ID).
      - `btn_edit($url, $title = null, $extraClass = null)`: `Edit` (EN) / `Edit` (ID).
      - `btn_delete($url, $confirmMessage = null, $title = null, $extraClass = null, $recordName = null)`: `Delete` (EN) / `Hapus` (ID).
    - Guarded by access permission checks (`$access->can_create`, `$access->can_read`, `$access->can_update`, `$access->can_delete`).

#### N. Routing Architecture Standard (`routes/web.php` & `routes/api.php`)
Every module follows a unified endpoint and naming convention across both Web and API routes:

- **Web Routes (`routes/web.php` under `admin/{module}`)**:
  - `GET /admin/{module}`: Standard SSR listing / DataTable view (`name: index`).
  - `GET /admin/{module}/list`: Server-side Ajax DataTable UI view (`name: list`).
  - `GET /admin/{module}/list/data`: Asynchronous JSON data endpoint feeding the Ajax DataTable (`name: list.data`).
  - `GET /admin/{module}/add`: Create form view (`name: add`).
  - `POST /admin/{module}/create` & `POST /admin/{module}`: Form action endpoint to store newly created records (`names: create`, `store`).
  - `GET /admin/{module}/{id}`: Read-only detail overview of the record (`name: show`).
  - `GET /admin/{module}/{id}/edit`: Edit form view (`name: edit`).
  - `PUT /admin/{module}/update/{id}` & `PUT/POST /admin/{module}/{id}`: Form action endpoint to update existing records (`name: update`).
  - `DELETE /admin/{module}/delete/{id}` & `DELETE /admin/{module}/{id}`: Endpoint to soft-delete records via SweetAlert2 (`names: delete`, `destroy`).

- **API Routes (`routes/api.php` under `api/v1/{module}`)**:
  - `GET /api/v1/{module}`: Fetch list of records.
  - `GET /api/v1/{module}/list`: Alias for list endpoint.
  - `GET /api/v1/{module}/list/data`: Alias for paginated list data endpoint.
  - `POST /api/v1/{module}/create` & `POST /api/v1/{module}`: Create record endpoint.
  - `GET /api/v1/{module}/{id}`: Retrieve record details.
  - `PUT /api/v1/{module}/update/{id}` & `PUT /api/v1/{module}/{id}`: Update record endpoint.
  - `DELETE /api/v1/{module}/delete/{id}` & `DELETE /api/v1/{module}/{id}`: Delete record endpoint.

- **Dynamic Frontend Web Routes (`routes/dynamic_web_route.php`)**:
  - Included by `routes/web.php` (`include('dynamic_web_route.php');`) and auto-generated by `App\Helpers\GeneralHelper::generateDynamicWebRoutes()`.
  - Triggered automatically by `PageService` on every successful `create()`, `update()`, and `delete()`.
  - Queries `Page::select('slug', 'resource_class')->where('is_active', 1)->where('is_published', 1)`.
  - Resolves `resource_class` to a full controller namespace (unqualified class names default to `\App\Http\Controllers\Web\{ClassName}`, supporting optional `@method` syntax; falls back to `\App\Http\Controllers\Web\PageController`).
  - Generates `Route::get('/{page-slug}', [Controller::class, 'index'])->name('page.{routeName}')` for each active & published page, followed by `Route::get('/{page-slug}/{content_slug}', [Controller::class, 'show'])->name('page.{routeName}.detail')` — **except** for root (`/` or `home`) slugs, which only register the page route without `/{content_slug}`.

---

### 3. Target Directory Tree

```text
app/
├── Facades/
├── Helpers/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── BaseController.php
│   │   │   └── [Entity]Controller.php
│   │   ├── Controller.php
│   │   └── Web/
│   │       └── [Entity]Controller.php
│   ├── Middleware/
│   │   ├── AuthorizationMiddleware.php
│   │   ├── HttpLogMiddleware.php
│   │   └── LangMiddleware.php
│   └── Requests/
├── Models/
│   └── [Entity].php
├── Providers/
├── Repositories/
│   └── Sql/
│       ├── SqlBaseRepository.php
│       └── Sql[Entity]Repository.php
└── Services/
    ├── BaseService.php
    └── [Entity]Service.php
lang/ (or resources/lang/)
├── en/
└── id/
public/
└── assets/
    └── js/
        ├── helper.js
        └── uploader.js
resources/
└── views/
    └── admin/
        └── sections/
            └── [module]/
                ├── [module]_list.blade.php
                ├── [module]_add.blade.php
                ├── [module]_edit.blade.php
                └── [module]_detail.blade.php
routes/
├── api.php
└── web.php
```

---

### 4. Implementation Steps for Any New Module
1. **Migration & Model**: Create table with UUID `id`, audit columns (`created_by`, `updated_by`), and `is_active`. Define relations in Model.
2. **Repository**: Create `Sql[Entity]Repository` extending `SqlBaseRepository`. Implement entity queries.
3. **Service**: Create `[Entity]Service` extending `BaseService`. Inject repository. Add business logic and response array formatting.
4. **Controllers**:
   - Create `Api/[Entity]Controller` with `create`, `update`, `delete`, `all`.
   - Create `Web/[Entity]Controller` with `index`, `ajax`, `add`, `edit`, checking access permissions.
5. **Views**: Build Blade templates under `resources/views/admin/sections/[entity]/`.
6. **Routes & Auth**:
   - Register Web routes standardly (locale handled globally via `LangMiddleware` reading `?lang=`).
   - Register API routes under `api/v1/[module]` protected with `auth:api` middleware.
   - Configure Laravel Passport (`php artisan passport:client --personal` or password grant client) for token-based authentication via `POST /api/v1/auth/login`.
```
