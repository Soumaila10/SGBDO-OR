# ⚡ AST FlexDrive — Application d'Éco-Mobilité et de Gestion de Flotte

**AST FlexDrive** est une application web d'éco-mobilité et de gestion de flotte conçue pour l'entreprise **AST**. Elle permet de gérer à la fois les réservations de véhicules de service professionnels par les employés et l'organisation de trajets de covoiturage domicile-travail.

Ce document présente l'architecture du projet, sa modélisation Objet-Relationnelle (ORM), les détails de sa base de données PostgreSQL, et ses fonctionnalités clés pour vous servir de support de présentation.

---

## 📋 1. Contexte & Objectifs du Projet

Dans le cadre de sa transition écologique et de l'optimisation de ses ressources, l'entreprise AST souhaite :
1. **Optimiser la gestion de sa flotte** : suivre l'état des véhicules (électriques et thermiques), planifier la maintenance, et s'assurer que les véhicules électriques restent chargés.
2. **Faciliter la mobilité professionnelle** : permettre aux salariés de réserver des véhicules de service pour leurs déplacements professionnels.
3. **Encourager l'éco-mobilité** : proposer un module de covoiturage domicile-travail pour réduire l'empreinte carbone globale des trajets des salariés.

---

## 🛠️ 2. Stack Technique & Architecture

L'application repose sur une architecture moderne couplant la puissance de l'ORM Symfony et les capacités avancées du SGBDR PostgreSQL :
* **Framework Backend** : Symfony 8+ (PHP 8.2+) avec contrôleurs légers et routage par attributs.
* **Moteur de Templates** : Twig avec un système de design premium (CSS Vanilla, Dark Mode, design épuré, responsive).
* **Mapping Objet-Relationnel** : Doctrine ORM, configuré pour cibler le schéma spécifique `etudiant` de PostgreSQL.
* **Base de Données** : PostgreSQL 16 (hébergé sous Docker).

---

## 💾 3. Modélisation Objet-Relationnelle & PostgreSQL (Schéma `etudiant`)

L'application applique rigoureusement les concepts avancés d'héritage et de types de l'ORM pour structurer la base de données.

```mermaid
classDiagram
    class Person {
        <<Abstract>>
        +int id
        +string lastName
        +string firstName
        +DateTime birthDate
        +Address address
    }
    class Employee {
        +string badgeNumber
    }
    class FleetManager {
        +bool canValidateLoans
    }
    class Vehicle {
        <<Abstract>>
        +int id
        +string brand
        +string model
        +string licensePlate
        +VehicleStatus status
    }
    class ElectricVehicle {
        +float batteryCapacityKwh
        +float currentChargePercent
        +int autonomyKm
    }
    class ThermalVehicle {
        +string fuelType
        +int critAirCategory
    }
    class Booking {
        +int id
        +DateTime startDate
        +DateTime endDate
        +Vehicle vehicle
        +Employee employee
    }
    class CarpoolTrip {
        +int id
        +string departureSite
        +int availableSeats
        +Employee driver
        +array passengerIds
    }
    
    Person <|-- Employee
    Person <|-- FleetManager
    Vehicle <|-- ElectricVehicle
    Vehicle <|-- ThermalVehicle
    Booking --> Vehicle : reserves
    Booking --> Employee : booked_by
    CarpoolTrip --> Employee : driven_by
```

### A. Hiérarchie des Personnes (Stratégie `SINGLE_TABLE`)
Pour la gestion du personnel, nous utilisons l'héritage par table unique dans la table `etudiant.person`.
* **`Person` (Abstraite)** : Regroupe les attributs communs (`id`, `lastName`, `firstName`, `birthDate`).
* **`Address` (Objet Embarqué / Value Object)** : Encapsule les champs `street`, `city`, et `postalCode`. Il est aplati directement dans la table parente sous forme de colonnes `address_street`, `address_city`, `address_postal_code`.
* **`Employee`** : Ajoute la propriété spécifique `badgeNumber`.
* **`FleetManager`** : Ajoute le booléen `canValidateLoans` (droits de validation de prêts).
* *Discriminant* : La colonne `discr` stocke la valeur de sous-classe (`employee` ou `manager`).

