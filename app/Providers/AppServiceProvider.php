<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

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
    

    public function boot()
    {
        View::composer('layouts.adminpo', function ($view) {

            $menus = DB::table('apps_web_menus')
                ->whereNull('delete')
                ->orderBy('parents')
                ->orderBy('id')
                ->get();

            $grouped = [];

            foreach ($menus as $menu) {
                if ($menu->parents == 0) {
                    $grouped[$menu->id] = [
                        'header' => $menu,
                        'children' => []
                    ];
                } else {
                    if (isset($grouped[$menu->parents])) {
                        $grouped[$menu->parents]['children'][] = $menu;
                    }
                }
            }

            $view->with('grouped', $grouped);
        });
    }
}
