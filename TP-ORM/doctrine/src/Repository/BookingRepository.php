<?php

namespace App\Repository;

use App\Entity\Booking;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Booking>
 */
class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    /**
     * Group bookings by month using custom DQL TO_CHAR function.
     *
     * @return array
     */
    public function countBookingsByMonth(): array
    {
        return $this->createQueryBuilder('b')
            ->select("TO_CHAR(b.startDate, 'YYYY-MM') AS month, COUNT(b.id) AS count")
            ->groupBy('month')
            ->orderBy('month', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
