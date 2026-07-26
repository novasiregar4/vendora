<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\CurrencyService;
use App\Services\SettingService;
use App\Models\WalletTransaction;
use App\Observers\WalletTransactionObserver;
use App\Models\SellerStatement;
use App\Observers\SellerStatementObserver;
use App\Models\DeliveryBoyAssignment;
use App\Observers\DeliveryBoyAssignmentObserver;
use App\Models\OrderItemReturn;
use App\Observers\OrderItemReturnObserver;
use App\Models\Store;
use App\Models\Order;
use App\Observers\StoreObserver;
use App\Observers\OrderObserver;
use App\Models\SubscriptionTransaction;
use App\Observers\SubscriptionTransactionObserver;
use App\Models\SellerSubscription;
use App\Observers\SellerSubscriptionObserver;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use App\Http\Controllers\Admin\BulkUpload\BulkUploadController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;



class AppServiceProvider extends ServiceProvider
{

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->registerLibphonenumberAutoloader();

        $this->app->singleton(CurrencyService::class, function ($app) {
            return new CurrencyService($app->make(SettingService::class));
        });

        // Register default Payment Gateway Adapter dynamically based on .env
        $this->app->bind(\App\Interfaces\PaymentGatewayInterface::class, function ($app) {
            return \App\Services\Payments\PaymentGatewayManager::resolve();
        });
    }

    /**
     * Expose the in-repo `libphonenumber\` package (see app/Libs/libphonenumber)
     * without relying on a composer dump-autoload step on customer deploys.
     * Registered here because AppServiceProvider boots before any controller
     * that parses Firebase phone callbacks.
     */
    private function registerLibphonenumberAutoloader(): void
    {
        $base = app_path('Libs/libphonenumber');

        spl_autoload_register(function (string $class) use ($base): void {
            if (! str_starts_with($class, 'libphonenumber\\')) {
                return;
            }

            $relative = substr($class, strlen('libphonenumber\\'));
            $path = $base . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

            if (is_file($path)) {
                require_once $path;
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Serialize Carbon dates to ISO-8601 string format with timezone offset
        Carbon::serializeUsing(static function (Carbon $date): string {
            return $date->toIso8601String();
        });

        // Load settings with safe guards

        [$systemSettings, $appSettings] = $this->loadSettings();

        // Override the configuration default with the admin-configured timezone.
        $this->applySystemTimezone($systemSettings);

        // Panel and menus
        $panel = $this->detectPanel();
        $menuSeller = config('menu.seller', []);
        $menuAdmin = config('menu.admin', []);

        // Share data to all views
        $this->shareViewData([
            'systemSettings' => $systemSettings,
            'appSettings' => $appSettings,
            'menuSeller' => $menuSeller,
            'menuAdmin' => $menuAdmin,
            'panel' => $panel,
        ]);

        // API docs security
        $this->configureScramble();

        // Force HTTPS in production
        $this->forceHttpsInProduction();

        // Register model observers safely
        $this->registerObservers();

        $this->registerBulkUploadRouteMacro();
    }

    /**
     * Macro that wires up the standard bulk-upload route set for a given module.
     * Drop one call (Route::bulkUpload('brands')) inside the admin prefix group
     * and the module gets page / preview / confirm / template / jobs.* routes
     * with consistent names — admin.{module}.bulk-upload.{sub}.
     */
    private function registerBulkUploadRouteMacro(): void
    {
        Route::macro('bulkUpload', function (string $module): void {
            Route::prefix($module . '/bulk-upload')
                ->name($module . '.bulk-upload.')
                ->group(function () use ($module) {
                    Route::get('/', [BulkUploadController::class, 'page'])
                        ->defaults('module', $module)->name('page');
                    Route::post('/preview', [BulkUploadController::class, 'preview'])
                        ->defaults('module', $module)->name('preview');
                    Route::post('/confirm', [BulkUploadController::class, 'confirm'])
                        ->defaults('module', $module)->name('confirm');
                    Route::get('/template', [BulkUploadController::class, 'template'])
                        ->defaults('module', $module)->name('template');
                    Route::get('/export', [BulkUploadController::class, 'export'])
                        ->defaults('module', $module)->name('export');
                    Route::get('/export/count', [BulkUploadController::class, 'exportCount'])
                        ->defaults('module', $module)->name('export.count');

                    Route::get('/jobs', [BulkUploadController::class, 'jobsIndex'])
                        ->defaults('module', $module)->name('jobs.index');
                    Route::get('/jobs/datatable', [BulkUploadController::class, 'jobsDatatable'])
                        ->defaults('module', $module)->name('jobs.datatable');
                    Route::get('/jobs/{id}', [BulkUploadController::class, 'jobShow'])
                        ->whereNumber('id')
                        ->defaults('module', $module)->name('jobs.show');
                    Route::get('/jobs/{id}/status', [BulkUploadController::class, 'jobStatus'])
                        ->whereNumber('id')
                        ->defaults('module', $module)->name('jobs.status');
                    Route::post('/jobs/{id}/cancel', [BulkUploadController::class, 'cancel'])
                        ->whereNumber('id')
                        ->defaults('module', $module)->name('jobs.cancel');
                    Route::get('/jobs/{id}/errors', [BulkUploadController::class, 'downloadErrors'])
                        ->whereNumber('id')
                        ->defaults('module', $module)->name('jobs.errors');
                });
        });
    }

    /**
     * Load system and app settings from DB (if available), with safe guards.
     *
     * @return array{0: array, 1: array}
     */
    private function loadSettings(): array
    {
        $systemSettings = [];
        $appSettings = [];
        try {
            if (Schema::hasTable('settings')) {
                $settingService = app(SettingService::class);
                $resource = $settingService->getSettingByVariable('system');
                $systemSettings = $resource ? ($resource->toArray(request())['value'] ?? []) : [];

                try {
                    $appResource = $settingService->getSettingByVariable('app');
                    $appSettings = $appResource ? ($appResource->toArray(request())['value'] ?? []) : [];
                } catch (\Throwable $e) {
                    Log::warning($e->getMessage());
                }
            }
        } catch (\Throwable $e) {
            Log::warning($e->getMessage());
        }

        return [$systemSettings, $appSettings];
    }

    /**
     * Apply the admin-configured timezone to PHP and Laravel config.
     * Falls back to the centralized application default when missing or invalid
     * so Carbon/now() never break on a fresh installation.
     */
    private function applySystemTimezone(array $systemSettings): void
    {
        try {
            $timezone = $systemSettings['systemTimezone'] ?? null;

            if (! is_string($timezone) || $timezone === '' || ! in_array($timezone, \DateTimeZone::listIdentifiers(), true)) {
                $timezone = (string) config('app.timezone');
            }

            Config::set('app.timezone', $timezone);
            date_default_timezone_set($timezone);
        } catch (\Throwable $e) {
            Log::warning('Failed to apply system timezone: ' . $e->getMessage());
            $timezone = (string) config('app.timezone');
            Config::set('app.timezone', $timezone);
            date_default_timezone_set($timezone);
        }
    }

    /**
     * Detect current panel (admin or seller).
     */
    private function detectPanel(): string
    {
        return (request()->is('seller/*') || request()->routeIs('seller.*')) ? 'seller' : 'admin';
    }

    /**
     * Share base data and user to views.
     */
    private function shareViewData(array $data): void
    {
        // Include current authenticated user if available
        if (Auth::check()) {
            $data['user'] = Auth::user();
        }

        view()->share($data);

        // Ensure user is always available via composer as well
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $view->with('user', Auth::user());
            }
        });
    }

    /**
     * Configure Scramble (OpenAPI) security scheme.
     */
    private function configureScramble(): void
    {
        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(SecurityScheme::http('bearer'));
            });
    }

    /**
     * Force HTTPS scheme in production environment.
     */
    private function forceHttpsInProduction(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }

    /**
     * Register all model observers with safe guards.
     */
    private function registerObservers(): void
    {
        $pairs = [
            WalletTransaction::class => WalletTransactionObserver::class,
            SellerStatement::class => SellerStatementObserver::class,
            DeliveryBoyAssignment::class => DeliveryBoyAssignmentObserver::class,
            OrderItemReturn::class => OrderItemReturnObserver::class,
            Store::class => StoreObserver::class,
            Order::class => OrderObserver::class,
            SubscriptionTransaction::class => SubscriptionTransactionObserver::class,
            SellerSubscription::class => SellerSubscriptionObserver::class,
        ];

        foreach ($pairs as $model => $observer) {
            try {
                /** @var class-string $model */
                $model::observe($observer);
            } catch (\Throwable $e) {
                Log::warning('Failed to register '.class_basename($observer).': ' . $e->getMessage());
            }
        }
    }
}
