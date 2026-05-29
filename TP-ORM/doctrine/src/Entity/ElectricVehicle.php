<?php

namespace App\Entity;

use App\Repository\ElectricVehicleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ElectricVehicleRepository::class)]
#[ORM\Table(name: 'ETUDIANT.electric_vehicle')]
class ElectricVehicle extends Vehicle
{
    #[ORM\Column(type: 'float')]
    private float $batteryCapacityKwh = 0.0;

    #[ORM\Column(type: 'float')]
    private float $currentChargePercent = 0.0;

    #[ORM\Column(type: 'integer')]
    private int $autonomyKm = 0;

    public function getBatteryCapacityKwh(): float
    {
        return $this->batteryCapacityKwh;
    }

    public function setBatteryCapacityKwh(float $batteryCapacityKwh): self
    {
        $this->batteryCapacityKwh = $batteryCapacityKwh;
        return $this;
    }

    public function getCurrentChargePercent(): float
    {
        return $this->currentChargePercent;
    }

    public function setCurrentChargePercent(float $currentChargePercent): self
    {
        $this->currentChargePercent = $currentChargePercent;
        return $this;
    }

    public function getAutonomyKm(): int
    {
        return $this->autonomyKm;
    }

    public function setAutonomyKm(int $autonomyKm): self
    {
        $this->autonomyKm = $autonomyKm;
        return $this;
    }

    public function getType(): string
    {
        return 'electric';
    }
}
