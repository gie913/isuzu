<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CodeGeneratorCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:module 
                            {name : The name of the module/entity (e.g. Product, OrderCategory)}
                            {--table= : The database table name (default: pluralized snake_case of name)}
                            {--label= : The display label for the module (default: headline of name)}
                            {--standard=true : Include standard publishing fields (is_published, published_at, published_by, published_by_name) and sticky list columns (default: true)}
                            {--images= : Comma-separated image field names (e.g. "gambar1,gambar2") (default: null)}
                            {--file= : Comma-separated file field names (e.g. "file" or "brochure,attachment") (default: null)}
                            {--wysiwyg= : Comma-separated WYSIWYG (Summernote) field names (e.g. "description,content") (default: null)}
                            {--date_picker= : Comma-separated date picker field names (e.g. "brochure_date,birth_date") (default: null)}
                            {--date_time_picker= : Comma-separated datetime picker field names (e.g. "news_datetime,event_at") (default: null)}
                            {--mandatory= : Comma-separated mandatory/required field names (default: null)}
                            {--read_only= : Comma-separated read-only field names (default: null)}
                            {--hidden= : Comma-separated hidden input field names (default: null)}
                            {--not_used= : Comma-separated unused field names to exclude from views (default: null)}';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Generate full architectural scaffolding (Model, Migration, SqlRepository, Service, ApiController, WebController, Blade Views: List, List Ajax, Add, Edit, Detail, and append routes)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $rawName = $this->argument('name');
        $entity = Str::studly(class_basename($rawName));
        $moduleKey = Str::snake($entity);
        $pluralKey = Str::plural($moduleKey);

        // Custom table or default to pluralKey
        $customTable = $this->option('table');
        $tableName = $customTable ? Str::snake($customTable) : $pluralKey;

        // Custom label or default to headline of entity
        $customLabel = $this->option('label');
        $titleName = $customLabel ? trim($customLabel) : Str::headline($entity);
        $pluralTitle = Str::plural($titleName);

        // Standard mode (default: true)
        $standardOpt = $this->option('standard');
        $isStandard = $standardOpt === null ? true : filter_var($standardOpt, FILTER_VALIDATE_BOOLEAN);

        // Images array (comma-separated, default: empty)
        $imagesOpt = $this->option('images');
        $imageFields = $imagesOpt
            ? array_values(array_filter(array_map('trim', explode(',', $imagesOpt))))
            : [];

        // File array (comma-separated, default: empty)
        $fileOpt = $this->option('file');
        $fileFields = $fileOpt
            ? array_values(array_filter(array_map('trim', explode(',', $fileOpt))))
            : [];

        // WYSIWYG array (comma-separated, default: empty)
        $wysiwygOpt = $this->option('wysiwyg');
        $wysiwygFields = $wysiwygOpt
            ? array_values(array_filter(array_map('trim', explode(',', $wysiwygOpt))))
            : [];

        // Date picker array (comma-separated, default: empty)
        $datePickerOpt = $this->option('date_picker');
        $datePickerFields = $datePickerOpt
            ? array_values(array_filter(array_map('trim', explode(',', $datePickerOpt))))
            : [];

        // Date-time picker array (comma-separated, default: empty)
        $dateTimePickerOpt = $this->option('date_time_picker');
        $dateTimePickerFields = $dateTimePickerOpt
            ? array_values(array_filter(array_map('trim', explode(',', $dateTimePickerOpt))))
            : [];

        // Mandatory array (comma-separated, default: empty)
        $mandatoryOpt = $this->option('mandatory');
        $mandatoryFields = $mandatoryOpt
            ? array_values(array_filter(array_map('trim', explode(',', $mandatoryOpt))))
            : [];

        // Read-only array (comma-separated, default: empty)
        $readOnlyOpt = $this->option('read_only');
        $readOnlyFields = $readOnlyOpt
            ? array_values(array_filter(array_map('trim', explode(',', $readOnlyOpt))))
            : [];

        // Hidden array (comma-separated, default: empty)
        $hiddenOpt = $this->option('hidden');
        $hiddenFields = $hiddenOpt
            ? array_values(array_filter(array_map('trim', explode(',', $hiddenOpt))))
            : [];

        // Not used array (comma-separated, default: empty)
        $notUsedOpt = $this->option('not_used');
        $notUsedFields = $notUsedOpt
            ? array_values(array_filter(array_map('trim', explode(',', $notUsedOpt))))
            : [];

        $this->info("Scaffolding architectural module for: [{$entity}]");
        $this->line("  - Entity / Class : {$entity}");
        $this->line("  - Table Name     : {$tableName}");
        $this->line("  - Module Label   : {$titleName} ({$pluralTitle})");
        $this->line("  - Route / Views  : {$pluralKey}");
        $this->line("  - Standard Mode  : " . ($isStandard ? 'Yes' : 'No'));
        if (!empty($imageFields)) {
            $this->line("  - Image Fields   : " . implode(', ', $imageFields));
        }
        if (!empty($fileFields)) {
            $this->line("  - File Fields    : " . implode(', ', $fileFields));
        }
        if (!empty($wysiwygFields)) {
            $this->line("  - WYSIWYG Fields : " . implode(', ', $wysiwygFields));
        }
        if (!empty($datePickerFields)) {
            $this->line("  - Date Pickers   : " . implode(', ', $datePickerFields));
        }
        if (!empty($dateTimePickerFields)) {
            $this->line("  - DateTime Pick. : " . implode(', ', $dateTimePickerFields));
        }
        if (!empty($mandatoryFields)) {
            $this->line("  - Mandatory      : " . implode(', ', $mandatoryFields));
        }
        if (!empty($readOnlyFields)) {
            $this->line("  - Read Only      : " . implode(', ', $readOnlyFields));
        }
        if (!empty($hiddenFields)) {
            $this->line("  - Hidden         : " . implode(', ', $hiddenFields));
        }
        if (!empty($notUsedFields)) {
            $this->line("  - Not Used       : " . implode(', ', $notUsedFields));
        }

        // 1. Model
        $this->generateModel($entity, $tableName, $isStandard, $imageFields, $fileFields, $wysiwygFields);

        // 2. Migration
        $this->generateMigration($tableName, $entity, $isStandard, $imageFields, $fileFields, $wysiwygFields);

        // 3. Repository
        $this->generateRepository($entity);

        // 4. Service
        $this->generateService($entity, $pluralTitle, $imageFields, $fileFields);

        // 5. Api Controller
        $this->generateApiController($entity, $moduleKey);

        // 6. Web Controller
        $this->generateWebController($entity, $moduleKey, $pluralKey, $titleName, $pluralTitle, $tableName, $isStandard, $imageFields);

        // 7. Blade Views (List Client, List Ajax, Add, Edit, Detail)
        $this->generateViews(
            $moduleKey,
            $pluralKey,
            $titleName,
            $pluralTitle,
            $tableName,
            $isStandard,
            $imageFields,
            $fileFields,
            $wysiwygFields,
            $datePickerFields,
            $dateTimePickerFields,
            $mandatoryFields,
            $readOnlyFields,
            $hiddenFields,
            $notUsedFields
        );

        // 8. Lang files
        $this->generateLangFiles($moduleKey, $titleName, $pluralTitle);

        // 9. Append Routes before /*==new route==*/
        $this->appendWebRoute($entity, $pluralKey);
        $this->appendApiRoute($entity, $pluralKey);

        $this->newLine();
        $this->info("Module [{$entity}] generated successfully!");
        $this->comment("All Model, Migration, Repository, Service, Controllers, 5 Blade Views, and Web/API routes have been created and registered.");

        return Command::SUCCESS;
    }

    protected function generateModel(
        string $entity,
        string $tableName,
        bool $isStandard = true,
        array $imageFields = [],
        array $fileFields = [],
        array $wysiwygFields = []
    ): void {
        $path = app_path("Models/{$entity}.php");
        if (File::exists($path)) {
            $this->warn("Model {$entity}.php already exists. Skipping.");
            return;
        }

        if ($tableName && Schema::hasTable($tableName)) {
            $tableColumns = Schema::getColumnListing($tableName);
            $fillableList = array_values(array_filter(
                $tableColumns,
                fn($col) => !in_array($col, ['created_at', 'updated_at'])
            ));
        } else {
            $fillableList = ['id', 'name', 'description'];
            foreach ($wysiwygFields as $wf) {
                if (!in_array($wf, $fillableList)) {
                    $fillableList[] = $wf;
                }
            }
            foreach ($imageFields as $img) {
                if (!in_array($img, $fillableList)) {
                    $fillableList[] = $img;
                }
            }
            foreach ($fileFields as $file) {
                if (!in_array($file, $fillableList)) {
                    $fillableList[] = $file;
                }
            }
            if ($isStandard) {
                $fillableList = array_values(array_unique(array_merge($fillableList, [
                    'is_published',
                    'published_at',
                    'published_by',
                    'published_by_name',
                ])));
            }
            $fillableList = array_values(array_unique(array_merge($fillableList, [
                'is_active',
                'created_by',
                'updated_by',
            ])));
        }

        $fillableStr = implode("\n", array_map(fn($f) => "        '{$f}',", $fillableList));

        $castsLines = ["            'is_active' => 'boolean',"];
        if ($isStandard) {
            $castsLines[] = "            'is_published' => 'boolean',";
            $castsLines[] = "            'published_at' => 'datetime',";
        }
        $castsStr = implode("\n", $castsLines);

        $content = <<<PHP
<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class {$entity} extends Model
{
    use HasFactory, HasUuids;

    protected \$table = '{$tableName}';
    protected \$keyType = 'string';
    public \$incrementing = false;

    protected \$fillable = [
{$fillableStr}
    ];

    protected function casts(): array
    {
        return [
{$castsStr}
        ];
    }

    /**
     * User who created the record.
     */
    public function creator()
    {
        return \$this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * User who last updated the record.
     */
    public function updater()
    {
        return \$this->belongsTo(User::class, 'updated_by', 'id');
    }
}
PHP;

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info("Created: app/Models/{$entity}.php");
    }

    protected function generateMigration(
        string $tableName,
        string $entity,
        bool $isStandard = true,
        array $imageFields = [],
        array $fileFields = [],
        array $wysiwygFields = []
    ): void {
        $timestamp = date('Y_m_d_His');
        $fileName = "{$timestamp}_create_{$tableName}_table.php";
        $path = database_path("migrations/{$fileName}");

        $extraColumns = [];
        foreach ($wysiwygFields as $wf) {
            if ($wf !== 'description') {
                $extraColumns[] = "                \$table->longText('{$wf}')->nullable();";
            }
        }
        foreach ($imageFields as $img) {
            $extraColumns[] = "                \$table->string('{$img}')->nullable();";
        }
        foreach ($fileFields as $file) {
            $extraColumns[] = "                \$table->string('{$file}')->nullable();";
        }
        if ($isStandard) {
            $extraColumns[] = "                \$table->boolean('is_published')->default(true);";
            $extraColumns[] = "                \$table->timestamp('published_at')->nullable();";
            $extraColumns[] = "                \$table->uuid('published_by')->nullable();";
            $extraColumns[] = "                \$table->string('published_by_name', 200)->nullable();";
        }
        $extraColumnsStr = !empty($extraColumns) ? "\n" . implode("\n", $extraColumns) : '';

        $content = <<<PHP
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('{$tableName}')) {
            Schema::create('{$tableName}', function (Blueprint \$table) {
                \$table->uuid('id')->primary();
                \$table->string('name');
                \$table->text('description')->nullable();{$extraColumnsStr}
                \$table->boolean('is_active')->default(true);
                \$table->uuid('created_by')->nullable();
                \$table->uuid('updated_by')->nullable();
                \$table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('{$tableName}');
    }
};
PHP;

        File::put($path, $content);
        $this->info("Created: database/migrations/{$fileName}");
    }

    protected function generateRepository(string $entity): void
    {
        $path = app_path("Repositories/Sql/Sql{$entity}Repository.php");
        if (File::exists($path)) {
            $this->warn("Repository Sql{$entity}Repository.php already exists. Skipping.");
            return;
        }

        $content = <<<PHP
<?php

namespace App\Repositories\Sql;

use App\Models\\{$entity};

class Sql{$entity}Repository extends SqlBaseRepository
{
    public function __construct({$entity} \$model)
    {
        parent::__construct(\$model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int \$id
     * @return {$entity}|null
     */
    public function find(string|int \$id): ?\Illuminate\Database\Eloquent\Model
    {
        return \$this->model->newQuery()
            ->with(['creator', 'updater'])
            ->where('id', \$id)
            ->where('is_active', true)
            ->first();
    }
}
PHP;

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info("Created: app/Repositories/Sql/Sql{$entity}Repository.php");
    }

    protected function generateService(
        string $entity,
        string $pluralTitle,
        array $imageFields = [],
        array $fileFields = []
    ): void {
        $path = app_path("Services/{$entity}Service.php");
        if (File::exists($path)) {
            $this->warn("Service {$entity}Service.php already exists. Skipping.");
            return;
        }

        $moduleCode = strtolower(Str::snake($entity));
        $uploadFields = array_values(array_unique(array_merge($imageFields, $fileFields)));

        $uploadMethods = '';
        if (!empty($uploadFields)) {
            $fieldsExport = implode("\n", array_map(fn($f) => "            '{$f}',", $uploadFields));
            $uploadMethods = <<<PHP

    public function create(array \$data): array
    {
        \$uploadService = app(\\App\\Services\\UploadService::class);
        \$uploadFields = [
{$fieldsExport}
        ];

        foreach (\$uploadFields as \$field) {
            if (isset(\$data[\$field])) {
                \$data[\$field] = \$uploadService->finalizeUpload(\$data[\$field]);
            }
        }

        return parent::create(\$data);
    }

    public function update(string|int \$id, array \$data): array
    {
        \$uploadService = app(\\App\\Services\\UploadService::class);
        \$uploadFields = [
{$fieldsExport}
        ];

        foreach (\$uploadFields as \$field) {
            if (isset(\$data[\$field])) {
                \$data[\$field] = \$uploadService->finalizeUpload(\$data[\$field]);
            }
        }

        return parent::update(\$id, \$data);
    }
PHP;
        }

        $content = <<<PHP
<?php

namespace App\Services;

use App\Repositories\Sql\Sql{$entity}Repository;

class {$entity}Service extends BaseService
{
    protected Sql{$entity}Repository \${$entity}Repository;

    public function __construct(Sql{$entity}Repository \${$entity}Repository)
    {
        parent::__construct(\${$entity}Repository);
        \$this->{$entity}Repository = \${$entity}Repository;
    }
{$uploadMethods}
    public function findModuleCode(): string
    {
        return '{$moduleCode}';
    }

    public function findModuleName(): string
    {
        return '{$pluralTitle}';
    }
}
PHP;

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info("Created: app/Services/{$entity}Service.php");
    }

    protected function generateApiController(string $entity, string $moduleKey): void
    {
        $path = app_path("Http/Controllers/Api/{$entity}Controller.php");
        if (File::exists($path)) {
            $this->warn("API Controller Api/{$entity}Controller.php already exists. Skipping.");
            return;
        }

        $serviceVar = lcfirst($entity) . 'Service';

        $content = <<<PHP
<?php

namespace App\Http\Controllers\Api;

use App\Services\\{$entity}Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class {$entity}Controller extends BaseController
{
    protected {$entity}Service \${$serviceVar};

    public function __construct({$entity}Service \${$serviceVar})
    {
        \$this->{$serviceVar} = \${$serviceVar};
    }

    public function index(): JsonResponse
    {
        if (!\$this->{$serviceVar}->can('can_read')) {
            return \$this->sendError('Unauthorized access.', [], 403);
        }

        \$res = \$this->{$serviceVar}->all();
        return \$this->sendResponse(\$res['message'], \$res['data']);
    }

    public function show(string \$id): JsonResponse
    {
        if (!\$this->{$serviceVar}->can('can_read')) {
            return \$this->sendError('Unauthorized access.', [], 403);
        }

        \$res = \$this->{$serviceVar}->find(\$id);

        if (!\$res['success']) {
            return \$this->sendError(\$res['message'], [], 404);
        }

        return \$this->sendResponse(\$res['message'], \$res['data']);
    }

    public function store(Request \$request): JsonResponse
    {
        if (!\$this->{$serviceVar}->can('can_create')) {
            return \$this->sendError('Unauthorized access.', [], 403);
        }

        // ponytail: no validation on create
        \$res = \$this->{$serviceVar}->create(\$request->all());
        return \$this->sendResponse(\$res['message'], \$res['data'], 201);
    }

    public function update(Request \$request, string \$id): JsonResponse
    {
        if (!\$this->{$serviceVar}->can('can_update')) {
            return \$this->sendError('Unauthorized access.', [], 403);
        }

        // ponytail: no validation on update
        \$res = \$this->{$serviceVar}->update(\$id, \$request->all());

        if (!\$res['success']) {
            return \$this->sendError(\$res['message'], [], 404);
        }

        return \$this->sendResponse(\$res['message'], \$res['data']);
    }

    public function destroy(string \$id): JsonResponse
    {
        if (!\$this->{$serviceVar}->can('can_delete')) {
            return \$this->sendError('Unauthorized access.', [], 403);
        }

        \$res = \$this->{$serviceVar}->delete(\$id);

        if (!\$res['success']) {
            return \$this->sendError(\$res['message'], [], 404);
        }

        return \$this->sendResponse(\$res['message']);
    }
}
PHP;

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info("Created: app/Http/Controllers/Api/{$entity}Controller.php");
    }

    protected function generateWebController(
        string $entity,
        string $moduleKey,
        string $pluralKey,
        string $titleName,
        string $pluralTitle,
        ?string $tableName = null,
        bool $isStandard = true,
        array $imageFields = []
    ): void {
        $path = app_path("Http/Controllers/Web/{$entity}Controller.php");
        if (File::exists($path)) {
            $this->warn("Web Controller Web/{$entity}Controller.php already exists. Skipping.");
            return;
        }

        $serviceVar = lcfirst($entity) . 'Service';

        // Introspect table columns
        $columns = [];
        if ($tableName && Schema::hasTable($tableName)) {
            $columns = Schema::getColumnListing($tableName);
        }
        $excluded = ['id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'is_active'];
        $modelColumns = array_values(array_filter($columns, fn($col) => !in_array($col, $excluded)));
        if (empty($modelColumns)) {
            $modelColumns = ['name', 'description'];
        }
        foreach ($imageFields as $img) {
            if (!in_array($img, $modelColumns)) {
                $modelColumns[] = $img;
            }
        }
        if ($isStandard) {
            foreach (['is_published', 'published_at', 'published_by_name'] as $pubCol) {
                if (!in_array($pubCol, $modelColumns)) {
                    $modelColumns[] = $pubCol;
                }
            }
        }

        $allowedSortList = array_values(array_unique(array_merge($modelColumns, ['created_at', 'is_active'])));
        $allowedSortStr = var_export($allowedSortList, true);
        $searchColumnsStr = var_export($modelColumns, true);

        // Build mapping array for ajax item
        $firstCol = $modelColumns[0] ?? 'name';
        $itemMappingLines = [];
        foreach ($modelColumns as $col) {
            if (in_array($col, $imageFields)) {
                $itemMappingLines[] = "                '{$col}' => \$item->{$col} ?? '-',";
                $itemMappingLines[] = "                '{$col}_html' => show_image(\$item->{$col}, 50, 50),";
            } elseif ($col === 'is_published') {
                $itemMappingLines[] = "                'is_published' => (bool) \$item->is_published,";
                $itemMappingLines[] = "                'is_published_html' => \$item->is_published\n"
                    . "                    ? '<span class=\"badge success dot\">' . (__('general.published') ?? 'Published') . '</span>'\n"
                    . "                    : '<span class=\"badge dot\" style=\"color:var(--t-light)\">' . (__('general.draft') ?? 'Draft') . '</span>',";
            } elseif ($col === 'published_at') {
                $itemMappingLines[] = "                'published_at' => \$item->published_at ? \\Illuminate\\Support\\Carbon::parse(\$item->published_at)->format('Y-m-d H:i') : '-',";
            } else {
                $itemMappingLines[] = "                '{$col}' => \$item->{$col} ?? '-',";
            }
        }
        $itemMappingStr = implode("\n", $itemMappingLines);

        $content = <<<PHP
<?php

namespace App\Http\Controllers\Web;

use App\Facades\ModuleAccess;
use App\Http\Controllers\Controller;
use App\Services\\{$entity}Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class {$entity}Controller extends Controller
{
    protected {$entity}Service \${$serviceVar};

    public function __construct({$entity}Service \${$serviceVar})
    {
        \$this->{$serviceVar} = \${$serviceVar};
    }

    /**
     * Display client-side datatable list view.
     */
    public function index(Request \$request): View
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        \$user = Auth::user();
        \$result = \$this->{$serviceVar}->all();

        return view('admin.sections.{$pluralKey}.{$pluralKey}_list', [
            'items'       => \$result['data'],
            'moduleName'  => \$this->{$serviceVar}->findModuleName(),
            'moduleCode'  => \$this->{$serviceVar}->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode(\$user?->m_role_id, \$this->{$serviceVar}->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => '{$pluralTitle}', 'url' => route('admin.{$pluralKey}.index')],
            ],
        ]);
    }

    /**
     * Display server-side ajax datatable list view.
     */
    public function listAjaxView(Request \$request): View
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        \$user = Auth::user();

        return view('admin.sections.{$pluralKey}.{$pluralKey}_list_ajax', [
            'moduleName'  => \$this->{$serviceVar}->findModuleName(),
            'moduleCode'  => \$this->{$serviceVar}->findModuleCode(),
            'access'      => ModuleAccess::findByMRoleIdByMCMSModuleCode(\$user?->m_role_id, \$this->{$serviceVar}->findModuleCode()),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => '{$pluralTitle}', 'url' => route('admin.{$pluralKey}.index')],
                ['name' => 'Server-Side List', 'url' => route('admin.{$pluralKey}.list')],
            ],
            'ajaxEndpoint' => route('admin.{$pluralKey}.list.data'),
        ]);
    }

    /**
     * Handle Server-Side DataTable Ajax JSON request.
     */
    public function listAjaxData(Request \$request): JsonResponse
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_read')) {
            return response()->json(['message' => 'Unauthorized module access.'], 403);
        }

        \$perPage = (int) \$request->input('per_page', 15);
        \$search = \$request->input('search');
        \$orderBy = \$request->input('order_by', 'created_at');
        \$orderDir = strtolower(\$request->input('order_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        \$allowedSort = {$allowedSortStr};
        if (!in_array(\$orderBy, \$allowedSort)) {
            \$orderBy = 'created_at';
        }

        \$searchColumns = {$searchColumnsStr};

        \$user = Auth::user();
        \$access = ModuleAccess::findByMRoleIdByMCMSModuleCode(\$user?->m_role_id, \$this->{$serviceVar}->findModuleCode());

        \$res = \$this->{$serviceVar}->paginate(\$perPage, \$search, \$searchColumns, \$orderBy, \$orderDir);
        \$paginator = \$res['data'];

        \$items = collect(\$paginator->items())->map(function (\$item, \$idx) use (\$access) {
            \$initials = strtoupper(substr(\$item->{$firstCol} ?? 'I', 0, 2));
            \$avatarClass = 'ma-' . ((\$idx % 6) + 1);

            \$actionsParts = [];
            if (!empty(\$access->can_read)) {
                \$actionsParts[] = btn_detail(route('admin.{$pluralKey}.show', \$item->id), 'View details');
            }
            if (!empty(\$access->can_update)) {
                \$actionsParts[] = btn_edit(route('admin.{$pluralKey}.edit', \$item->id), 'Edit {$titleName}');
            }
            if (!empty(\$access->can_delete)) {
                \$actionsParts[] = btn_delete(route('admin.{$pluralKey}.destroy', \$item->id), null, 'Delete {$titleName}', null, \$item->{$firstCol} ?? '{$titleName}');
            }

            \$actionsHtml = '<div class="data-cell-actions" style="justify-content: flex-end;">'
                . implode(' ', \$actionsParts)
                . '</div>';

            return [
                'id'           => \$item->id,
                'short_id'     => substr(\$item->id, 0, 8) . '…',
{$itemMappingStr}
                'is_active'    => (bool) \$item->is_active,
                'status_html'  => \$item->is_active
                    ? '<span class="badge success dot">' . __('label.active') . '</span>'
                    : '<span class="badge dot" style="color:var(--t-light)">' . __('label.inactive') . '</span>',
                'initials'     => \$initials,
                'avatar_class' => \$avatarClass,
                'detail_url'   => route('admin.{$pluralKey}.show', \$item->id),
                'created_at'   => \$item->created_at ? \$item->created_at->format('M d · H:i') : '-',
                'actions'      => \$actionsHtml,
            ];
        });

        return response()->json([
            'draw'            => (int) \$request->input('draw', 1),
            'recordsTotal'    => \$paginator->total(),
            'recordsFiltered' => \$paginator->total(),
            'data'            => \$items,
            'current_page'    => \$paginator->currentPage(),
            'last_page'       => \$paginator->lastPage(),
            'per_page'        => \$paginator->perPage(),
            'from'            => \$paginator->firstItem() ?? 0,
            'to'              => \$paginator->lastItem() ?? 0,
            'total'           => \$paginator->total(),
        ]);
    }

    public function add(): View
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        return view('admin.sections.{$pluralKey}.{$pluralKey}_add', [
            'moduleName'  => \$this->{$serviceVar}->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => '{$pluralTitle}', 'url' => route('admin.{$pluralKey}.index')],
                ['name' => 'Add {$titleName}', 'url' => route('admin.{$pluralKey}.add')],
            ],
        ]);
    }

    public function show(string \$id): View
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_read')) {
            abort(403, 'Unauthorized module access.');
        }

        \$res = \$this->{$serviceVar}->find(\$id);
        if (!\$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.{$pluralKey}.{$pluralKey}_detail', [
            'item'        => \$res['data'],
            'moduleName'  => \$this->{$serviceVar}->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => '{$pluralTitle}', 'url' => route('admin.{$pluralKey}.index')],
                ['name' => '{$titleName} Details', 'url' => route('admin.{$pluralKey}.show', \$id)],
            ],
        ]);
    }

    public function edit(string \$id): View
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        \$res = \$this->{$serviceVar}->find(\$id);
        if (!\$res['success']) {
            abort(404, 'Record not found.');
        }

        return view('admin.sections.{$pluralKey}.{$pluralKey}_edit', [
            'item'        => \$res['data'],
            'moduleName'  => \$this->{$serviceVar}->findModuleName(),
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => '{$pluralTitle}', 'url' => route('admin.{$pluralKey}.index')],
                ['name' => 'Edit {$titleName}', 'url' => route('admin.{$pluralKey}.edit', \$id)],
            ],
        ]);
    }

    public function store(Request \$request): RedirectResponse
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_create')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on create
        \$this->{$serviceVar}->create(\$request->all());

        return redirect()->route('admin.{$pluralKey}.index')->with('success', __('message.created_success'));
    }

    public function update(Request \$request, string \$id): RedirectResponse
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_update')) {
            abort(403, 'Unauthorized module access.');
        }

        // ponytail: no validation on update
        \$this->{$serviceVar}->update(\$id, \$request->all());

        return redirect()->route('admin.{$pluralKey}.index')->with('success', __('message.updated_success'));
    }

    public function destroy(string \$id): RedirectResponse
    {
        if (!ModuleAccess::can(\$this->{$serviceVar}->findModuleCode(), 'can_delete')) {
            abort(403, 'Unauthorized module access.');
        }

        \$res = \$this->{$serviceVar}->delete(\$id);
        if (!\$res['success']) {
            return redirect()->route('admin.{$pluralKey}.index')->with('error', \$res['message']);
        }

        return redirect()->route('admin.{$pluralKey}.index')->with('success', __('message.deleted_success'));
    }
}
PHP;

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $content);
        $this->info("Created: app/Http/Controllers/Web/{$entity}Controller.php");
    }

    protected function generateViews(
        string $moduleKey,
        string $pluralKey,
        string $titleName,
        string $pluralTitle,
        ?string $tableName = null,
        bool $isStandard = true,
        array $imageFields = [],
        array $fileFields = [],
        array $wysiwygFields = [],
        array $datePickerFields = [],
        array $dateTimePickerFields = [],
        array $mandatoryFields = [],
        array $readOnlyFields = [],
        array $hiddenFields = [],
        array $notUsedFields = []
    ): void {
        $dir = resource_path("views/admin/sections/{$pluralKey}");
        File::ensureDirectoryExists($dir);

        // Introspect table columns if table exists
        $columns = [];
        if ($tableName && Schema::hasTable($tableName)) {
            $columns = Schema::getColumnListing($tableName);
        }

        // Exclude default fields: id, created_at, created_by, updated_at, updated_by, is_active + not_used
        $excluded = array_merge(['id', 'created_at', 'created_by', 'updated_at', 'updated_by', 'is_active'], $notUsedFields);
        $formColumns = array_values(array_filter($columns, fn($col) => !in_array($col, $excluded)));

        if (empty($formColumns)) {
            $formColumns = ['name', 'description'];
        }

        // Append explicitly requested WYSIWYG, image, file, date & datetime fields
        foreach (array_merge($wysiwygFields, $imageFields, $fileFields, $datePickerFields, $dateTimePickerFields) as $extraCol) {
            if (!in_array($extraCol, $notUsedFields) && !in_array($extraCol, $formColumns)) {
                $formColumns[] = $extraCol;
            }
        }

        // Append standard publishing fields if standard mode is enabled
        if ($isStandard) {
            foreach (['is_published', 'published_at', 'published_by', 'published_by_name'] as $pubCol) {
                if (!in_array($pubCol, $formColumns)) {
                    $formColumns[] = $pubCol;
                }
            }
        }

        // Columns for list views (exclude published_by UUID)
        $listColumns = array_values(array_filter($formColumns, fn($col) => $col !== 'published_by'));

        // Build table headers and row cells dynamically
        $firstCol = $listColumns[0] ?? 'name';
        $thList = [];
        $tdList = [];
        $ajaxThList = [];
        $ajaxTdList = [];

        foreach ($listColumns as $idx => $col) {
            $colTitle = Str::headline($col);
            $colPos = $idx + 1;
            $sortTypeAttr = Str::contains($col, ['number', 'order', 'sort', 'price', 'total', 'count', 'qty', 'amount']) ? ' data-type="number"' : '';
            $sortIcon = '<span class="sort"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></span>';

            if ($idx === 0) {
                $thList[] = "                            <th class=\"is-sortable\" data-col=\"{$colPos}\"{$sortTypeAttr} style=\"cursor:pointer;\">{$colTitle} {$sortIcon}</th>";
                $tdList[] = "                                <td>\n"
                    . "                                    <div class=\"data-cell-user\">\n"
                    . "                                        <div class=\"av {{ \$avatarClass }}\">{{ \$initials }}</div>\n"
                    . "                                        <div class=\"data-cell-user-meta\">\n"
                    . "                                            <div class=\"data-cell-user-name\">\n"
                    . "                                                <a href=\"{{ route('admin.{$pluralKey}.show', \$item->id) }}\" style=\"color:inherit;text-decoration:none;font-weight:600;\">\n"
                    . "                                                    {{ \$item->{$col} ?? '-' }}\n"
                    . "                                                </a>\n"
                    . "                                            </div>\n"
                    . "                                        </div>\n"
                    . "                                    </div>\n"
                    . "                                </td>";

                $ajaxThList[] = "                            <th class=\"is-sortable\" data-sort=\"{$col}\" style=\"cursor:pointer;\">\n"
                    . "                                {$colTitle} <span class=\"sort\"><svg viewBox=\"0 0 24 24\"><path d=\"m6 9 6 6 6-6\"/></svg></span>\n"
                    . "                            </th>";
                $ajaxTdList[] = "                    <td>\n"
                    . "                        <div class=\"data-cell-user\">\n"
                    . "                            <div class=\"av \${item.avatar_class}\">\${item.initials}</div>\n"
                    . "                            <div class=\"data-cell-user-meta\">\n"
                    . "                                <div class=\"data-cell-user-name\">\n"
                    . "                                    <a href=\"\${item.detail_url}\" style=\"color:inherit;text-decoration:none;font-weight:600;\">\n"
                    . "                                        \${item.{$col} ?? '-'}\n"
                    . "                                    </a>\n"
                    . "                                </div>\n"
                    . "                            </div>\n"
                    . "                        </div>\n"
                    . "                    </td>";
            } elseif (in_array($col, $imageFields)) {
                $thList[] = "                            <th class=\"is-sortable\" data-col=\"{$colPos}\" style=\"cursor:pointer;\">{$colTitle} {$sortIcon}</th>";
                $tdList[] = "                                <td>{!! show_image(\$item->{$col}, 50, 50) !!}</td>";
                $ajaxThList[] = "                            <th>{$colTitle}</th>";
                $ajaxTdList[] = "                    <td>\${item.{$col}_html ?? '-'}</td>";
            } elseif ($col === 'is_published') {
                $thList[] = "                            <th class=\"is-sortable\" data-col=\"{$colPos}\" style=\"cursor:pointer;\">{{ __('general.is_published') }} {$sortIcon}</th>";
                $tdList[] = "                                <td>\n"
                    . "                                    @if(\$item->is_published)\n"
                    . "                                        <span class=\"badge success dot\">{{ __('general.published') ?? 'Published' }}</span>\n"
                    . "                                    @else\n"
                    . "                                        <span class=\"badge dot\" style=\"color:var(--t-light)\">{{ __('general.draft') ?? 'Draft' }}</span>\n"
                    . "                                    @endif\n"
                    . "                                </td>";
                $ajaxThList[] = "                            <th class=\"is-sortable\" data-sort=\"{$col}\" style=\"cursor:pointer;\">\n"
                    . "                                {{ __('general.is_published') }} <span class=\"sort\"><svg viewBox=\"0 0 24 24\"><path d=\"m6 9 6 6 6-6\"/></svg></span>\n"
                    . "                            </th>";
                $ajaxTdList[] = "                    <td>\${item.is_published_html ?? '-'}</td>";
            } else {
                $thList[] = "                            <th class=\"is-sortable\" data-col=\"{$colPos}\"{$sortTypeAttr} style=\"cursor:pointer;\">{$colTitle} {$sortIcon}</th>";
                $tdList[] = "                                <td>{{ \$item->{$col} ?? '-' }}</td>";
                $ajaxThList[] = "                            <th class=\"is-sortable\" data-sort=\"{$col}\" style=\"cursor:pointer;\">\n"
                    . "                                {$colTitle} <span class=\"sort\"><svg viewBox=\"0 0 24 24\"><path d=\"m6 9 6 6 6-6\"/></svg></span>\n"
                    . "                            </th>";
                $ajaxTdList[] = "                    <td>\${item.{$col} ?? '-'}</td>";
            }
        }

        $thHtml = implode("\n", $thList);
        $tdHtml = implode("\n", $tdList);
        $ajaxThHtml = implode("\n", $ajaxThList);
        $ajaxTdHtml = implode("\n", $ajaxTdList);
        $colCount = count($listColumns) + 2; // + checkbox + actions

        // Sticky table columns CSS (when standard mode is enabled)
        $listStickyCss = '';
        $ajaxStickyCss = '';
        $listTableWrapOpen = '<div style="overflow-x:auto;margin:0 -22px">';
        $listTableTag = '<table class="data-table" id="dataTable" style="margin:0 22px;min-width:900px">';
        $ajaxTableWrapOpen = '<div style="overflow-x:auto;margin:0 -22px">';
        $ajaxTableTag = '<table class="data-table" id="ajaxTable" style="margin:0 22px;min-width:900px">';

        if ($isStandard) {
            $listStickyCss = $this->buildStickyTableCss('#dataTable');
            $ajaxStickyCss = $this->buildStickyTableCss('#ajaxTable');
            $listTableWrapOpen = '<div class="table-scroll-container">';
            $listTableTag = '<table class="data-table" id="dataTable">';
            $ajaxTableWrapOpen = '<div class="table-scroll-container">';
            $ajaxTableTag = '<table class="data-table" id="ajaxTable">';
        }

        $listFile = "{$dir}/{$pluralKey}_list.blade.php";
        if (!File::exists($listFile)) {
            $listContent = <<<BLADE
@extends('admin.layouts.theme', [
    'title' => '{$pluralTitle}',
    'activeMenu' => '{$pluralKey}',
    'breadcrumbsText' => 'Workspace | {$pluralTitle}'
])

@section('css'){$listStickyCss}
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Management</span>
            <h1 class="hero-title">{$pluralTitle}</h1>
            <p class="hero-sub">Manage and browse {$pluralTitle} records.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.{$pluralKey}.list') }}" class="btn btn--ghost">
                Switch to Ajax List
            </a>
            @if(!empty(\$access->can_create))
            {{ btn_add(route('admin.{$pluralKey}.add')) }}
            @endif
        </div>
    </section>

    @if(session('success'))
        <div class="alert success" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
            <div class="body">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert danger" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            <div class="body">{{ session('error') }}</div>
        </div>
    @endif

    <div class="grid">
        <section class="col-12 card">
            <div class="data-toolbar">
                <div class="data-toolbar-left">
                    <div class="input-icon" style="flex:1;max-width:320px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                        </span>
                        <input id="searchInput" class="input" type="search" placeholder="Search {$pluralTitle}...">
                    </div>
                    <span class="badge primary">{{ count(\$items) }} items</span>
                </div>
                <div class="data-toolbar-right">
                    <span class="badge success dot" style="font-size:12px;padding:6px 12px;">Active Records Only</span>
                </div>
            </div>

            {$listTableWrapOpen}
                {$listTableTag}
                    <thead>
                        <tr>
                            <th style="width:32px">
                                <label class="check"><input type="checkbox" id="selectAll"><span class="box"></span></label>
                            </th>
{$thHtml}
                            <th style="text-align:right">{{ __('label.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\$items as \$index => \$item)
                            @php
                                \$initials = strtoupper(substr(\$item->{$firstCol} ?? 'I', 0, 2));
                                \$avatarClass = 'ma-' . ((\$index % 6) + 1);
                            @endphp
                            <tr class="data-row" data-name="{{ strtolower(\$item->{$firstCol} ?? '') }}">
                                <td>
                                    <label class="check"><input type="checkbox" class="row-checkbox"><span class="box"></span></label>
                                </td>
{$tdHtml}
                                <td>
                                    <div class="data-cell-actions" style="justify-content: flex-end;">
                                        @if(!empty(\$access->can_read))
                                        {{ btn_detail(route('admin.{$pluralKey}.show', \$item->id), 'View details') }}
                                        @endif
                                        @if(!empty(\$access->can_update))
                                        {{ btn_edit(route('admin.{$pluralKey}.edit', \$item->id), 'Edit {$titleName}') }}
                                        @endif
                                        @if(!empty(\$access->can_delete))
                                        {{ btn_delete(route('admin.{$pluralKey}.destroy', \$item->id), null, 'Delete {$titleName}', null, \$item->{$firstCol} ?? '{$titleName}') }}
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{$colCount}" style="text-align:center;padding:32px;color:var(--t-light);">
                                    {{ __('message.not_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="data-foot">
                <div class="data-foot-info">
                    <span>Showing <strong style="color:var(--t-base)">{{ count(\$items) }}</strong> entries</span>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('#dataTable tbody tr.data-row');
    const selectAllCheckbox = document.getElementById('selectAll');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = (this.value || '').toLowerCase().trim();
            tableRows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                row.style.display = (!query || name.includes(query)) ? '' : 'none';
            });
        });
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            rowCheckboxes.forEach(cb => {
                cb.checked = selectAllCheckbox.checked;
                const row = cb.closest('tr');
                if (row) row.classList.toggle('is-selected', selectAllCheckbox.checked);
            });
        });
    }

    rowCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const row = cb.closest('tr');
            if (row) row.classList.toggle('is-selected', cb.checked);
        });
    });

    // Client-side column sorting (all data columns except Actions)
    const tbody = document.querySelector('#dataTable tbody');
    const sortableHeaders = document.querySelectorAll('#dataTable thead th.is-sortable');
    let currentSortCol = null;
    let currentSortDir = 'asc';

    sortableHeaders.forEach(th => {
        th.addEventListener('click', function () {
            const colIndex = parseInt(this.getAttribute('data-col'), 10);
            const sortType = this.getAttribute('data-type') || 'text';

            if (currentSortCol === colIndex) {
                currentSortDir = currentSortDir === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortCol = colIndex;
                currentSortDir = 'asc';
            }

            sortableHeaders.forEach(h => h.classList.remove('sorted-asc', 'sorted-desc'));
            this.classList.add(currentSortDir === 'asc' ? 'sorted-asc' : 'sorted-desc');

            const rows = Array.from(tbody.querySelectorAll('tr.data-row'));
            rows.sort((a, b) => {
                const cellA = a.children[colIndex];
                const cellB = b.children[colIndex];
                const valA = (cellA ? cellA.textContent : '').trim();
                const valB = (cellB ? cellB.textContent : '').trim();

                let cmp = 0;
                if (sortType === 'number') {
                    const numA = parseFloat(valA.replace(/[^0-9.-]+/g, '')) || 0;
                    const numB = parseFloat(valB.replace(/[^0-9.-]+/g, '')) || 0;
                    cmp = numA - numB;
                } else {
                    cmp = valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' });
                }

                return currentSortDir === 'asc' ? cmp : -cmp;
            });

            rows.forEach(row => tbody.appendChild(row));
        });
    });
});
</script>
@endsection
BLADE;
            File::put($listFile, $listContent);
            $this->info("Created: resources/views/admin/sections/{$pluralKey}/{$pluralKey}_list.blade.php");
        }

        // 2. List Ajax View (Server-side)
        $listAjaxFile = "{$dir}/{$pluralKey}_list_ajax.blade.php";
        if (!File::exists($listAjaxFile)) {
            $listAjaxContent = <<<BLADE
@extends('admin.layouts.theme', [
    'title' => '{$pluralTitle} (Server-Side Ajax)',
    'activeMenu' => '{$pluralKey}',
    'breadcrumbsText' => 'Workspace | {$pluralTitle} | Server-Side Ajax'
])

@section('css'){$ajaxStickyCss}
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Server-Side DataTable</span>
            <h1 class="hero-title">{$pluralTitle} <span class="badge solid primary" style="font-size:12px;vertical-align:middle;margin-left:8px;">AJAX</span></h1>
            <p class="hero-sub">Dynamic server-side pagination, search, and sorting powered by asynchronous JSON API.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.{$pluralKey}.index') }}" class="btn btn--ghost">
                Standard View
            </a>
            @if(!empty(\$access->can_create))
            {{ btn_add(route('admin.{$pluralKey}.add')) }}
            @endif
        </div>
    </section>

    @if(session('success'))
        <div class="alert success" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></span>
            <div class="body">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert danger" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            <div class="body">{{ session('error') }}</div>
        </div>
    @endif

    <div class="grid">
        <section class="col-12 card">
            <div class="data-toolbar">
                <div class="data-toolbar-left">
                    <div class="input-icon" style="flex:1;max-width:320px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                        </span>
                        <input id="ajaxSearchInput" class="input" type="search" placeholder="Search {$pluralTitle}...">
                    </div>
                    <span class="badge primary" id="ajaxTotalBadge">Loading…</span>
                    <span id="ajaxLoadingSpinner" style="display:none;font-size:12px;color:var(--t-light);">
                        Fetching…
                    </span>
                </div>
                <div class="data-toolbar-right">
                    <span class="badge success dot" style="font-size:12px;padding:6px 12px;">Active Records Only</span>

                    <button id="ajaxRefreshBtn" class="btn btn--ghost btn--icon" title="Refresh data" aria-label="Refresh">
                        <svg viewBox="0 0 24 24"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                    </button>
                </div>
            </div>

            {$ajaxTableWrapOpen}
                {$ajaxTableTag}
                    <thead>
                        <tr>
                            <th style="width:32px">
                                <label class="check"><input type="checkbox" id="ajaxSelectAll"><span class="box"></span></label>
                            </th>
{$ajaxThHtml}
                            <th style="text-align:right">{{ __('label.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody id="ajaxTableBody">
                        <tr>
                            <td colspan="{$colCount}" style="text-align:center;padding:32px;color:var(--t-light);">
                                Loading data from server…
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="data-foot">
                <div class="data-foot-info">
                    <span id="ajaxPagingInfo">Showing <strong style="color:var(--t-base)">0–0</strong> of <strong style="color:var(--t-base)">0</strong></span>
                    <select id="ajaxPerPageSelect" class="select" style="width:auto;padding:5px 24px 5px 8px;font-size:12px">
                        <option value="10">10 per page</option>
                        <option value="15" selected>15 per page</option>
                        <option value="25">25 per page</option>
                        <option value="50">50 per page</option>
                    </select>
                </div>
                <div class="pager" id="ajaxPaginationNav">
                </div>
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const endpoint = "{!\$ajaxEndpoint!}";
    const tbody = document.getElementById('ajaxTableBody');
    const searchInput = document.getElementById('ajaxSearchInput');
    const perPageSelect = document.getElementById('ajaxPerPageSelect');
    const totalBadge = document.getElementById('ajaxTotalBadge');
    const pagingInfo = document.getElementById('ajaxPagingInfo');
    const paginationNav = document.getElementById('ajaxPaginationNav');
    const spinner = document.getElementById('ajaxLoadingSpinner');
    const refreshBtn = document.getElementById('ajaxRefreshBtn');
    const selectAllCheckbox = document.getElementById('ajaxSelectAll');

    let state = {
        page: 1,
        per_page: 15,
        search: '',
        order_by: 'created_at',
        order_dir: 'desc'
    };

    let debounceTimer = null;

    function fetchTableData() {
        if (spinner) spinner.style.display = 'inline';

        const params = new URLSearchParams({
            page: state.page,
            per_page: state.per_page,
            search: state.search,
            order_by: state.order_by,
            order_dir: state.order_dir
        });

        fetch(`\${endpoint}?\${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error ' + res.status);
            return res.json();
        })
        .then(json => {
            renderTable(json);
            renderPagination(json);
            if (spinner) spinner.style.display = 'none';
        })
        .catch(err => {
            console.error('Ajax Table Error:', err);
            tbody.innerHTML = `<tr><td colspan="{$colCount}" style="text-align:center;padding:32px;color:var(--danger,#ef4444);">Failed to load data from server.</td></tr>`;
            if (spinner) spinner.style.display = 'none';
        });
    }

    function renderTable(response) {
        const rows = response.data || [];
        totalBadge.textContent = `\${response.total} items`;

        if (response.total === 0 || rows.length === 0) {
            tbody.innerHTML = `<tr><td colspan="{$colCount}" style="text-align:center;padding:32px;color:var(--t-light);">No records found.</td></tr>`;
            pagingInfo.innerHTML = `Showing <strong style="color:var(--t-base)">0</strong> of <strong style="color:var(--t-base)">0</strong>`;
            return;
        }

        pagingInfo.innerHTML = `Showing <strong style="color:var(--t-base)">\${response.from}–\${response.to}</strong> of <strong style="color:var(--t-base)">\${response.total}</strong>`;

        let html = '';
        rows.forEach(item => {
            html += `
                <tr class="data-row">
                    <td>
                        <label class="check"><input type="checkbox" class="ajax-row-check" value="\${item.id}"><span class="box"></span></label>
                    </td>
{$ajaxTdHtml}
                    <td>\${item.actions}</td>
                </tr>
            `;
        });

        tbody.innerHTML = html;

        const rowChecks = tbody.querySelectorAll('.ajax-row-check');
        rowChecks.forEach(cb => {
            cb.addEventListener('change', () => {
                const tr = cb.closest('tr');
                if (tr) tr.classList.toggle('is-selected', cb.checked);
            });
        });
    }

    function renderPagination(response) {
        const currentPage = response.current_page;
        const lastPage = response.last_page;

        if (lastPage <= 1) {
            paginationNav.innerHTML = '';
            return;
        }

        let navHtml = '';
        const prevDisabled = currentPage <= 1 ? 'disabled="disabled"' : '';
        navHtml += `<button class="pager-btn" \${prevDisabled} data-page="\${currentPage - 1}" aria-label="Previous">
            <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
        </button>`;

        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(lastPage, currentPage + 2);

        if (startPage > 1) {
            navHtml += `<button class="pager-btn" data-page="1">1</button>`;
            if (startPage > 2) navHtml += `<button class="pager-btn" disabled>…</button>`;
        }

        for (let p = startPage; p <= endPage; p++) {
            const activeClass = p === currentPage ? 'is-active' : '';
            navHtml += `<button class="pager-btn \${activeClass}" data-page="\${p}">\${p}</button>`;
        }

        if (endPage < lastPage) {
            if (endPage < lastPage - 1) navHtml += `<button class="pager-btn" disabled>…</button>`;
            navHtml += `<button class="pager-btn" data-page="\${lastPage}">\${lastPage}</button>`;
        }

        const nextDisabled = currentPage >= lastPage ? 'disabled="disabled"' : '';
        navHtml += `<button class="pager-btn" \${nextDisabled} data-page="\${currentPage + 1}" aria-label="Next">
            <svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
        </button>`;

        paginationNav.innerHTML = navHtml;

        paginationNav.querySelectorAll('.pager-btn:not([disabled])').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetPage = parseInt(btn.getAttribute('data-page'));
                if (targetPage && targetPage !== state.page) {
                    state.page = targetPage;
                    fetchTableData();
                }
            });
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                state.search = searchInput.value.trim();
                state.page = 1;
                fetchTableData();
            }, 300);
        });
    }

    if (perPageSelect) {
        perPageSelect.addEventListener('change', () => {
            state.per_page = parseInt(perPageSelect.value);
            state.page = 1;
            fetchTableData();
        });
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', () => {
            fetchTableData();
        });
    }

    document.querySelectorAll('#ajaxTable th.is-sortable').forEach(th => {
        th.addEventListener('click', () => {
            const field = th.getAttribute('data-sort');
            if (state.order_by === field) {
                state.order_dir = state.order_dir === 'asc' ? 'desc' : 'asc';
            } else {
                state.order_by = field;
                state.order_dir = 'asc';
            }

            document.querySelectorAll('#ajaxTable th.is-sortable').forEach(col => {
                col.classList.remove('sorted-asc', 'sorted-desc');
            });
            th.classList.add(state.order_dir === 'asc' ? 'sorted-asc' : 'sorted-desc');

            state.page = 1;
            fetchTableData();
        });
    });

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', () => {
            const checks = tbody.querySelectorAll('.ajax-row-check');
            checks.forEach(c => {
                c.checked = selectAllCheckbox.checked;
                const tr = c.closest('tr');
                if (tr) tr.classList.toggle('is-selected', selectAllCheckbox.checked);
            });
        });
    }

    fetchTableData();
});
</script>
@endsection
BLADE;
            File::put($listAjaxFile, $listAjaxContent);
            $this->info("Created: resources/views/admin/sections/{$pluralKey}/{$pluralKey}_list_ajax.blade.php");
        }

        // Build Add form fields (exclude auto-filled published_by and published_by_name)
        $addFieldsHtml = "";
        foreach ($formColumns as $col) {
            if (in_array($col, ['published_by', 'published_by_name'])) {
                continue;
            }
            if (in_array($col, $hiddenFields)) {
                $addFieldsHtml .= "\n                    <input type=\"hidden\" id=\"{$col}\" name=\"{$col}\" value=\"{{ old('{$col}') }}\">";
                continue;
            }
            $colLabel = Str::headline($col);
            $spanClass = ($col === 'description' || in_array($col, $wysiwygFields) || count($formColumns) === 1) ? ' span-2' : '';
            $isMandatory = !empty($mandatoryFields) ? in_array($col, $mandatoryFields) : !in_array($col, array_merge(['description', 'is_published', 'published_at'], $wysiwygFields, $imageFields, $fileFields));
            $reqMark = $isMandatory ? ' <span class="req">*</span>' : '';
            $reqAttr = $isMandatory ? ' required' : '';
            $roAttr = in_array($col, $readOnlyFields) ? ' readonly' : '';

            if (in_array($col, $imageFields)) {
                $addFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="file_{$col}">
                            {$colLabel}
                        </label>
                        <div id="preview_{$col}" class="upload-preview-container">
                            @if(old('{$col}'))
                                @php \$currentImg = \\Illuminate\\Support\\Str::startsWith(old('{$col}'), ['http://', 'https://', '//']) ? old('{$col}') : asset(old('{$col}')); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <a href="{{ \$currentImg }}" class="glightbox" data-gallery="{$pluralKey}-add-images" data-title="{$colLabel}" style="display:inline-block; line-height:0; text-decoration:none;">
                                        <img src="{{ \$currentImg }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                    </a>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                        <a href="{{ \$currentImg }}" class="glightbox" data-gallery="{$pluralKey}-add-images" data-title="{$colLabel}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </span>
                            <input type="file" id="file_{$col}" class="input upload_file @error('{$col}') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('{$moduleKey}', '{$col}', ['preview' => '#preview_{$col}', 'setvalue' => '#{$col}']) !!}>
                        </div>
                        <input type="hidden" id="{$col}" name="{$col}" value="{{ old('{$col}') }}">
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif (in_array($col, $fileFields)) {
                $addFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="file_{$col}">
                            {$colLabel}
                        </label>
                        <div id="preview_{$col}" class="upload-preview-container">
                            @if(old('{$col}'))
                                @php \$currentFile = old('{$col}'); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <div style="width:40px; height:40px; border-radius:6px; background:var(--bg-hover, #f1f5f9); display:flex; align-items:center; justify-content:center; color:var(--t-muted, #64748b);">
                                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    </div>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">File Ready</div>
                                        <a href="{{ \\Illuminate\\Support\\Str::startsWith(\$currentFile, ['http://', 'https://', '//']) ? \$currentFile : asset(\$currentFile) }}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">Download file</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </span>
                            <input type="file" id="file_{$col}" class="input upload_file @error('{$col}') is-invalid @enderror" accept=".pdf,.doc,.docx,.xls,.xlsx" {!! upload_setup_attrs('{$moduleKey}', '{$col}', ['preview' => '#preview_{$col}', 'setvalue' => '#{$col}']) !!}>
                        </div>
                        <input type="hidden" id="{$col}" name="{$col}" value="{{ old('{$col}') }}">
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif ($col === 'is_published') {
                $addFieldsHtml .= <<<HTML

                    <div class="field">
                        <label class="field-label" for="is_published">
                            {{ __('general.is_published') }}
                        </label>
                        <div>
                            <input type="hidden" name="is_published" value="0">
                            <label class="ui-switch">
                                <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', '1') == '1' ? 'checked' : '' }}>
                                <span class="ui-switch-track"></span>
                                <span class="ui-switch-label">{{ __('general.published') ?? 'Published' }}</span>
                            </label>
                        </div>
                        @error('is_published')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif ($col === 'published_at') {
                $addFieldsHtml .= <<<HTML

                    <div class="field" id="field_published_at">
                        <label class="field-label" for="published_at">
                            {{ __('general.published_at') }}
                        </label>
                        <input id="published_at" name="published_at" class="input @error('published_at') is-invalid @enderror" type="datetime-local" value="{{ old('published_at', now()->format('Y-m-d\\TH:i')) }}">
                        @error('published_at')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif (in_array($col, $datePickerFields)) {
                $addFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="{$col}">
                            {$colLabel}{$reqMark}
                        </label>
                        <input id="{$col}" name="{$col}" class="input @error('{$col}') is-invalid @enderror" type="date" value="{{ old('{$col}', now()->format('Y-m-d')) }}"{$reqAttr}{$roAttr}>
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif (in_array($col, $dateTimePickerFields)) {
                $addFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="{$col}">
                            {$colLabel}{$reqMark}
                        </label>
                        <input id="{$col}" name="{$col}" class="input @error('{$col}') is-invalid @enderror" type="datetime-local" value="{{ old('{$col}', now()->format('Y-m-d\\TH:i')) }}"{$reqAttr}{$roAttr}>
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif ($col === 'description' || in_array($col, $wysiwygFields)) {
                $addFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="{$col}">{$colLabel}{$reqMark}</label>
                        <textarea id="{$col}" name="{$col}" class="textarea @error('{$col}') is-invalid @enderror" placeholder="Optional details..."{$reqAttr}{$roAttr}>{{ old('{$col}') }}</textarea>
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } else {
                $addFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="{$col}">
                            {$colLabel}{$reqMark}
                        </label>
                        <input id="{$col}" name="{$col}" class="input @error('{$col}') is-invalid @enderror" type="text" placeholder="Enter {$colLabel}" value="{{ old('{$col}') }}"{$reqAttr}{$roAttr}>
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            }
        }

        $formExtraCss = '';
        if (!empty($wysiwygFields)) {
            $formExtraCss = "\n<link href=\"{{ asset('plugins/summernote/summernote-lite.min.css') }}\" rel=\"stylesheet\">";
        }

        $formExtraJs = '';
        $domReadyJsLines = [];
        if ($isStandard) {
            $domReadyJsLines[] = "    if (window.AppHelper && typeof window.AppHelper.initPublishedToggle === 'function') {\n"
                . "        window.AppHelper.initPublishedToggle('#is_published', '#published_at', '#field_published_at');\n"
                . "    }";
        }
        if (!empty($wysiwygFields)) {
            $formExtraJs .= "\n<script src=\"{{ asset('plugins/datatable/1.12.1/js/jquery.js') }}\"></script>";
            $formExtraJs .= "\n<script src=\"{{ asset('plugins/summernote/summernote-lite.min.js') }}\"></script>";

            $summernoteInits = [];
            foreach ($wysiwygFields as $wf) {
                $wfLabel = Str::headline($wf);
                $summernoteInits[] = "        $('#{$wf}').summernote({\n"
                    . "            placeholder: 'Enter {$wfLabel}...',\n"
                    . "            tabsize: 2,\n"
                    . "            height: 250,\n"
                    . "            toolbar: [\n"
                    . "                ['style', ['style']],\n"
                    . "                ['font', ['bold', 'italic', 'underline', 'clear']],\n"
                    . "                ['fontname', ['fontname']],\n"
                    . "                ['color', ['color']],\n"
                    . "                ['para', ['ul', 'ol', 'paragraph']],\n"
                    . "                ['table', ['table']],\n"
                    . "                ['insert', ['link', 'picture', 'video']],\n"
                    . "                ['view', ['fullscreen', 'codeview', 'help']]\n"
                    . "            ]\n"
                    . "        });";
            }
            $summernoteBlock = implode("\n\n", $summernoteInits);
            $domReadyJsLines[] = "    if (window.jQuery && typeof window.jQuery.fn.summernote === 'function') {\n{$summernoteBlock}\n    }";
        }
        if (!empty($domReadyJsLines)) {
            $domReadyBody = implode("\n\n", $domReadyJsLines);
            $formExtraJs .= "\n<script>\ndocument.addEventListener('DOMContentLoaded', function () {\n{$domReadyBody}\n});\n</script>";
        }

        // 3. Add View
        $addFile = "{$dir}/{$pluralKey}_add.blade.php";
        if (!File::exists($addFile)) {
            $addContent = <<<BLADE
@extends('admin.layouts.theme', [
    'title' => 'Add {$titleName}',
    'activeMenu' => '{$pluralKey}',
    'breadcrumbsText' => 'Workspace | {$pluralTitle} | Add {$titleName}'
])

@section('css'){$formExtraCss}
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · {$pluralTitle}</span>
            <h1 class="hero-title">Add {$titleName}</h1>
            <p class="hero-sub">Create a new record in {$pluralTitle}.</p>
        </div>
        <div class="hero-actions">
            {{ btn_save(null, 'addForm') }}
            {{ btn_cancel(route('admin.{$pluralKey}.index')) }}
        </div>
    </section>

    @if (\$errors->any())
        <div class="alert danger" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            <div class="body">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach (\$errors->all() as \$error)
                        <li>{{ \$error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Information</span>
                    <h2 class="card-title">{$titleName} details</h2>
                </div>
            </div>

            <form id="addForm" action="{{ route('admin.{$pluralKey}.store') }}" method="POST">
                @csrf
                <div class="form-grid">{$addFieldsHtml}
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_save() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.{$pluralKey}.index')) }}
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js'){$formExtraJs}
@endsection
BLADE;
            File::put($addFile, $addContent);
            $this->info("Created: resources/views/admin/sections/{$pluralKey}/{$pluralKey}_add.blade.php");
        }

        // Build Edit form fields (exclude auto-filled published_by and published_by_name)
        $editFieldsHtml = "";
        foreach ($formColumns as $col) {
            if (in_array($col, ['published_by', 'published_by_name'])) {
                continue;
            }
            if (in_array($col, $hiddenFields)) {
                $editFieldsHtml .= "\n                    <input type=\"hidden\" id=\"{$col}\" name=\"{$col}\" value=\"{{ old('{$col}', \$item->{$col}) }}\">";
                continue;
            }
            $colLabel = Str::headline($col);
            $spanClass = ($col === 'description' || in_array($col, $wysiwygFields) || count($formColumns) === 1) ? ' span-2' : '';
            $isMandatory = !empty($mandatoryFields) ? in_array($col, $mandatoryFields) : !in_array($col, array_merge(['description', 'is_published', 'published_at'], $wysiwygFields, $imageFields, $fileFields));
            $reqMark = $isMandatory ? ' <span class="req">*</span>' : '';
            $reqAttr = $isMandatory ? ' required' : '';
            $roAttr = in_array($col, $readOnlyFields) ? ' readonly' : '';

            if (in_array($col, $imageFields)) {
                $editFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="file_{$col}">
                            {$colLabel}
                        </label>
                        <div id="preview_{$col}" class="upload-preview-container">
                            @if(old('{$col}', \$item->{$col}))
                                @php \$currentImgRaw = old('{$col}', \$item->{$col}); \$currentImg = \\Illuminate\\Support\\Str::startsWith(\$currentImgRaw, ['http://', 'https://', '//']) ? \$currentImgRaw : asset(\$currentImgRaw); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <a href="{{ \$currentImg }}" class="glightbox" data-gallery="{$pluralKey}-edit-images" data-title="{$colLabel}" style="display:inline-block; line-height:0; text-decoration:none;">
                                        <img src="{{ \$currentImg }}" alt="Preview" style="width:48px; height:48px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                                    </a>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                        <a href="{{ \$currentImg }}" class="glightbox" data-gallery="{$pluralKey}-edit-images" data-title="{$colLabel}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </span>
                            <input type="file" id="file_{$col}" class="input upload_file @error('{$col}') is-invalid @enderror" accept="image/*" {!! upload_setup_attrs('{$moduleKey}', '{$col}', ['preview' => '#preview_{$col}', 'setvalue' => '#{$col}']) !!}>
                        </div>
                        <input type="hidden" id="{$col}" name="{$col}" value="{{ old('{$col}', \$item->{$col}) }}">
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif (in_array($col, $fileFields)) {
                $editFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="file_{$col}">
                            {$colLabel}
                        </label>
                        <div id="preview_{$col}" class="upload-preview-container">
                            @if(old('{$col}', \$item->{$col}))
                                @php \$currentFile = old('{$col}', \$item->{$col}); @endphp
                                <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-bottom:8px;">
                                    <div style="width:40px; height:40px; border-radius:6px; background:var(--bg-hover, #f1f5f9); display:flex; align-items:center; justify-content:center; color:var(--t-muted, #64748b);">
                                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    </div>
                                    <div style="font-size:12px; line-height:1.4;">
                                        <div style="font-weight:600; color:var(--success, #10b981);">File Ready</div>
                                        <a href="{{ \\Illuminate\\Support\\Str::startsWith(\$currentFile, ['http://', 'https://', '//']) ? \$currentFile : asset(\$currentFile) }}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">Download file</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="input-icon">
                            <span class="ico">
                                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </span>
                            <input type="file" id="file_{$col}" class="input upload_file @error('{$col}') is-invalid @enderror" accept=".pdf,.doc,.docx,.xls,.xlsx" {!! upload_setup_attrs('{$moduleKey}', '{$col}', ['preview' => '#preview_{$col}', 'setvalue' => '#{$col}']) !!}>
                        </div>
                        <input type="hidden" id="{$col}" name="{$col}" value="{{ old('{$col}', \$item->{$col}) }}">
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif ($col === 'is_published') {
                $editFieldsHtml .= <<<HTML

                    <div class="field">
                        <label class="field-label" for="is_published">
                            {{ __('general.is_published') }}
                        </label>
                        <div>
                            <input type="hidden" name="is_published" value="0">
                            <label class="ui-switch">
                                <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', \$item->is_published ? '1' : '0') == '1' ? 'checked' : '' }}>
                                <span class="ui-switch-track"></span>
                                <span class="ui-switch-label">{{ __('general.published') ?? 'Published' }}</span>
                            </label>
                        </div>
                        @error('is_published')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif ($col === 'published_at') {
                $editFieldsHtml .= <<<HTML

                    <div class="field" id="field_published_at">
                        <label class="field-label" for="published_at">
                            {{ __('general.published_at') }}
                        </label>
                        <input id="published_at" name="published_at" class="input @error('published_at') is-invalid @enderror" type="datetime-local" value="{{ old('published_at', \$item->published_at ? \\Illuminate\\Support\\Carbon::parse(\$item->published_at)->format('Y-m-d\\TH:i') : now()->format('Y-m-d\\TH:i')) }}">
                        @error('published_at')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif (in_array($col, $datePickerFields)) {
                $editFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="{$col}">
                            {$colLabel}{$reqMark}
                        </label>
                        <input id="{$col}" name="{$col}" class="input @error('{$col}') is-invalid @enderror" type="date" value="{{ old('{$col}', \$item->{$col} ? \\Illuminate\\Support\\Carbon::parse(\$item->{$col})->format('Y-m-d') : '') }}"{$reqAttr}{$roAttr}>
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif (in_array($col, $dateTimePickerFields)) {
                $editFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="{$col}">
                            {$colLabel}{$reqMark}
                        </label>
                        <input id="{$col}" name="{$col}" class="input @error('{$col}') is-invalid @enderror" type="datetime-local" value="{{ old('{$col}', \$item->{$col} ? \\Illuminate\\Support\\Carbon::parse(\$item->{$col})->format('Y-m-d\\TH:i') : '') }}"{$reqAttr}{$roAttr}>
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } elseif ($col === 'description' || in_array($col, $wysiwygFields)) {
                $editFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="{$col}">{$colLabel}{$reqMark}</label>
                        <textarea id="{$col}" name="{$col}" class="textarea @error('{$col}') is-invalid @enderror"{$reqAttr}{$roAttr}>{{ old('{$col}', \$item->{$col}) }}</textarea>
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            } else {
                $editFieldsHtml .= <<<HTML

                    <div class="field{$spanClass}">
                        <label class="field-label" for="{$col}">
                            {$colLabel}{$reqMark}
                        </label>
                        <input id="{$col}" name="{$col}" class="input @error('{$col}') is-invalid @enderror" type="text" value="{{ old('{$col}', \$item->{$col}) }}"{$reqAttr}{$roAttr}>
                        @error('{$col}')
                            <div class="field-error">{{ \$message }}</div>
                        @enderror
                    </div>
HTML;
            }
        }

        // 4. Edit View
        $editFile = "{$dir}/{$pluralKey}_edit.blade.php";
        if (!File::exists($editFile)) {
            $editContent = <<<BLADE
@extends('admin.layouts.theme', [
    'title' => 'Edit {$titleName}',
    'activeMenu' => '{$pluralKey}',
    'breadcrumbsText' => 'Workspace | {$pluralTitle} | Edit {$titleName}'
])

@section('css'){$formExtraCss}
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · {$pluralTitle}</span>
            <h1 class="hero-title">Edit {$titleName}</h1>
            <p class="hero-sub">Update record details for <strong>{{ \$item->name ?? 'Record' }}</strong>.</p>
        </div>
        <div class="hero-actions">
            {{ btn_update(null, 'editForm') }}
            {{ btn_cancel(route('admin.{$pluralKey}.index')) }}
        </div>
    </section>

    @if (\$errors->any())
        <div class="alert danger" style="margin-bottom: 20px;">
            <span class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            <div class="body">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach (\$errors->all() as \$error)
                        <li>{{ \$error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Information</span>
                    <h2 class="card-title">Edit {$titleName}</h2>
                </div>
                <span class="badge {{ \$item->is_active ? 'success dot' : 'dot' }}">
                    {{ \$item->is_active ? __('label.active') : __('label.inactive') }}
                </span>
            </div>

            <form id="editForm" action="{{ route('admin.{$pluralKey}.update', \$item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">{$editFieldsHtml}
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    {{ btn_update() }}
                    <span class="spacer"></span>
                    {{ btn_cancel(route('admin.{$pluralKey}.index')) }}
                </div>
            </form>
        </section>
    </div>
</main>
@endsection

@section('js'){$formExtraJs}
@endsection
BLADE;
            File::put($editFile, $editContent);
            $this->info("Created: resources/views/admin/sections/{$pluralKey}/{$pluralKey}_edit.blade.php");
        }

        // Build Detail fields
        $detailFieldsHtml = "";
        foreach ($formColumns as $col) {
            $colLabel = Str::headline($col);
            $spanClass = ($col === 'description' || in_array($col, $wysiwygFields) || count($formColumns) === 1) ? ' span-2' : '';
            
            // Check if column is an image
            if (in_array($col, $imageFields) || Str::contains($col, ['image', 'photo', 'thumb', 'picture', '_src'])) {
                $detailFieldsHtml .= <<<HTML

                <div class="field{$spanClass} detail-item">
                    <div class="detail-label">{$colLabel}</div>
                    @if(!empty(\$item->{$col}))
                        @php \$imgUrl = Str::startsWith(\$item->{$col}, ['http://', 'https://', '//']) ? \$item->{$col} : asset(\$item->{$col}); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <a href="{{ \$imgUrl }}" class="glightbox" data-gallery="{$pluralKey}-images" data-title="{$colLabel}" style="display:inline-block; line-height:0; text-decoration:none;">
                                <img src="{{ \$imgUrl }}" alt="Preview" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:1px solid var(--border, #e2e8f0); cursor:pointer;">
                            </a>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">Image Ready</div>
                                <a href="{{ \$imgUrl }}" class="glightbox" data-gallery="{$pluralKey}-images" data-title="{$colLabel}" style="color:var(--t-body, #1e293b); text-decoration:underline;">View full image</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
HTML;
            } elseif (in_array($col, $fileFields) || Str::contains($col, ['file', 'attachment', 'document', 'pdf', 'brochure'])) {
                $detailFieldsHtml .= <<<HTML

                <div class="field{$spanClass} detail-item">
                    <div class="detail-label">{$colLabel}</div>
                    @if(!empty(\$item->{$col}))
                        @php \$fileUrl = Str::startsWith(\$item->{$col}, ['http://', 'https://', '//']) ? \$item->{$col} : asset(\$item->{$col}); @endphp
                        <div class="upload-preview-card" style="display:inline-flex; align-items:center; gap:12px; background:var(--bg-sub, #f8fafc); border:1px solid var(--border, #e2e8f0); border-radius:8px; padding:8px 12px; margin-top:2px;">
                            <div style="width:40px; height:40px; border-radius:6px; background:var(--bg-hover, #f1f5f9); display:flex; align-items:center; justify-content:center; color:var(--t-muted, #64748b);">
                                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </div>
                            <div style="font-size:12px; line-height:1.4;">
                                <div style="font-weight:600; color:var(--success, #10b981);">File Ready</div>
                                <a href="{{ \$fileUrl }}" target="_blank" style="color:var(--t-body, #1e293b); text-decoration:underline;">Download file</a>
                            </div>
                        </div>
                    @else
                        <div class="detail-value detail-value--empty">-</div>
                    @endif
                </div>
HTML;
            } elseif ($col === 'description' || in_array($col, $wysiwygFields) || Str::contains($col, ['content', 'body', 'notes'])) {
                $detailFieldsHtml .= <<<HTML

                <div class="field{$spanClass} detail-item">
                    <div class="detail-label">{$colLabel}</div>
                    <div class="detail-value {{ !empty(\$item->{$col}) ? 'detail-value--text' : 'detail-value--empty' }}">
                        @if(!empty(\$item->{$col}))
                            {!! \$item->{$col} !!}
                        @else
                            -
                        @endif
                    </div>
                </div>
HTML;
            } elseif (Str::startsWith($col, 'is_') || $col === 'status') {
                $detailFieldsHtml .= <<<HTML

                <div class="field{$spanClass} detail-item">
                    <div class="detail-label">{$colLabel}</div>
                    <div class="detail-value">
                        @if(\$item->{$col})
                            <span class="badge success dot">Yes / Active</span>
                        @else
                            <span class="badge dot" style="color:var(--t-muted, #94a3b8);">No / Inactive</span>
                        @endif
                    </div>
                </div>
HTML;
            } else {
                $detailFieldsHtml .= <<<HTML

                <div class="field{$spanClass} detail-item">
                    <div class="detail-label">{$colLabel}</div>
                    <div class="detail-value {{ empty(\$item->{$col}) ? 'detail-value--empty' : '' }}">
                        {{ \$item->{$col} ?: '-' }}
                    </div>
                </div>
HTML;
            }
        }

        // 5. Detail View
        $detailFile = "{$dir}/{$pluralKey}_detail.blade.php";
        if (!File::exists($detailFile)) {
            $detailContent = <<<BLADE
@extends('admin.layouts.theme', [
    'title' => '{$titleName} Details',
    'activeMenu' => '{$pluralKey}',
    'breadcrumbsText' => 'Workspace | {$pluralTitle} | Details'
])

@section('css')
<style>
.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.detail-label {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--t-muted, #64748b);
    letter-spacing: 0.02em;
    text-transform: uppercase;
}
.detail-value {
    font-size: 14.5px;
    font-weight: 500;
    color: var(--t-base, #1e293b);
    line-height: 1.5;
    word-break: break-word;
}
.detail-value--empty {
    color: var(--t-light, #94a3b8);
    font-style: italic;
    font-weight: 400;
}
.detail-value--text {
    line-height: 1.6;
    white-space: pre-wrap;
    background: var(--bg-hover, #f8fafc);
    border: 1px solid var(--border-soft, #eef1f5);
    padding: 12px 14px;
    border-radius: 8px;
    font-weight: 400;
}
</style>
@endsection

@section('content')
<main class="content">
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · {$pluralTitle}</span>
            <h1 class="hero-title">{{ \$item->name ?? 'Record' }}</h1>
            <p class="hero-sub">Complete details and metadata overview.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.{$pluralKey}.edit', \$item->id) }}" class="btn btn--primary">
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                Edit {$titleName}
            </a>
            {{ btn_cancel(route('admin.{$pluralKey}.index')) }}
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Information detail</span>
                    <h2 class="card-title">{$titleName} overview</h2>
                </div>
                @if(\$item->is_active)
                    <span class="badge success dot">{{ __('label.active') }}</span>
                @else
                    <span class="badge dot" style="color:var(--t-light)">{{ __('label.inactive') }}</span>
                @endif
            </div>

            <div class="form-grid">{$detailFieldsHtml}

                <!-- Audit & System Meta Separator -->
                <div class="field span-2" style="margin-top: 10px; padding-top: 16px; border-top: 1px dashed var(--border, #e2e8f0);">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="eyebrow" style="color: var(--t-light, #64748b);">Audit & System Information</span>
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">{{ __('label.created_at') }}</div>
                    <div class="detail-value">
                        {{ \$item->created_at ? \$item->created_at->format('Y-m-d H:i:s') : '-' }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Created By</div>
                    <div class="detail-value">
                        {{ \$item->creator ? (\$item->creator->name . (\$item->creator->username ? ' (@' . \$item->creator->username . ')' : '')) : (\$item->created_by ?? '-') }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Updated At</div>
                    <div class="detail-value">
                        {{ \$item->updated_at ? \$item->updated_at->format('Y-m-d H:i:s') : '-' }}
                    </div>
                </div>

                <div class="field detail-item">
                    <div class="detail-label">Updated By</div>
                    <div class="detail-value">
                        {{ \$item->updater ? (\$item->updater->name . (\$item->updater->username ? ' (@' . \$item->updater->username . ')' : '')) : (\$item->updated_by ?? '-') }}
                    </div>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 24px;">
                <a href="{{ route('admin.{$pluralKey}.edit', \$item->id) }}" class="btn btn--primary">Edit {$titleName}</a>
                {{ btn_delete_action(route('admin.{$pluralKey}.destroy', \$item->id), null, \$item->name ?? '{$titleName}') }}
                <span class="spacer"></span>
                {{ btn_cancel(route('admin.{$pluralKey}.index')) }}
            </div>
        </section>
    </div>
</main>
@endsection

@section('js')
@endsection
BLADE;
            File::put($detailFile, $detailContent);
            $this->info("Created: resources/views/admin/sections/{$pluralKey}/{$pluralKey}_detail.blade.php");
        }
    }

    protected function buildStickyTableCss(string $tableSelector): string
    {
        return <<<CSS

<style>
    /* Fixed Table Columns (Checkbox, Primary & Actions) */
    .table-scroll-container {
        overflow-x: auto;
        margin: 0 -22px;
        position: relative;
    }

    {$tableSelector} {
        margin: 0 22px;
        min-width: 1500px;
        border-collapse: separate;
        border-spacing: 0;
    }

    /* Fixed Checkbox column (1st column) */
    {$tableSelector} th:nth-child(1),
    {$tableSelector} td:nth-child(1) {
        position: sticky;
        left: 0;
        z-index: 2;
        background: var(--bg-card);
        width: 44px;
        min-width: 44px;
    }

    /* Fixed Primary column (2nd column) */
    {$tableSelector} th:nth-child(2),
    {$tableSelector} td:nth-child(2) {
        position: sticky;
        left: 44px;
        z-index: 2;
        background: var(--bg-card);
        min-width: 220px;
        box-shadow: 2px 0 6px -2px rgba(0, 0, 0, 0.08);
    }

    /* Fixed Actions column (last column) */
    {$tableSelector} th:last-child,
    {$tableSelector} td:last-child {
        position: sticky;
        right: 0;
        z-index: 2;
        background: var(--bg-card);
        min-width: 140px;
        box-shadow: -2px 0 6px -2px rgba(0, 0, 0, 0.08);
    }

    /* Keep top headers above scrolling cells */
    {$tableSelector} thead th:nth-child(1),
    {$tableSelector} thead th:nth-child(2),
    {$tableSelector} thead th:last-child {
        z-index: 5;
    }

    /* Preserve hover & selected row backgrounds on sticky columns */
    {$tableSelector} tbody tr:hover td:nth-child(1),
    {$tableSelector} tbody tr:hover td:nth-child(2),
    {$tableSelector} tbody tr:hover td:last-child {
        background: var(--bg-hover) !important;
    }

    {$tableSelector} tbody tr.is-selected td:nth-child(1),
    {$tableSelector} tbody tr.is-selected td:nth-child(2),
    {$tableSelector} tbody tr.is-selected td:last-child {
        background: var(--primary-soft) !important;
    }
</style>
CSS;
    }

    protected function generateLangFiles(string $moduleKey, string $titleName, string $pluralTitle): void
    {
        $this->appendLangKey(base_path('lang/en/label.php'), $moduleKey, $titleName);
        $this->appendLangKey(base_path('lang/id/label.php'), $moduleKey, $titleName);
    }

    protected function appendLangKey(string $filePath, string $key, string $value): void
    {
        if (!File::exists($filePath)) {
            return;
        }

        $content = File::get($filePath);
        if (str_contains($content, "'{$key}'")) {
            return;
        }

        $replacement = "    '{$key}' => '{$value}',\n];";
        $newContent = preg_replace('/\];\s*$/', $replacement, $content);
        if ($newContent) {
            File::put($filePath, $newContent);
        }
    }

    protected function appendWebRoute(string $entity, string $pluralKey): void
    {
        $path = base_path('routes/web.php');
        if (!File::exists($path)) {
            return;
        }

        $content = File::get($path);
        if (str_contains($content, "Route::prefix('{$pluralKey}')")) {
            $this->warn("Web route for '{$pluralKey}' already exists in routes/web.php. Skipping.");
            return;
        }

        $routeBlock = <<<PHP
        // {$entity} Module
        Route::prefix('{$pluralKey}')->name('{$pluralKey}.')->group(function () {
            Route::get('/', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'index'])->name('index');
            Route::get('/list', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'listAjaxView'])->name('list');
            Route::get('/list/data', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'listAjaxData'])->name('list.data');
            Route::get('/add', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'add'])->name('add');
            Route::post('/create', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'store'])->name('create');
            Route::post('/', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'store'])->name('store');
            Route::get('/{id}', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'show'])->name('show');
            Route::get('/{id}/edit', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'update'])->name('update');
            Route::match(['put', 'post'], '/{id}', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'update']);
            Route::delete('/delete/{id}', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'destroy'])->name('delete');
            Route::delete('/delete/{id}', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'destroy'])->name('destroy');
            Route::delete('/{id}', [\\App\\Http\\Controllers\\Web\\{$entity}Controller::class, 'destroy']);
        });

PHP;

        $marker = '/*==new route==*/';
        if (str_contains($content, $marker)) {
            $newContent = str_replace($marker, $routeBlock . "        " . $marker, $content);
            File::put($path, $newContent);
            $this->info("Appended Web routes for [{$pluralKey}] into routes/web.php before '{$marker}'");
        } else {
            $this->warn("Marker '{$marker}' not found in routes/web.php. Skipping route injection.");
        }
    }

    protected function appendApiRoute(string $entity, string $pluralKey): void
    {
        $path = base_path('routes/api.php');
        if (!File::exists($path)) {
            return;
        }

        $content = File::get($path);
        if (str_contains($content, "Route::prefix('{$pluralKey}')")) {
            $this->warn("API route for '{$pluralKey}' already exists in routes/api.php. Skipping.");
            return;
        }

        $routeBlock = <<<PHP
        // {$entity} Resource API
        Route::prefix('{$pluralKey}')->group(function () {
            Route::get('/', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'index']);
            Route::get('/list', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'index']);
            Route::get('/list/data', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'index']);
            Route::post('/create', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'store']);
            Route::post('/', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'store']);
            Route::get('/{id}', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'show']);
            Route::put('/update/{id}', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'update']);
            Route::put('/{id}', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'update']);
            Route::delete('/delete/{id}', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'destroy']);
            Route::delete('/{id}', [\\App\\Http\\Controllers\\Api\\{$entity}Controller::class, 'destroy']);
        });

PHP;

        $marker = '/*==new route==*/';
        if (str_contains($content, $marker)) {
            $newContent = str_replace($marker, $routeBlock . "        " . $marker, $content);
            File::put($path, $newContent);
            $this->info("Appended API routes for [{$pluralKey}] into routes/api.php before '{$marker}'");
        } else {
            $this->warn("Marker '{$marker}' not found in routes/api.php. Skipping route injection.");
        }
    }
}
