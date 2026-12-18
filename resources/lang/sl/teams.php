<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'applications' => [
        'accept' => [
            'ok' => 'Uporabnik dodan v ekipo.',
        ],
        'destroy' => [
            'ok' => 'Preklicana prošnja za pridružitev.',
        ],
        'reject' => [
            'ok' => 'Zavrnjena prošnja za pridružitev.',
        ],
        'store' => [
            'ok' => 'Prošnja za pridružitev ekipi poslana.',
        ],
    ],

    'card' => [
        'members' => ':count_delimited član|:count_delimited člana|:count_delimited člani|:count_delimited članov',
    ],

    'create' => [
        'submit' => 'Ustvari Ekipo',

        'form' => [
            'name_help' => 'Ime tvoje ekipe. Ime je trenutno trajno.',
            'short_name_help' => 'Največ 4 znaki.',
            'title' => "No, pa ustvarimo novo ekipo",
        ],

        'intro' => [
            'description' => "Igraj skupaj s prijatelji; obstoječimi ali novimi. Trenutno nisi v ekipi. Pridruži se :search_link z obiskom njihove strani ali pa ustvari sam svojo ekipo na tej strani.",
            'search_link' => 'obstoječa ekipa',
            'title' => 'Ekipa!',
        ],
    ],

    'destroy' => [
        'ok' => 'Ekipa odstranjena.',
    ],

    'edit' => [
        'ok' => 'Nastavite so bile uspešno shranjene.',
        'title' => 'Nastavitve Ekipe',

        'description' => [
            'label' => 'Opis',
            'title' => 'Opis Ekipe',
        ],

        'flag' => [
            'label' => 'Zastava Ekipe',
            'title' => 'Nastavi Zastavo Ekipe',
        ],

        'header' => [
            'label' => 'Naslovna Slika',
            'title' => 'Nastavi Naslovno Sliko',
        ],

        'settings' => [
            'application_help' => 'Ali dovoliš, da se ljudje prijavijo na ekipo',
            'default_ruleset_help' => 'Igralni način, ki je privzeto izbran ob obisku strani ekipe',
            'flag_help' => 'Največja velikost :width×:height',
            'header_help' => 'Največja velikost :width×:height',
            'title' => 'Nastavitve Ekipe',

            'application_state' => [
                'state_0' => 'Zaprto',
                'state_1' => 'Odprto',
            ],
        ],
    ],

    'header_links' => [
        'edit' => 'nastavitve',
        'leaderboard' => 'lestvica',
        'show' => 'informacije',

        'members' => [
            'index' => 'upravljaj s člani',
        ],
    ],

    'leaderboard' => [
        'global_rank' => 'Svetovni Položaj',
    ],

    'members' => [
        'destroy' => [
            'success' => 'Član ekipe odstranjen',
        ],

        'index' => [
            'title' => 'Upravljaj s Člani',

            'applications' => [
                'accept_confirm' => 'Ali želiš dodati uporabnika :user na ekipo?',
                'created_at' => 'Zahtevano Na',
                'empty' => 'Trenutno ni prošenj.',
                'empty_slots' => 'Prosta mesta',
                'empty_slots_overflow' => 'še :count_delimited uporabnik|še :count_delimited uporabnika|še :count_delimited uporabniki|še :count_delimited uporabnikov',
                'reject_confirm' => 'Ali želiš zavrniti prošnjo za pridružitev uporabnika :user?',
                'title' => 'Prošnje za pridružitev',
            ],

            'table' => [
                'joined_at' => 'Datum pridružitve',
                'remove' => 'Odstrani',
                'remove_confirm' => 'Odstrani uporabnika :user iz ekipe?',
                'set_leader' => 'Prenesi vodstvo ekipe',
                'set_leader_confirm' => 'Ali želiš prenesti vodstvo ekipe uporabniku :user?',
                'status' => 'Status',
                'title' => 'Trenutni Člani',
            ],

            'status' => [
                'status_0' => 'Neaktiven',
                'status_1' => 'Aktiven',
            ],
        ],

        'set_leader' => [
            'success' => 'Uporabnik :user je sedaj vodja ekipe.',
        ],
    ],

    'part' => [
        'ok' => 'Zapustil si ekipo ;_;',
    ],

    'show' => [
        'bar' => [
            'chat' => 'Klepet Ekipe',
            'destroy' => 'Razpusti Ekipo',
            'join' => 'Prosi za Pridružitev',
            'join_cancel' => 'Prekliči Pridružitev',
            'part' => 'Zapusti ekipo',
        ],

        'info' => [
            'created' => 'Ustvarjena',
        ],

        'members' => [
            'members' => 'Člani Ekipe',
            'owner' => 'Vodja Ekipe',
        ],

        'sections' => [
            'about' => 'O nas!',
            'info' => 'Informacije',
            'members' => 'Člani',
        ],

        'statistics' => [
            'empty_slots' => ':count_delimited mesto na voljo|:count_delimited mesti na voljo|:count_delimited mesta na voljo|:count_delimited mest na voljo',
            'first_places' => 'Prva mesta',
            'leader' => 'Vodja Ekipe',
            'rank' => 'Položaj',
            'ranked_beatmapsets' => 'Uvrščene mape',
        ],
    ],

    'store' => [
        'ok' => 'Ekipa je bila ustvarjena.',
    ],
];
