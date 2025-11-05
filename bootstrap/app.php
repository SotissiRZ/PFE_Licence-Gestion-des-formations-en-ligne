<?php

use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\CheckPremium;
use Illuminate\Foundation\Application;
use App\Http\Middleware\CheckInstructor;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([ 
            'guest' => \App\Http\Middleware\UserRedirection::class
        ]);
        $middleware->appendToGroup('Instructeur', [
            'auth' => Authenticate::class,
            'checkInstructor' => CheckInstructor::class
        ]);
        $middleware->alias([ 
            'checkPremium' => CheckPremium::class,
        ]);

        $middleware->appendToGroup('Administration', [
            'auth' => Authenticate::class,
            'checkAdmin' => CheckAdmin::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        
        
    })   ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'paddle/*','stripe/*',
        ]);
    })
    ->create();

 
