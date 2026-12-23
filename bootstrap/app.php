<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([

            'role' => \App\Http\Middleware\RoleMiddleware::class,

            'subscribed' => \App\Http\Middleware\SubscribedMiddleware::class,

        ]);

    })

    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, $request) {
            return redirect()->back()->withErrors([
                'video_file' => 'The uploaded file is too large for the current PHP server limit (upload_max_filesize: ' . ini_get('upload_max_filesize') . ', post_max_size: ' . ini_get('post_max_size') . '). Restart the server with higher limits or use a Video URL (YouTube/Vimeo/MP4 link).',
            ])->withInput();
        });

    })

    ->create();