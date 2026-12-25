<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    /**
     * Indica si la API responde y si conecta con la base de datos.
     */
    public function __invoke(): JsonResponse
    {
        try {
            DB::select('select 1');
        } catch (Throwable $e) {
            report($e);

            return response()->json(['status' => 'error', 'database' => 'error'], 503);
        }

        return response()->json(['status' => 'ok', 'database' => 'ok']);
    }
}