### B. Hiérarchie des Véhicules (Stratégie `JOINED`)
Pour les véhicules de service, nous utilisons l'héritage par jointure (`JOINED`), reflétant fidèlement l'héritage PostgreSQL.
* **`Vehicle` (Mère)** : Table `etudiant.vehicle` contenant l'ID, la marque, le modèle, la plaque d'immatriculation et le statut. Un index ORM unique est placé sur `license_plate` pour assurer l'intégrité, et un index standard sur `model`.
* **`ElectricVehicle` (Fille)** : Table `etudiant.electric_vehicle` liée par clé étrangère cascade à `vehicle`. Stocke la capacité de batterie (`battery_capacity_kwh`), le niveau de charge (`current_charge_percent`) et l'autonomie (`autonomy_km`).
* **`ThermalVehicle` (Fille)** : Table `etudiant.thermal_vehicle` liée par clé étrangère cascade à `vehicle`. Stocke le type de carburant (`fuel_type` : Essence/Diesel) et la catégorie `crit_air_category`.
* **`VehicleStatus` (Enum PHP 8)** : Contraint les valeurs de statut de véhicule en base de données : `Disponible`, `En charge` ou `En maintenance`.

### C. Réservations (`Booking`)
La table `etudiant.booking` représente les réservations de véhicules professionnelles.
* Liaisons `ManyToOne` vers `Vehicle` et `Employee` (clé étrangère avec cascade en suppression pour préserver l'intégrité).

### D. Covoiturages (`CarpoolTrip`)
La table `etudiant.carpool_trip` gère les trajets domicile-travail.
* Liaison `ManyToOne` vers `Employee` pour identifier le conducteur (`driver`).
* **Simulation de Tableau (`passengerIds` JSON)** : Stocke la liste des identifiants des passagers (`INT[]`) sous forme de tableau JSON directement dans la table. Cela évite la création d'une table de jointure intermédiaire et accélère les performances de lecture.

---

## 🖥️ 4. Fonctionnalités Applicatives (Le Dashboard)

L'interface de l'application est divisée en 4 grandes pages dynamiques et interactives :

### 1. Tableau de bord / Statistiques (`/stats`)
C'est le centre de contrôle de l'application :
* **Alertes en temps réel** : Affiche un panneau rouge d'alerte critique si des véhicules électriques ont une charge de batterie inférieure à **30%**, avec incitation immédiate à la recharge.
* **Volume mensuel (DQL custom)** : Agrège et compte les réservations par mois à l'aide de la fonction SQL3 PostgreSQL `TO_CHAR()` enregistrée directement dans Doctrine.
* **Classement d'activité** : Identifie les employés les plus actifs (ayant réservé le plus de véhicules).
* **KPIs de flotte** : Calcule en temps réel l'autonomie moyenne des véhicules électriques, les capacités de batteries et les catégories Crit'Air moyennes de la flotte thermique.

### 2. Flotte de Véhicules (`/vehicles`)
* **Indexation par motorisation** : Sépare visuellement les véhicules électriques (avec barres de progression de batterie verte/rouge en fonction du pourcentage) et les véhicules thermiques.
* **Fiche détaillée (`/vehicles/{id}`)** : Affiche les détails techniques du véhicule ainsi que son **historique complet de réservations** (marquées comme *Terminées*, *En cours*, ou *Planifiées*).

### 3. Réservations Professionnelles (`/bookings`)
* Liste l'ensemble des réservations de l'entreprise, en affichant l'identité de l'employé, son badge, le véhicule emprunté, l'immatriculation et la période de réservation, avec un badge de statut calculé dynamiquement.

### 4. Covoiturages (`/carpools`)
* Liste les trajets de covoiturage proposés par les conducteurs.
* **Résolution d'identifiants** : Extrait le tableau d'IDs stocké en JSON pour requêter et afficher nominativement les passagers inscrits au trajet.

---

## ⚡ 5. Commandes Utiles pour la Présentation

Voici les commandes principales que vous pouvez présenter pour prouver le bon fonctionnement backend :

### Peupler la base de données de test (Idempotent)
```bash
docker exec -w /var/www/app php-postgresl php bin/console app:populate-flexdrive
```
*Cette commande insère un jeu de données complet (4 véhicules, 4 employés/managers, 2 réservations, 1 covoiturage) de façon sécurisée (vérifie les doublons).*

### Valider le schéma de base de données Doctrine
```bash
docker exec -w /var/www/app php-postgresl php bin/console doctrine:schema:validate
```
*Prouve que les classes d'entités PHP et la structure réelle des tables PostgreSQL dans le schéma `etudiant` sont synchronisées à 100%.*

### Voir les routes de l'application
```bash
docker exec -w /var/www/app php-postgresl php bin/console debug:router
```
*Affiche toutes les adresses configurées sur les contrôleurs de l'application.*