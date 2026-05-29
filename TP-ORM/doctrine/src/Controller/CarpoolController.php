<?php

namespace App\Controller;

use App\Repository\CarpoolTripRepository;
use App\Repository\EmployeeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CarpoolController extends AbstractController
{
    #[Route('/carpools', name: 'carpool_list')]
    public function list(CarpoolTripRepository $carpoolTripRepository, EmployeeRepository $employeeRepository): Response
    {
        $trips = $carpoolTripRepository->findAll();

        $tripsData = [];
        foreach ($trips as $trip) {
            $passengers = [];
            $passengerIds = $trip->getPassengerIds();
            if (!empty($passengerIds)) {
                $passengers = $employeeRepository->findBy(['id' => $passengerIds]);
            }
            $tripsData[] = [
                'trip' => $trip,
                'passengers' => $passengers
            ];
        }

        return $this->render('carpools/index.html.twig', [
            'tripsData' => $tripsData
        ]);
    }
}
