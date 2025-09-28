<?php

namespace App\Providers;

use App\Events\InvoiceStatusChanged;
use App\Listeners\LogInvoiceStatusChange;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\ClientRepository;
use App\Repositories\InvoiceRepository;
use App\Repositories\UserRepository;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register repository bindings
        $this->app->bind(InvoiceRepositoryInterface::class, function ($app) {
            return new InvoiceRepository(new Invoice());
        });

        $this->app->bind(ClientRepositoryInterface::class, function ($app) {
            return new ClientRepository(new Client());
        });

        $this->app->bind(UserRepositoryInterface::class, function ($app) {
            return new UserRepository(new User());
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register event listeners
        Event::listen(
            InvoiceStatusChanged::class,
            LogInvoiceStatusChange::class
        );
    }
}
