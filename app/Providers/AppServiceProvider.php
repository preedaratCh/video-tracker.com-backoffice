<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Helpers\ThaiHelper;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Add custom Blade directives
        $this->registerBladeDirectives();
        
        // Add view composers for common data
        $this->registerViewComposers();
        
        // Register form components
        $this->registerFormComponents();
        
        // Optimize database queries
        $this->optimizeDatabaseQueries();
    }

    /**
     * Register custom Blade directives
     */
    private function registerBladeDirectives(): void
    {
        // @cache directive for caching expensive operations
        Blade::directive('cache', function ($expression) {
            return "<?php echo Cache::remember('cache_' . md5($expression), 300, function() use ($expression) { ?>";
        });

        Blade::directive('endcache', function () {
            return "<?php }); ?>";
        });

        // @role directive for role checking
        Blade::directive('role', function ($expression) {
            return "<?php if(auth()->check() && auth()->user()->hasRole($expression)): ?>";
        });

        Blade::directive('endrole', function () {
            return "<?php endif; ?>";
        });

        // @permission directive for permission checking
        Blade::directive('permission', function ($expression) {
            return "<?php if(auth()->check() && auth()->user()->can($expression)): ?>";
        });

        Blade::directive('endpermission', function () {
            return "<?php endif; ?>";
        });

        // @thaidate directive for Thai date formatting
        Blade::directive('thaidate', function ($expression) {
            return "<?php echo App\\Helpers\\ThaiHelper::formatThaiDate($expression); ?>";
        });

        // @thaidatefull directive for full Thai date formatting
        Blade::directive('thaidatefull', function ($expression) {
            return "<?php echo App\\Helpers\\ThaiHelper::formatThaiDateFull($expression); ?>";
        });

        // @thaitimeago directive for Thai time ago formatting
        Blade::directive('thaitimeago', function ($expression) {
            return "<?php echo App\\Helpers\\ThaiHelper::timeAgoThai($expression); ?>";
        });

        // @thaisanitize directive for Thai text sanitization
        Blade::directive('thaisanitize', function ($expression) {
            return "<?php echo App\\Helpers\\ThaiHelper::sanitizeThaiText($expression); ?>";
        });
    }

    /**
     * Register view composers for common data
     */
    private function registerViewComposers(): void
    {
        // Share common data with all views
        View::composer('*', function ($view) {
            $view->with('currentUser', auth()->user());
            $view->with('appName', config('app.name'));
        });

        // Share data with layout
        View::composer('layouts.app', function ($view) {
            $view->with('notifications', $this->getNotifications());
            $view->with('userStats', $this->getUserStats());
        });
    }

    /**
     * Register form components
     */
    private function registerFormComponents(): void
    {
        // Register form components
        \Blade::component('form.input', \App\View\Components\Form\Input::class);
        \Blade::component('form.checkbox', \App\View\Components\Form\Checkbox::class);
        \Blade::component('form.group', \App\View\Components\Form\Group::class);
    }

    /**
     * Optimize database queries
     */
    private function optimizeDatabaseQueries(): void
    {
        // Add database query logging in development
        if (app()->environment('local')) {
            \DB::listen(function ($query) {
                if ($query->time > 100) { // Log slow queries (>100ms)
                    \Log::warning('Slow query detected', [
                        'sql' => $query->sql,
                        'bindings' => $query->bindings,
                        'time' => $query->time
                    ]);
                }
            });
        }
    }

    /**
     * Get notifications for the current user
     */
    private function getNotifications(): array
    {
        if (!auth()->check()) {
            return [];
        }

        return Cache::remember('notifications_' . auth()->id(), 60, function () {
            // Add your notification logic here
            return [];
        });
    }

    /**
     * Get user statistics
     */
    private function getUserStats(): array
    {
        if (!auth()->check()) {
            return [];
        }

        return Cache::remember('user_stats_' . auth()->id(), 300, function () {
            $user = auth()->user();
            return [
                'roles_count' => $user->roles->count(),
                'permissions_count' => $user->getAllPermissions()->count(),
                'last_login' => $user->last_login_at ?? 'Never',
            ];
        });
    }
}
