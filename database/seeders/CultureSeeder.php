<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'NAIDOC Week'],
            [
                'title' => 'NAIDOC Week',
                'happened_on' => 'The week the committee sets',
                'place' => 'Australia',
                'summary' => 'A national week for Aboriginal and Torres Strait Islander peoples. The committee publishes the dates and the theme.',
                'practice' => 'Do not print a date until that poster exists.',
                'source' => 'National NAIDOC Committee',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A Pacific constitution day'],
            [
                'title' => 'A Pacific constitution day',
                'happened_on' => 'The country publishes it',
                'place' => 'Samoa, Tonga, Cook Islands, Fiji',
                'summary' => 'Teuila, Heilala, Te Maeva Nui, and Hibiscus are different national festivals.',
                'practice' => 'One card, one country, one year\'s dates.',
                'source' => 'National tourism and government calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Matariki'],
            [
                'title' => 'Matariki',
                'happened_on' => '10 July 2026',
                'place' => 'Aotearoa New Zealand',
                'summary' => 'The Māori new year, a Friday public holiday in 2026. The cluster rises. Communities remember the dead and plan the year.',
                'practice' => 'Use the reo the iwi uses. This card is not a karakia.',
                'source' => 'New Zealand public holiday calendar and Ethnic Communities date list, 2026',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Waitangi Day'],
            [
                'title' => 'Waitangi Day',
                'happened_on' => '6 February',
                'place' => 'Aotearoa New Zealand',
                'summary' => 'The day of the 1840 treaty. It is a public holiday and a political day, not a costume event.',
                'practice' => 'Read a short history from a Māori and a Crown source before you write a caption.',
                'source' => 'New Zealand public holiday',
            ]
        );
    }
}
