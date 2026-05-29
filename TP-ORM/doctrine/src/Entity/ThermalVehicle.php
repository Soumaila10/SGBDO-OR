<?php

namespace App\Entity;

use App\Repository\ThermalVehicleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ThermalVehicleRepository::class)]
#[ORM\Table(name: 'ETUDIANT.thermal_vehicle')]
class ThermalVehicle extends Vehicle
{
    #[ORM\Column(type: 'string', length: 50)]
    private string $fuelType = ''; // Essence, Diesel, etc.

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $critAirCategory = null;

    public function getFuelType(): string
    {
        return $this->fuelType;
    }

    public function setFuelType(string $fuelType): self
    {
        $this->fuelType = $fuelType;
        return $this;
    }

    public function getCritAirCategory(): ?int
    {
        return $this->critAirCategory;
    }

    public function setCritAirCategory(?int $critAirCategory): self
    {
        $this->critAirCategory = $critAirCategory;
        return $this;
    }

    public function getType(): string
    {
        return 'thermal';
    }
}
