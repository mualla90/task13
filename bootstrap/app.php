<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (Throwable $th){
            if($th instanceof ValidationException){
                Log::info('Validation Exception');
            }
            if($th instanceof ModelNotFoundException){
                Log::info('Model Not Found Exception');
            }
            if($th instanceof AuthorizationException){
                Log::info('Authorization Exception');
            }

        })->stop();

        $exceptions->render(function (Throwable $th){
            if($th instanceof ValidationException){
                return failedRessponse([],$th->getMessage(),422);
            }
            if($th instanceof ModelNotFoundException){
                return failedRessponse([],$th->getMessage(),404);
            }
            if($th instanceof AuthorizationException){
                return failedRessponse([],$th->getMessage(),403);
            }
        });
    })->create();
