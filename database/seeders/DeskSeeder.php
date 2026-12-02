<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\VedaPage::query()->updateOrCreate(
            ['hymn_ref' => 'Hymn 1'],
            [
                'hymn_ref' => 'Hymn 1',
                'veda_name' => 'rig',
                'read_on' => '2026-12-02',
                'translation' => 'Translation 1',
                'marked_line' => 'Marked line 1',
                'study' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\VedaPage::query()->updateOrCreate(
            ['hymn_ref' => 'Hymn 2'],
            [
                'hymn_ref' => 'Hymn 2',
                'veda_name' => 'sama',
                'read_on' => '2026-12-03',
                'translation' => 'Translation 2',
                'marked_line' => 'Marked line 2',
                'study' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\VedaPage::query()->updateOrCreate(
            ['hymn_ref' => 'Hymn 3'],
            [
                'hymn_ref' => 'Hymn 3',
                'veda_name' => 'yajur',
                'read_on' => '2026-12-04',
                'translation' => 'Translation 3',
                'marked_line' => 'Marked line 3',
                'study' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Vedapage Temple',
                'reach' => 'desk1@vedas-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Vedapage Temple',
                'reach' => 'desk2@vedas-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Vedapage Temple',
                'reach' => 'desk3@vedas-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
