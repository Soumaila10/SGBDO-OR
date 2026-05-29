<?php

namespace App\Entity;

use App\Repository\CarpoolTripRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CarpoolTripRepository::class)]
#[ORM\Table(name: 'ETUDIANT.carpool_trip')]
class CarpoolTrip
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', options: ['unsigned' => true])]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $departureSite = '';

    #[ORM\Column(type: 'integer')]
    private int $availableSeats = 0;

    #[ORM\ManyToOne(targetEntity: Employee::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Employee $driver = null;

    /**
     * @var array<int>
     */
    #[ORM\Column(type: 'json')]
    private array $passengerIds = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDepartureSite(): string
    {
        return $this->departureSite;
    }

    public function setDepartureSite(string $departureSite): self
    {
        $this->departureSite = $departureSite;
        return $this;
    }

    public function getAvailableSeats(): int
    {
        return $this->availableSeats;
    }

    public function setAvailableSeats(int $availableSeats): self
    {
        $this->availableSeats = $availableSeats;
        return $this;
    }

    public function getDriver(): ?Employee
    {
        return $this->driver;
    }

    public function setDriver(?Employee $driver): self
    {
        $this->driver = $driver;
        return $this;
    }

    /**
     * @return array<int>
     */
    public function getPassengerIds(): array
    {
        return $this->passengerIds;
    }

    /**
     * @param array<int> $passengerIds
     */
    public function setPassengerIds(array $passengerIds): self
    {
        $this->passengerIds = $passengerIds;
        return $this;
    }
}
