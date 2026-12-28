<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ErrorMessages
{
    /**
     * Pone en español el mensaje de los errores que genera Laravel.
     * No toca los que ya llevan «code» o «errors», ni los 500 en modo depuración.
     */
    public static function translate(Response $response): Response
    {
        $key = 'errors.'.$response->getStatusCode();

        if (! $response instanceof JsonResponse || ! trans()->has($key)) {
            return $response;
        }

        if ($response->getStatusCode() === 500 && config('app.debug')) {
            return $response;
        }

        $data = $response->getData(true);

        if (isset($data['code']) || isset($data['errors'])) {
            return $response;
        }

        // Un 403 puede llevar un mensaje propio: abort(403, '...')
        if ($response->getStatusCode() === 403 && ! in_array($data['message'] ?? '', ['', 'This action is unauthorized.'], true)) {
            return $response;
        }

        return $response->setData([...$data, 'message' => __($key)]);
    }
}
