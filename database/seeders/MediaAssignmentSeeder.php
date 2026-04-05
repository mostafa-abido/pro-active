<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Assigns on-disk images under storage/app/public to CMS records.
 * Paths are relative to the public disk root (exposed via /storage/...).
 *
 * File inventory is matched to Figma categories: services, team, facility gallery, hero.
 */
class MediaAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        /** Existence check on the public disk root */
        $verify = static function (string $relative): bool {
            return File::exists(storage_path('app/public/'.$relative));
        };

        // ── Services: title => storage path on public disk ───────────────
        $serviceImages = [
            'KGG – Krankengymnastik am Gerät' => '3559e7ff11d2042a2d456a236a8a2ed8e99b6d2f.png', // Gerätetraining
            'Manuelle Therapie'               => 'fef10b15cba304761fb86b64b28e2560c1a3981b.png', // manuelle Behandlung
            'Sportphysiotherapie'             => '001b2f46f3dfc8eed90023352bf8f2acbbebec55.png', // Knie / Sportrehab
            'Therapeutisches Klettern / Training' => 'cf2e75623363b7b95e9dc0ded003b29252f446e8.png', // Trainingsstab
            'Physio-/Massage-Therapie'        => 'a4836eeff4285eec1ab25a87a47f7583f996aebf.png', // Massage
            'Lymphdrainage'                   => '16c3b1e8e0705eda7bd04749f1851d7e591cd935.png', // sanfte Betreuung
            'Hausbesuche'                     => '1c045d3828c21366886f1d117eec7c873f6fd3fb.png', // Hausbesuch
            'Physiotherapie'                  => '468543ce0ec71f13777c4fd34504a56bcb541adc.png', // Untersuchung / CMD-artig
        ];

        foreach ($serviceImages as $title => $path) {
            if (! $verify($path)) {
                continue;
            }
            Service::where('title', $title)->update(['image' => $path]);
        }

        // Leftover treatment image → Manuelle Therapie secondary not needed; 7b8565a5 → use as extra gallery
        // neck/shoulder scene
        // ── Team (Unser Team / Figma) ──────────────────────────────────
        $team = [
            [
                'name'        => 'DR/ Gerhard Schröder',
                'title'       => 'Physiotherapeut',
                'description' => 'Staatlich anerkannter Physiotherapeut mit langjähriger Erfahrung in der manuellen Therapie und Rehabilitation.',
                'image'       => '7dda311780a97812c41b38c7a0dbf53e79612af7.png',
                'order'       => 1,
            ],
            [
                'name'        => 'DR/ Klaus Jürgen',
                'title'       => 'Physiotherapeut',
                'description' => 'Spezialisiert auf Sportphysiotherapie und individuelle Behandlungskonzepte für Ihre Gesundheit.',
                'image'       => '51683f74869f30237af2934951828d7f882c0226.png',
                'order'       => 2,
            ],
            [
                'name'        => 'DR/ Ulrich Henschel',
                'title'       => 'Physiotherapeut',
                'description' => 'Ihr Ansprechpartner für ganzheitliche Physiotherapie und persönliche Betreuung in unserer Praxis.',
                'image'       => '913e805c6d930cf722570eed151a9c0ada44804d.png',
                'order'       => 3,
            ],
        ];

        foreach ($team as $row) {
            $img = $row['image'];
            unset($row['image']);
            if (! $verify($img)) {
                continue;
            }
            TeamMember::updateOrCreate(
                ['name' => $row['name']],
                array_merge($row, ['image' => $img, 'is_active' => true])
            );
        }

        // ── Gallery: Praxis & Equipment (Figma Bildergalerie) ────────────
        $gallery = [
            ['path' => '1b7699455e3dc4ebb679d7ad8b68b08f9eb36b4e.jpg', 'caption' => 'Behandlungsraum'],
            ['path' => '2f19f41157e6218f40d476c1b690da0de26c964d.jpg', 'caption' => 'Empfang'],
            ['path' => 'a5e948107a0ff2dcd3ea502162a3c4423602e712.jpg', 'caption' => 'Training & Therapiefläche'],
            ['path' => 'cf179c387af8ec7d972cd7c2b32fef2b738b0883.jpg', 'caption' => 'Therapieraum'],
            ['path' => 'f7417a1fd1c6624b937adf797a727e330b343f49.jpg', 'caption' => 'Behandlung'],
            ['path' => 'acb7512ed933882b503c3521bae392c5b7a3d5b4.png', 'caption' => 'Kinesio-Taping'],
            ['path' => '7b8565a5586b36251e39f6d3c11dfa822145fbc0.png', 'caption' => 'Manuelle Therapie'],
        ];

        $order = 0;
        foreach ($gallery as $item) {
            if (! $verify($item['path'])) {
                continue;
            }
            GalleryImage::updateOrCreate(
                ['image_path' => $item['path']],
                [
                    'caption'   => $item['caption'],
                    'order'     => ++$order,
                    'is_active' => true,
                ]
            );
        }

        // ── Hero: Hintergrund (großflächig) ─────────────────────────────
        $heroBgCandidates = [
            'hero/01KNBRATFRYV3AREXYT80QBTWH.jpg',
            '9ff1650c8bd41d277d34fa1998712a3d1f7e93de.jpg',
        ];
        foreach ($heroBgCandidates as $candidate) {
            if ($verify($candidate)) {
                Setting::updateOrCreate(
                    ['key' => 'hero_background_image'],
                    ['value' => $candidate, 'group' => 'hero']
                );
                break;
            }
        }

        // ── Home-visit section image: Praxis / Aktivität ────────────────
        $homeVisitImg = 'a5e948107a0ff2dcd3ea502162a3c4423602e712.jpg';
        if ($verify($homeVisitImg)) {
            Setting::updateOrCreate(
                ['key' => 'home_visit_image'],
                ['value' => $homeVisitImg, 'group' => 'home_visit']
            );
        }
    }
}
