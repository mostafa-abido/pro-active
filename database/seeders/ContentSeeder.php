<?php

namespace Database\Seeders;

use App\Models\ContactInfo;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        // Hero settings
        $heroSettings = [
            'hero_title'            => 'Physiotherapie mit Herz und Kompetenz',
            'hero_subtitle'         => 'Wir begleiten Sie auf dem Weg zu mehr Gesundheit und Wohlbefinden. Professionelle Physiotherapie – individuell, kompetent und einfühlsam.',
            'hero_button_text'      => 'Termin vereinbaren',
            'hero_button_url'       => '/contact',
            'hero_background_image' => '',
        ];
        foreach ($heroSettings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'hero']);
        }

        // Home Visit settings
        $homeVisitSettings = [
            'home_visit_title'       => 'Wir sind für Sie da – zu Hause oder in unserer Praxis',
            'home_visit_description' => 'Ob in unserer modern ausgestatteten Praxis oder bequem bei Ihnen zu Hause – wir kommen zu Ihnen und bieten Ihnen professionelle physiotherapeutische Behandlungen.',
            'home_visit_button_text' => 'Jetzt anfragen',
            'home_visit_button_url'  => '/contact',
            'home_visit_image'       => '',
        ];
        foreach ($homeVisitSettings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'home_visit']);
        }

        // Services
        $services = [
            [
                'title'       => 'KGG – Krankengymnastik am Gerät',
                'description' => 'Gezielte Kräftigung und Stabilisation an medizinischen Trainingsgeräten unter fachkundiger Anleitung.',
                'features'    => ['Individuelle Trainingspläne', 'Moderne Geräteausstattung', 'Fachkundige Betreuung', 'Rehabilitation & Prävention'],
                'button_text' => 'Mehr erfahren',
                'order'       => 1,
            ],
            [
                'title'       => 'Manuelle Therapie',
                'description' => 'Behandlung von Funktionsstörungen des Bewegungsapparates durch gezielte manuelle Techniken.',
                'features'    => ['Gelenkmobilisation', 'Muskelbehandlung', 'Schmerzreduktion', 'Verbesserung der Beweglichkeit'],
                'button_text' => 'Mehr erfahren',
                'order'       => 2,
            ],
            [
                'title'       => 'Sportphysiotherapie',
                'description' => 'Spezialisierte Behandlung und Betreuung von Sportlern bei Verletzungen und zur Leistungssteigerung.',
                'features'    => ['Sportverletzungen', 'Rehabilitationstraining', 'Präventionsmaßnahmen', 'Leistungsoptimierung'],
                'button_text' => 'Mehr erfahren',
                'order'       => 3,
            ],
            [
                'title'       => 'Therapeutisches Klettern / Training',
                'description' => 'Innovative Therapieform, die Kletterübungen zur Verbesserung von Koordination und Kraft nutzt.',
                'features'    => ['Koordinationsverbesserung', 'Kraftaufbau', 'Ganzkörpertraining', 'Motivierende Therapieform'],
                'button_text' => 'Mehr erfahren',
                'order'       => 4,
            ],
            [
                'title'       => 'Physio-/Massage-Therapie',
                'description' => 'Klassische und spezielle Massagetechniken zur Entspannung und Behandlung von Muskelbeschwerden.',
                'features'    => ['Klassische Massage', 'Tiefengewebsmassage', 'Entspannung & Regeneration', 'Muskellockerung'],
                'button_text' => 'Mehr erfahren',
                'order'       => 5,
            ],
            [
                'title'       => 'Lymphdrainage',
                'description' => 'Sanfte Entstauungstherapie zur Behandlung von Lymphödemen und zur Förderung des Lymphflusses.',
                'features'    => ['Manuelle Lymphdrainage', 'Ödembehandlung', 'Sanfte Techniken', 'Entstauungstherapie'],
                'button_text' => 'Mehr erfahren',
                'order'       => 6,
            ],
            [
                'title'       => 'Hausbesuche',
                'description' => 'Professionelle physiotherapeutische Behandlung bequem bei Ihnen zu Hause.',
                'features'    => ['Flexible Terminplanung', 'Gewohnte Umgebung', 'Individuelle Betreuung', 'Für Mobilitätseingeschränkte'],
                'button_text' => 'Mehr erfahren',
                'order'       => 7,
            ],
            [
                'title'       => 'Physiotherapie',
                'description' => 'Umfassende physiotherapeutische Behandlung zur Verbesserung von Bewegung, Kraft und Funktion.',
                'features'    => ['Befundaufnahme', 'Individuelle Behandlung', 'Übungsprogramme', 'Langfristige Betreuung'],
                'button_text' => 'Mehr erfahren',
                'order'       => 8,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['title' => $service['title']], $service + ['is_active' => true]);
        }

        // Testimonials
        $testimonials = [
            [
                'patient_name' => 'Maria S.',
                'content'      => 'Ich bin sehr zufrieden mit der Behandlung. Das Team ist sehr einfühlsam und professionell. Nach nur wenigen Sitzungen habe ich deutliche Verbesserungen gespürt.',
                'rating'       => 5,
                'order'        => 1,
            ],
            [
                'patient_name' => 'Thomas K.',
                'content'      => 'Hervorragende Praxis! Die Therapeuten nehmen sich wirklich Zeit für jeden Patienten und erklären alles genau. Ich kann diese Praxis wärmstens empfehlen.',
                'rating'       => 5,
                'order'        => 2,
            ],
            [
                'patient_name' => 'Anna M.',
                'content'      => 'Nach meiner Operation war ich auf gute Physio angewiesen. Hier wurde ich optimal betreut. Die Fortschritte waren schnell sichtbar. Vielen Dank!',
                'rating'       => 5,
                'order'        => 3,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['patient_name' => $t['patient_name']], $t + ['is_active' => true]);
        }

        // Contact Info
        ContactInfo::updateOrCreate(
            ['id' => 1],
            [
                'address'       => 'Musterstraße 1, 12345 Berlin',
                'phone'         => '+49 30 123456789',
                'email'         => 'info@pro-activ.de',
                'opening_hours' => [
                    ['day' => 'Montag – Freitag', 'hours' => '08:00 – 20:00 Uhr'],
                    ['day' => 'Samstag',           'hours' => '09:00 – 14:00 Uhr'],
                    ['day' => 'Sonntag',           'hours' => 'Geschlossen'],
                ],
                'social_links'  => [
                    'facebook'  => '',
                    'instagram' => '',
                    'youtube'   => '',
                ],
            ]
        );
    }
}
