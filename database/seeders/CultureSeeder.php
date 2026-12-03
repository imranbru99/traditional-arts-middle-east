<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Sham el-Nessim'],
            [
                'title' => 'Sham el-Nessim',
                'happened_on' => 'Monday after Coptic Easter',
                'place' => 'Egypt',
                'summary' => 'A spring day outdoors, with salted fish and onion. The Monday depends on the Coptic date.',
                'practice' => 'Do not fix it to a Gregorian day in this app until the year\'s Easter is published.',
                'source' => 'Egyptian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Maqam'],
            [
                'title' => 'Maqam',
                'happened_on' => 'A mode, not a song',
                'place' => 'Arab, Turkish, and Persian music',
                'summary' => 'A maqam is a path of notes. The oud, the nay, and the setar do not play the same repertoire.',
                'practice' => 'Name the instrument and the tradition.',
                'source' => 'Music practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A courtyard house'],
            [
                'title' => 'A courtyard house',
                'happened_on' => 'The old city',
                'place' => 'Fez, Tunis, Damascus, Yazd',
                'summary' => 'These medinas are not one postcard. Each has its own craft street.',
                'practice' => 'Name the city in the caption.',
                'source' => 'Public places',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Zellige and gypsum'],
            [
                'title' => 'Zellige and gypsum',
                'happened_on' => 'Pattern',
                'place' => 'Morocco and the Gulf differ',
                'summary' => 'Cut tile in Fez is not the gypsum carving of the Gulf.',
                'practice' => 'Credit the city of the workshop.',
                'source' => 'Craft custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ramadan 2026'],
            [
                'title' => 'Ramadan 2026',
                'happened_on' => 'From about 18–20 February',
                'place' => 'Muslim communities',
                'summary' => 'The fast month. Listings used here put the start around 18–20 February 2026. The night is local.',
                'practice' => 'Suhoor before dawn, iftar at maghrib. A guest does not eat in front of a fasting person in their house.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Eid al-Fitr'],
            [
                'title' => 'Eid al-Fitr',
                'happened_on' => 'About 19–20 March 2026',
                'place' => 'Muslim communities',
                'summary' => 'The feast that ends Ramadan. Many 2026 listings fall on 19–20 March, still subject to the moon.',
                'practice' => 'Wear what the family wears. Visit in the order the elders set.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
    }
}
