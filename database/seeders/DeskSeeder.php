<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\LangarDay::query()->updateOrCreate(
            ['service_label' => 'Service 1'],
            [
                'service_label' => 'Service 1',
                'served_on' => '2026-12-02',
                'menu_name' => 'Menu 1',
                'plates' => 3,
                'seva_lead' => 'Seva lead 1',
                'ran_short' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\LangarDay::query()->updateOrCreate(
            ['service_label' => 'Service 2'],
            [
                'service_label' => 'Service 2',
                'served_on' => '2026-12-03',
                'menu_name' => 'Menu 2',
                'plates' => 7,
                'seva_lead' => 'Seva lead 2',
                'ran_short' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\LangarDay::query()->updateOrCreate(
            ['service_label' => 'Service 3'],
            [
                'service_label' => 'Service 3',
                'served_on' => '2026-12-04',
                'menu_name' => 'Menu 3',
                'plates' => 11,
                'seva_lead' => 'Seva lead 3',
                'ran_short' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Langarlog Gurdwara',
                'reach' => 'desk1@langar-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Langarlog Gurdwara',
                'reach' => 'desk2@langar-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Langarlog Gurdwara',
                'reach' => 'desk3@langar-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
