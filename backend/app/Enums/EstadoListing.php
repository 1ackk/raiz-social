<?php

namespace App\Enums;

enum EstadoListing: string
{
    case Activo = 'activo';
    // Tiene una propuesta aceptada
    case Reservado = 'reservado';
    case Completado = 'completado';
    case Retirado = 'retirado';
}
