<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use PDOException;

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
        // Fix for older MySQL versions
        try {
            Schema::defaultStringLength(191);
        } catch (PDOException $e) {
            // Ignorer les erreurs de connexion à la base de données
        } catch (\Exception $e) {
            // Ignorer toutes les erreurs de base de données
        }
    }
}
