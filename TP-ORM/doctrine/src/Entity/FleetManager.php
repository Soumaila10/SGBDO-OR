<?php

namespace App\Entity;

use App\Repository\FleetManagerRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FleetManagerRepository::class)]
class FleetManager extends Person
{
    #[ORM\Column(type: 'boolean', nullable: false, options: ['default' => false])]
    private bool $canValidateLoans = false;

    public function isCanValidateLoans(): bool
    {
        return $this->canValidateLoans;
    }

    public function setCanValidateLoans(bool $canValidateLoans): self
    {
        $this->canValidateLoans = $canValidateLoans;
        return $this;
    }
}
