<?php

namespace App\Repository;

use App\Entity\Vehicle;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Vehicle>
 */
class VehicleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vehicle::class);
    }

    /**
     * Count vehicles by status.
     *
     * @return array
     */
    public function countVehiclesByStatus(): array
    {
        return $this->createQueryBuilder('v')
            ->select('v.status, COUNT(v.id) AS count')
            ->groupBy('v.status')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get aggregate stats for electric vehicles.
     *
     * @return array
     */
    public function getElectricVehicleStats(): array
    {
        return $this->getEntityManager()->createQuery(
            'SELECT AVG(ev.batteryCapacityKwh) as avgCapacity, AVG(ev.autonomyKm) as avgAutonomy FROM App\Entity\ElectricVehicle ev'
        )->getSingleResult();
    }

    /**
     * Get aggregate stats for thermal vehicles.
     *
     * @return array
     */
    public function getThermalVehicleStats(): array
    {
        return $this->getEntityManager()->createQuery(
            'SELECT AVG(tv.critAirCategory) as avgCritAir FROM App\Entity\ThermalVehicle tv'
        )->getSingleResult();
    }
}
