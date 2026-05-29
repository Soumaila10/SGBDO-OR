<?php

namespace App\Entity;

use App\Repository\VehicleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VehicleRepository::class)]
#[ORM\Table(name: 'ETUDIANT.vehicle')]
#[ORM\Index(name: "idx_vehicle_license_plate", columns: ["license_plate"])]
#[ORM\Index(name: "idx_vehicle_model", columns: ["model"])]
#[ORM\InheritanceType("JOINED")]
#[ORM\DiscriminatorColumn(name: "discr", type: "string")]
#[ORM\DiscriminatorMap(["electric" => ElectricVehicle::class, "thermal" => ThermalVehicle::class])]
abstract class Vehicle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['unsigned' => true])]
    protected ?int $id = null;

    #[ORM\Column(type: 'string', length: 100)]
    protected string $brand = '';

    #[ORM\Column(type: 'string', length: 100)]
    protected string $model = '';

    #[ORM\Column(type: 'string', length: 20, unique: true)]
    protected string $licensePlate = '';

    #[ORM\Column(type: 'string', enumType: VehicleStatus::class)]
    protected VehicleStatus $status = VehicleStatus::DISPONIBLE;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): self
    {
        $this->brand = $brand;
        return $this;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function setModel(string $model): self
    {
        $this->model = $model;
        return $this;
    }

    public function getLicensePlate(): string
    {
        return $this->licensePlate;
    }

    public function setLicensePlate(string $licensePlate): self
    {
        $this->licensePlate = $licensePlate;
        return $this;
    }

    public function getStatus(): VehicleStatus
    {
        return $this->status;
    }

    public function setStatus(VehicleStatus $status): self
    {
        $this->status = $status;
        return $this;
    }

    abstract public function getType(): string;
}
