<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\User;
use App\Policies\BookingPolicy;
use App\Policies\ContactMessagePolicy;
use App\Policies\CustomerPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;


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
        Gate::policy(Booking::class, BookingPolicy::class);

        Gate::define('viewAny-booking', [BookingPolicy::class, 'viewAny']);
        Gate::define('view-booking', [BookingPolicy::class, 'view']);
        Gate::define('create-booking', [BookingPolicy::class, 'create']);
        Gate::define('update-booking', [BookingPolicy::class, 'update']);
        Gate::define('delete-booking', [BookingPolicy::class, 'delete']);

        Gate::policy(Customer::class, CustomerPolicy::class);

        Gate::define('viewAny-customer', [CustomerPolicy::class, 'viewAny']);
        Gate::define('view-customer', [CustomerPolicy::class, 'view']);
        Gate::define('create-customer', [CustomerPolicy::class, 'create']); 
        Gate::define('update-customer', [CustomerPolicy::class, 'update']);
        Gate::define('delete-customer', [CustomerPolicy::class, 'delete']);

        Gate::policy(ContactMessage::class, \App\Policies\ContactMessagePolicy::class);
        
        Gate::define('viewAny-contact-message', [\App\Policies\ContactMessagePolicy::class, 'viewAny']);
        Gate::define('view-contact-message', [\App\Policies\ContactMessagePolicy::class, 'view']);
        Gate::define('update-contact-message', [\App\Policies\ContactMessagePolicy::class, 'update']);
        Gate::define('delete-contact-message', [\App\Policies\ContactMessagePolicy::class, 'delete']);

        Gate::before(function (User $user, $ability) {
            if ($user->hasRole('super-admin')) {
                return true;
            }
        });


      
    }
}
