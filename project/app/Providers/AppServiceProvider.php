<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Указываем Laravel использовать разметку Bootstrap 5 для пагинации,
        // чтобы мы могли ее красиво стилизовать через наш app.css
        Paginator::useBootstrapFive();
    }
}