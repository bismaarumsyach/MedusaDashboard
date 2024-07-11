<?php

use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //disini
        //$middleware->alias([
            //'RedirectIfAuthenticated' => RedirectIfAuthenticated::class,
            //other middlewares..
            $middleware->alias([
                'userAkses' => \App\Http\Middleware\UserAkses::class,
                'store.search.query' => \App\Http\Middleware\StoreSearchQuery::class,

            ]);    
        })
    
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
