<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Fortify::loginView(fn() => view('auth.login'));

        Fortify::twoFactorChallengeView(fn() => view('auth.two-factor-challenge'));
    }
}
