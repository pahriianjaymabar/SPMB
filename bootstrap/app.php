<?php

// Increase upload limits
ini_set('upload_max_filesize', '50M');
ini_set('post_max_size', '60M');
ini_set('max_execution_time', '600');
ini_set('max_input_time', '600');
ini_set('memory_limit', '512M');
ini_set('max_file_uploads', '20');

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
            'login.attempt' => \App\Http\Middleware\LoginAttemptMiddleware::class,
            'large.uploads' => \App\Http\Middleware\LargeUploadsMiddleware::class,
        ]);
        
        // ValidatePostSize middleware kept for stability
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
