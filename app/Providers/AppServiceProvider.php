<?php
namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Login: 5 intentos por minuto por IP+email
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->input('email') . '|' . $request->ip())
                ->response(function () {
                    return response()->json([
                        'error'       => 'Demasiados intentos. Espera 1 minuto.',
                        'retry_after' => 60,
                    ], 429);
                });
        });

        // API general: 60/min autenticado, 10/min anonimo
        RateLimiter::for('api', function (Request $request) {
            return $request->user()
                ? Limit::perMinute(60)->by($request->user()->id)
                : Limit::perMinute(10)->by($request->ip());
        });

        // Endpoints sensibles: 3 por hora
        RateLimiter::for('sensible', function (Request $request) {
            return Limit::perHour(3)
                ->by($request->ip())
                ->response(function () {
                    return response()->json([
                        'error'       => 'Limite de seguridad alcanzado. Intenta en 1 hora.',
                        'retry_after' => 3600,
                    ], 429);
                });
        });
    }
}
