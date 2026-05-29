<?php

namespace App\Entity;

enum VehicleStatus: string
{
    case DISPONIBLE = 'Disponible';
    case EN_CHARGE = 'En charge';
    case EN_MAINTENANCE = 'En maintenance';
}
