<?php

namespace App\Controller;

use App\Repository\VehicleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VehicleController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function indexRedirect(): Response
    {
        return $this->redirectToRoute('vehicle_list');
    }

    #[Route('/vehicles', name: 'vehicle_list')]
    public function list(VehicleRepository $vehicleRepository): Response
    {
        $vehicles = $vehicleRepository->findAll();

        $electricVehicles = [];
        $thermalVehicles = [];
        foreach ($vehicles as $vehicle) {
            if ($vehicle->getType() === 'electric') {
                $electricVehicles[] = $vehicle;
            } elseif ($vehicle->getType() === 'thermal') {
                $thermalVehicles[] = $vehicle;
            }
        }

        return $this->render('vehicles/index.html.twig', [
            'electricVehicles' => $electricVehicles,
            'thermalVehicles' => $thermalVehicles
        ]);
    }

    #[Route('/vehicles/{id}', name: 'vehicle_show')]
    public function show(int $id, VehicleRepository $vehicleRepository, \App\Repository\BookingRepository $bookingRepository): Response
    {
        $vehicle = $vehicleRepository->find($id);
        if (!$vehicle) {
            throw $this->createNotFoundException('Véhicule non trouvé');
        }

        $bookings = $bookingRepository->findBy(['vehicle' => $vehicle], ['startDate' => 'DESC']);

        return $this->render('vehicles/show.html.twig', [
            'vehicle' => $vehicle,
            'bookings' => $bookings
        ]);
    }
}
