<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Models\Promotion;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (app()->environment('production') && config('app.url') && str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('partials.promotion-popup', function ($view): void {
            $isRestrictedPage = request()->is('admin', 'admin/*', 'login', 'register');
            $promotion = $isRestrictedPage
                ? null
                : Promotion::currentlyActive()->with('package')->orderByDesc('updated_at')->orderByDesc('id')->first();

            $view->with('activePromotion', $promotion);
        });
    }
}
