<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Une "Gate" Laravel par permission : utilisable avec can: et @can.
        foreach (array_keys(config('permissions.liste')) as $permission) {
            Gate::define($permission, fn ($user) => $user->hasPermission($permission));
        }

        View::composer(['layouts.*', 'auth.*', 'prescriptions.print', 'reports.index'], fn ($view) => $view->with('etablissement', Setting::toutes()));
    }
}
