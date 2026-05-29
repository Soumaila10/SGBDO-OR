<?php

namespace App\Entity;

use App\Repository\EmployeeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EmployeeRepository::class)]
class Employee extends Person
{
    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    private ?string $badgeNumber = null;

    public function getBadgeNumber(): ?string
    {
        return $this->badgeNumber;
    }

    public function setBadgeNumber(?string $badgeNumber): self
    {
        $this->badgeNumber = $badgeNumber;
        return $this;
    }
}
