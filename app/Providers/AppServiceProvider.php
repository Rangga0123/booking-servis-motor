<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (User $user, string $token) {
            $baseUrl = rtrim(config('app.url'), '/');

            return $baseUrl . '/reset-password/' . $token . '?' . http_build_query([
                'email' => $user->getEmailForPasswordReset(),
            ]);
        });
    }
}