<?php

namespace App\Enums;

enum EstadoPresupuestos : int
{
    case ABIERTO = 1;
    case ESPERA = 2;
    case APROBADO = 3;
    case RECHAZADO = 4;
    case APROBADOER = 6;
}
