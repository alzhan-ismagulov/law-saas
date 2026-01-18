<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
        /**
         * ПРАВО: Управление компанией/фирмой.
         * Доступно тем, кто зарегистрировал аккаунт (Директор юрфирмы или Частный адвокат).
         * Позволяет нанимать персонал (Юрконсультантов, Помощников, Стажеров).
         */
        Gate::define('manage-company', function (User $user) {
            return in_array($user->role, ['director', 'lawyer']);
        });

        /**
         * ПРАВО: Использование инструментов (Защита, Дела, Запросы).
         * В твоей текущей модели это разрешено всем сотрудникам внутри фирмы.
         */
        Gate::define('use-tools', function (User $user) {
            return true;
        });
    }
}
