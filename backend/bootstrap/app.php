<?php

use App\Support\MensajesDeError;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Sesión con cookies de Sanctum para la SPA
        $middleware->statefulApi();

        // No hay página de login a la que redirigir: sin sesión se responde 401
        $middleware->redirectGuestsTo(fn () => null);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // El backend es solo una API: los errores van en JSON aunque falte Accept
        $exceptions->shouldRenderJsonWhen(fn () => true);

        // El contrato pide todos los mensajes en español
        $exceptions->respond(fn (Response $respuesta) => MensajesDeError::traducir($respuesta));
    })->create();
