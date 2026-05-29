<?php

namespace App\Command;

use App\Entity\Address;
use App\Entity\Employee;
use App\Entity\FleetManager;
use App\Entity\ElectricVehicle;
use App\Entity\ThermalVehicle;
use App\Entity\VehicleStatus;
use App\Entity\Booking;
use App\Entity\CarpoolTrip;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:populate-flexdrive',
    description: 'Seed the database with AST FlexDrive sample data without duplicates.',
)]
class PopulateFlexDriveCommand extends Command
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Populating AST FlexDrive Database');

        // 1. Employees
        $employeesData = [
            [
                'firstName' => 'Alice',
                'lastName' => 'Martin',
                'birthDate' => '1990-01-01',
                'street' => '1 Rue des Fleurs',
                'city' => 'Paris',
                'postalCode' => '75001',
                'badgeNumber' => 'EMP-001'
            ],
            [
                'firstName' => 'Jean',
                'lastName' => 'Dupont',
                'birthDate' => '1985-05-15',
                'street' => '2 Rue de la Paix',
                'city' => 'Lyon',
                'postalCode' => '69002',
                'badgeNumber' => 'EMP-002'
            ],
            [
                'firstName' => 'Marie',
                'lastName' => 'Curie',
                'birthDate' => '1993-09-20',
                'street' => '3 Avenue de la République',
                'city' => 'Lille',
                'postalCode' => '59000',
                'badgeNumber' => 'EMP-003'
            ]
        ];

        $employees = [];
        foreach ($employeesData as $data) {
            $employee = $this->entityManager->getRepository(Employee::class)->findOneBy(['badgeNumber' => $data['badgeNumber']]);
            if (!$employee) {
                $employee = new Employee();
                $employee->setFirstName($data['firstName'])
                    ->setLastName($data['lastName'])
                    ->setBirthDate(new \DateTimeImmutable($data['birthDate']))
                    ->setBadgeNumber($data['badgeNumber']);
                $employee->getAddress()
                    ->setStreet($data['street'])
                    ->setCity($data['city'])
                    ->setPostalCode($data['postalCode']);
                
                $this->entityManager->persist($employee);
                $io->info(sprintf('Created Employee: %s %s', $data['firstName'], $data['lastName']));
            } else {
                $io->note(sprintf('Employee %s already exists.', $data['badgeNumber']));
            }
            $employees[$data['badgeNumber']] = $employee;
        }

        // 2. Fleet Managers
        $managersData = [
            [
                'firstName' => 'Lucas',
                'lastName' => 'Morel',
                'birthDate' => '1980-03-12',
                'street' => '4 Boulevard Lafayette',
                'city' => 'Clermont-Ferrand',
                'postalCode' => '63000',
                'canValidateLoans' => true
            ]
        ];

        foreach ($managersData as $data) {
            $manager = $this->entityManager->getRepository(FleetManager::class)->findOneBy([
                'firstName' => $data['firstName'],
                'lastName' => $data['lastName']
            ]);
            if (!$manager) {
                $manager = new FleetManager();
                $manager->setFirstName($data['firstName'])
                    ->setLastName($data['lastName'])
                    ->setBirthDate(new \DateTimeImmutable($data['birthDate']))
                    ->setCanValidateLoans($data['canValidateLoans']);
                $manager->getAddress()
                    ->setStreet($data['street'])
                    ->setCity($data['city'])
                    ->setPostalCode($data['postalCode']);
                
                $this->entityManager->persist($manager);
                $io->info(sprintf('Created FleetManager: %s %s', $data['firstName'], $data['lastName']));
            } else {
                $io->note(sprintf('FleetManager %s %s already exists.', $data['firstName'], $data['lastName']));
            }
        }

        $this->entityManager->flush();

        // 3. Vehicles (Electric)
        $electricData = [
            [
                'brand' => 'Tesla',
                'model' => 'Model 3',
                'licensePlate' => 'EV-123-AA',
                'status' => VehicleStatus::DISPONIBLE,
                'batteryCapacityKwh' => 75.0,
                'currentChargePercent' => 85.0,
                'autonomyKm' => 420
            ],
            [
                'brand' => 'Renault',
                'model' => 'Zoe',
                'licensePlate' => 'EV-456-BB',
                'status' => VehicleStatus::EN_CHARGE,
                'batteryCapacityKwh' => 52.0,
                'currentChargePercent' => 20.0,
                'autonomyKm' => 300
            ]
        ];

        $vehicles = [];
        foreach ($electricData as $data) {
            $vehicle = $this->entityManager->getRepository(ElectricVehicle::class)->findOneBy(['licensePlate' => $data['licensePlate']]);
            if (!$vehicle) {
                $vehicle = new ElectricVehicle();
                $vehicle->setBrand($data['brand'])
                    ->setModel($data['model'])
                    ->setLicensePlate($data['licensePlate'])
                    ->setStatus($data['status'])
                    ->setBatteryCapacityKwh($data['batteryCapacityKwh'])
                    ->setCurrentChargePercent($data['currentChargePercent'])
                    ->setAutonomyKm($data['autonomyKm']);
                
                $this->entityManager->persist($vehicle);
                $io->info(sprintf('Created Electric Vehicle: %s %s (%s)', $data['brand'], $data['model'], $data['licensePlate']));
            } else {
                $io->note(sprintf('Vehicle %s already exists.', $data['licensePlate']));
            }
            $vehicles[$data['licensePlate']] = $vehicle;
        }

        // 4. Vehicles (Thermal)
        $thermalData = [
            [
                'brand' => 'Peugeot',
                'model' => '3008',
                'licensePlate' => 'TH-789-CC',
                'status' => VehicleStatus::DISPONIBLE,
                'fuelType' => 'Diesel',
                'critAirCategory' => 2
            ],
            [
                'brand' => 'Volkswagen',
                'model' => 'Golf',
                'licensePlate' => 'TH-012-DD',
                'status' => VehicleStatus::EN_MAINTENANCE,
                'fuelType' => 'Essence',
                'critAirCategory' => 1
            ]
        ];

        foreach ($thermalData as $data) {
            $vehicle = $this->entityManager->getRepository(ThermalVehicle::class)->findOneBy(['licensePlate' => $data['licensePlate']]);
            if (!$vehicle) {
                $vehicle = new ThermalVehicle();
                $vehicle->setBrand($data['brand'])
                    ->setModel($data['model'])
                    ->setLicensePlate($data['licensePlate'])
                    ->setStatus($data['status'])
                    ->setFuelType($data['fuelType'])
                    ->setCritAirCategory($data['critAirCategory']);
                
                $this->entityManager->persist($vehicle);
                $io->info(sprintf('Created Thermal Vehicle: %s %s (%s)', $data['brand'], $data['model'], $data['licensePlate']));
            } else {
                $io->note(sprintf('Vehicle %s already exists.', $data['licensePlate']));
            }
            $vehicles[$data['licensePlate']] = $vehicle;
        }

        $this->entityManager->flush();

        // 5. Bookings
        $bookingsData = [
            [
                'employeeBadge' => 'EMP-001',
                'vehiclePlate' => 'EV-123-AA',
                'startDate' => '2026-05-20 08:00:00',
                'endDate' => '2026-05-25 18:00:00'
            ],
            [
                'employeeBadge' => 'EMP-002',
                'vehiclePlate' => 'TH-789-CC',
                'startDate' => '2026-05-28 09:00:00',
                'endDate' => '2026-05-30 17:00:00'
            ]
        ];

        foreach ($bookingsData as $data) {
            $empObj = $employees[$data['employeeBadge']];
            $vehObj = $vehicles[$data['vehiclePlate']];
            $startDateObj = new \DateTimeImmutable($data['startDate']);

            $booking = $this->entityManager->getRepository(Booking::class)->findOneBy([
                'employee' => $empObj,
                'vehicle' => $vehObj,
                'startDate' => $startDateObj
            ]);

            if (!$booking) {
                $booking = new Booking();
                $booking->setEmployee($empObj)
                    ->setVehicle($vehObj)
                    ->setStartDate($startDateObj)
                    ->setEndDate(new \DateTimeImmutable($data['endDate']));
                
                $this->entityManager->persist($booking);
                $io->info(sprintf('Created Booking: %s reserves %s', $data['employeeBadge'], $data['vehiclePlate']));
            } else {
                $io->note(sprintf('Booking for %s of %s on %s already exists.', $data['employeeBadge'], $data['vehiclePlate'], $data['startDate']));
            }
        }

        // 6. Carpool Trips
        $carpoolData = [
            [
                'driverBadge' => 'EMP-001', // Alice Martin
                'departureSite' => 'Clermont-Ferrand',
                'availableSeats' => 3,
                'passengerBadges' => ['EMP-002', 'EMP-003'] // Jean Dupont, Marie Curie
            ]
        ];

        foreach ($carpoolData as $data) {
            $driverObj = $employees[$data['driverBadge']];
            
            $passengerIds = [];
            foreach ($data['passengerBadges'] as $badge) {
                $passengerIds[] = $employees[$badge]->getId();
            }

            $trip = $this->entityManager->getRepository(CarpoolTrip::class)->findOneBy([
                'driver' => $driverObj,
                'departureSite' => $data['departureSite']
            ]);

            if (!$trip) {
                $trip = new CarpoolTrip();
                $trip->setDriver($driverObj)
                    ->setDepartureSite($data['departureSite'])
                    ->setAvailableSeats($data['availableSeats'])
                    ->setPassengerIds($passengerIds);
                
                $this->entityManager->persist($trip);
                $io->info(sprintf('Created CarpoolTrip by %s from %s', $data['driverBadge'], $data['departureSite']));
            } else {
                $io->note(sprintf('CarpoolTrip by %s from %s already exists.', $data['driverBadge'], $data['departureSite']));
            }
        }

        $this->entityManager->flush();

        $io->success('AST FlexDrive Database population completed successfully!');

        return Command::SUCCESS;
    }
}
