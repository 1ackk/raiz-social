<?php

namespace App\Enums;

enum EstadoPropuesta: string
{
    case Pendiente = 'pendiente';
    case Aceptada = 'aceptada';
    case Rechazada = 'rechazada';
    case Completada = 'completada';
    case Cancelada = 'cancelada';
}
