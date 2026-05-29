<?php

namespace App\Controller;

use App\Repository\VehicleRepository;
use App\Repository\BookingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StatsController extends AbstractController
{
    #[Route('/stats', name: 'app_stats')]
    public function index(
        VehicleRepository $vehicleRepository,
        BookingRepository $bookingRepository,
        EntityManagerInterface $entityManager
    ): Response {
        // 1. Fleet Vehicle status count & averages
        $statusCounts = $vehicleRepository->countVehiclesByStatus();
        $electricStats = $vehicleRepository->getElectricVehicleStats();
        $thermalStats = $vehicleRepository->getThermalVehicleStats();

        // 2. Monthly booking distribution (DQL with TO_CHAR)
        $bookingsByMonth = $bookingRepository->countBookingsByMonth();

        // 3. Electric vehicles with low battery charge (< 30%)
        $lowChargeElectric = $entityManager->createQuery(
            'SELECT ev FROM App\Entity\ElectricVehicle ev WHERE ev.currentChargePercent < 30'
        )->getResult();

        // 4. Top employees by number of bookings
        $topEmployees = $entityManager->createQuery(
            'SELECT e.firstName, e.lastName, e.badgeNumber, COUNT(b.id) as bookingCount
             FROM App\Entity\Booking b
             JOIN b.employee e
             GROUP BY e.id, e.firstName, e.lastName, e.badgeNumber
             ORDER BY bookingCount DESC'
        )->setMaxResults(5)->getResult();

        // 5. Active bookings count
        $now = new \DateTimeImmutable();
        $activeBookingsCount = $entityManager->createQuery(
            'SELECT COUNT(b.id) FROM App\Entity\Booking b WHERE b.startDate <= :now AND b.endDate >= :now'
        )->setParameter('now', $now)->getSingleScalarResult();

        // 6. Total bookings count
        $totalBookingsCount = $entityManager->createQuery(
            'SELECT COUNT(b.id) FROM App\Entity\Booking b'
        )->getSingleScalarResult();

        return $this->render('stats/index.html.twig', [
            'statusCounts' => $statusCounts,
            'electricStats' => $electricStats,
            'thermalStats' => $thermalStats,
            'bookingsByMonth' => $bookingsByMonth,
            'lowChargeElectric' => $lowChargeElectric,
            'topEmployees' => $topEmployees,
            'activeBookingsCount' => $activeBookingsCount,
            'totalBookingsCount' => $totalBookingsCount,
        ]);
    }
}
