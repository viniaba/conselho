<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
      $this->app->singleton(\App\Services\CandidaturaService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         // Definir tamanho padrão de string para migrations
        Schema::defaultStringLength(191);
        
        // Configurar locale para datas em português
        setlocale(LC_TIME, 'pt_BR.utf8', 'pt_BR', 'Portuguese_Brazil');
    
    }
}
