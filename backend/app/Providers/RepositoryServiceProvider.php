<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\InvoiceRepository;
use App\Repositories\ClientRepository;
use App\Repositories\UserRepository;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\User;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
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
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
