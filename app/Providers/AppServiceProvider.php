<?php

namespace App\Providers;

use App\Models\Article;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        RateLimiter::for('contact-form', function (Request $request) {
            $perMinute = max(1, (int) config('contact.rate_limit_per_minute', 3));
            $perHour = max($perMinute, (int) config('contact.rate_limit_per_hour', 10));

            return [
                Limit::perMinute($perMinute)->by($request->ip()),
                Limit::perHour($perHour)->by($request->ip()),
            ];
        });

        RateLimiter::for('newsletter-subscribe', function (Request $request) {
            $perHour = max(1, (int) config('newsletter.rate_limit_per_hour', 5));

            return Limit::perHour($perHour)->by($request->ip());
        });

        // Partager les articles récents pour le footer sur toutes les vues publiques
        View::composer('*', function ($view) {
            try {
                $footerRecentArticles = Article::published()
                    ->recent()
                    ->limit(2)
                    ->get();
            } catch (\Throwable $e) {
                // En cas de problème de connexion à la DB (ex : migrations non exécutées),
                // on évite de casser le rendu du site.
                $footerRecentArticles = collect();
            }

            $view->with('footerRecentArticles', $footerRecentArticles);
        });
    }
}
