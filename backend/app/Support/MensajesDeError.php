<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class MensajesDeError
{
    /**
     * Pone en español el mensaje de los errores que genera Laravel.
     * No toca los que ya llevan «codigo» o «errors», ni los 500 en modo depuración.
     */
    public static function traducir(Response $respuesta): Response
    {
        $clave = 'errores.'.$respuesta->getStatusCode();

        if (! $respuesta instanceof JsonResponse || ! trans()->has($clave)) {
            return $respuesta;
        }

        if ($respuesta->getStatusCode() === 500 && config('app.debug')) {
            return $respuesta;
        }

        $datos = $respuesta->getData(true);

        if (isset($datos['codigo']) || isset($datos['errors'])) {
            return $respuesta;
        }

        // Un 403 puede llevar un mensaje propio: abort(403, '...')
        if ($respuesta->getStatusCode() === 403 && ! in_array($datos['message'] ?? '', ['', 'This action is unauthorized.'], true)) {
            return $respuesta;
        }

        return $respuesta->setData([...$datos, 'message' => __($clave)]);
    }
}
