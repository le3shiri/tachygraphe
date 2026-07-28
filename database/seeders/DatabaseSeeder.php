<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Faq;
use App\Models\Client;
use App\Models\Vehicle;
use App\Models\Appointment;
use App\Models\Equipment;
use App\Models\Prospect;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(['email' => 'admin@detroit.ma'], [
            'name'     => 'Administrateur Detroit',
            'email'    => 'admin@detroit.ma',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        // Services
        $services = [
            ['name_fr'=>'Installation de chronotachygraphes','description_fr'=>'Installation conforme aux exigences réglementaires sur tous types de véhicules concernés (numériques et intelligents).','icon'=>'fa-plug','order'=>1,'duration_minutes'=>120],
            ['name_fr'=>'Vérification périodique','description_fr'=>'Contrôle complet du chronotachygraphe afin de garantir son bon fonctionnement, sa conformité et la validité des données enregistrées.','icon'=>'fa-check-circle','order'=>2,'duration_minutes'=>90],
            ['name_fr'=>'Vérification après installation','description_fr'=>'Après chaque installation ou intervention, nous réalisons l\'ensemble des contrôles techniques nécessaires avant remise en service.','icon'=>'fa-wrench','order'=>3,'duration_minutes'=>60],
            ['name_fr'=>'Étalonnage et calibration','description_fr'=>'Nos opérations d\'étalonnage garantissent la précision des mesures conformément aux exigences techniques applicables.','icon'=>'fa-sliders-h','order'=>4,'duration_minutes'=>90],
            ['name_fr'=>'Contrôle des limiteurs de vitesse','description_fr'=>'Contrôle, vérification et réglage des limiteurs de vitesse conformément aux réglementations en vigueur.','icon'=>'fa-gauge-high','order'=>5,'duration_minutes'=>60],
            ['name_fr'=>'Assistance technique','description_fr'=>'Diagnostic, conseils techniques et accompagnement des professionnels du transport pour toute problématique liée aux tachygraphes.','icon'=>'fa-headset','order'=>6,'duration_minutes'=>45],
        ];
        foreach ($services as $s) {
            Service::updateOrCreate(['name_fr' => $s['name_fr']], array_merge($s, ['active' => true]));
        }

        // FAQs
        $faqs = [
            ['question_fr'=>'Quand dois-je effectuer la vérification de mon chronotachygraphe ?','answer_fr'=>'La vérification périodique doit être réalisée tous les 2 ans ou après toute intervention technique sur le véhicule (réparation, remplacement de pneumatiques, modification de la transmission, etc.). Elle est obligatoire pour tous les véhicules soumis à la réglementation.','order'=>1],
            ['question_fr'=>'Combien de temps dure une vérification périodique ?','answer_fr'=>'La durée d\'une vérification périodique est généralement de 1h30 à 2h selon le type d\'appareil et l\'état du véhicule. Notre équipe s\'efforce toujours de minimiser l\'immobilisation de votre véhicule.','order'=>2],
            ['question_fr'=>'Puis-je prendre rendez-vous en ligne ?','answer_fr'=>'Oui. Notre plateforme en ligne vous permet de soumettre votre demande de rendez-vous 24h/24. Notre équipe vous confirmera le créneau dans les plus brefs délais.','order'=>3],
            ['question_fr'=>'Quels véhicules sont concernés ?','answer_fr'=>'Tous les véhicules de plus de 3,5 tonnes de poids maximal autorisé et les véhicules de transport de personnes de plus de 9 places sont soumis à l\'obligation du chronotachygraphe selon la réglementation en vigueur.','order'=>4],
            ['question_fr'=>'Comment fonctionne votre système d\'alertes ?','answer_fr'=>'Notre système vous envoie automatiquement des rappels 30 jours, 15 jours, 7 jours et la veille de l\'échéance de vérification de chaque véhicule de votre flotte, par email ou WhatsApp.','order'=>5],
            ['question_fr'=>'Quelle est la différence entre un tachygraphe numérique et intelligent ?','answer_fr'=>'Le tachygraphe numérique (2e génération) enregistre les données sur carte à puce. Le tachygraphe intelligent (3e génération, depuis 2019) intègre en plus la communication satellite GNSS et la communication à distance avec les autorités de contrôle.','order'=>6],
        ];
        foreach ($faqs as $f) {
            Faq::updateOrCreate(['question_fr' => $f['question_fr']], array_merge($f, ['active' => true]));
        }

        // Demo client + vehicle
        $client = Client::updateOrCreate(['phone' => '+212600000001'], [
            'company'      => 'Transport Alami SARL',
            'contact_name' => 'Mohammed Alami',
            'phone'        => '+212600000001',
            'email'        => 'alami@transport-demo.ma',
            'city'         => 'Casablanca',
        ]);

        $vehicle = Vehicle::updateOrCreate(['plate' => '12345-A-1'], [
            'client_id'       => $client->id,
            'plate'           => '12345-A-1',
            'type'            => 'camion',
            'brand'           => 'Mercedes',
            'model'           => 'Actros',
            'year'            => 2021,
            'tachograph_type' => 'Numérique',
            'last_check_date' => now()->subMonths(20),
            'next_check_date' => now()->addDays(15),
            'status'          => 'conforme',
        ]);

        Appointment::updateOrCreate(['client_id' => $client->id, 'scheduled_at' => now()->addDays(2)->setTime(9, 0)], [
            'client_id'    => $client->id,
            'vehicle_id'   => $vehicle->id,
            'service_id'   => Service::first()?->id,
            'scheduled_at' => now()->addDays(2)->setTime(9, 0),
            'status'       => 'planifie',
            'notes'        => 'Vérification périodique à effectuer.',
        ]);

        // Equipments
        $equipments = [
            [
                'name' => 'Banc de contrôle à rouleaux',
                'brand' => 'VDO',
                'model' => 'Maha MBT 2000',
                'serial_number' => 'VDO-MBT-98218-A',
                'purchase_date' => '2023-01-15',
                'last_calibration_date' => now()->subMonths(5),
                'next_calibration_date' => now()->addMonths(7),
                'status' => 'operationnel',
                'notes' => 'Banc principal de l\'atelier.'
            ],
            [
                'name' => 'Générateur de signal optique / Tachytest',
                'brand' => 'Stoneridge',
                'model' => 'Optimo 2',
                'serial_number' => 'SR-OPT-2122-B',
                'purchase_date' => '2024-03-10',
                'last_calibration_date' => now()->subMonths(11),
                'next_calibration_date' => now()->addDays(28),
                'status' => 'operationnel',
                'notes' => 'Appareil portable pour étalonnages rapides.'
            ],
            [
                'name' => 'Manomètre numérique',
                'brand' => 'WIKA',
                'model' => 'CPG1500',
                'serial_number' => 'WK-MAN-3381-C',
                'purchase_date' => '2022-07-20',
                'last_calibration_date' => now()->subMonths(11),
                'next_calibration_date' => now()->addDays(5),
                'status' => 'operationnel',
                'notes' => 'Étalonnage de pression pour limiteurs de vitesse.'
            ]
        ];
        foreach ($equipments as $e) {
            Equipment::updateOrCreate(['serial_number' => $e['serial_number']], $e);
        }

        // Prospects
        $prospects = [
            [
                'name' => 'Karim Bensalah',
                'company' => 'Bensalah Transport Logistique',
                'phone' => '+212611223344',
                'email' => 'contact@bensalah.ma',
                'source' => 'google',
                'status' => 'nouveau',
                'notes' => 'Demande de devis pour l\'étalonnage de 15 camions.',
                'next_followup' => now()->addDays(3),
                'user_id' => User::first()?->id
            ],
            [
                'name' => 'Youssef Taghi',
                'company' => 'Autocars Nord-Sud',
                'phone' => '+212655667788',
                'email' => 'youssef@nord-sud.com',
                'source' => 'whatsapp',
                'status' => 'contacte',
                'notes' => 'Intéressé par le suivi périodique des limiteurs de vitesse.',
                'next_followup' => now()->addDays(1),
                'user_id' => User::first()?->id
            ]
        ];
        foreach ($prospects as $p) {
            Prospect::updateOrCreate(['phone' => $p['phone']], $p);
        }
    }
}
