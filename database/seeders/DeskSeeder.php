<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\KehillaNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 1'],
            [
                'gathering_name' => 'Gathering 1',
                'host_name' => 'Host 1',
                'meets_on' => '2026-12-02',
                'topic_name' => 'Topic 1',
                'open_new' => true,
                'seats' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\KehillaNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 2'],
            [
                'gathering_name' => 'Gathering 2',
                'host_name' => 'Host 2',
                'meets_on' => '2026-12-03',
                'topic_name' => 'Topic 2',
                'open_new' => false,
                'seats' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\KehillaNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 3'],
            [
                'gathering_name' => 'Gathering 3',
                'host_name' => 'Host 3',
                'meets_on' => '2026-12-04',
                'topic_name' => 'Topic 3',
                'open_new' => true,
                'seats' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Kehillahall Shul',
                'reach' => 'desk1@jewish-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Kehillahall Shul',
                'reach' => 'desk2@jewish-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Kehillahall Shul',
                'reach' => 'desk3@jewish-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
