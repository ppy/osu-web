<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'header' => [
        'small' => 'Tekmuj v več načinih, ne samo v klikanju krogov.',
        'large' => 'Skupnostna tekmovanja',
    ],

    'index' => [
        'nav_title' => 'seznam',
    ],

    'judge' => [
        'comments' => 'komentarji',
        'hide_judged' => 'skrij obravnavane vnose',
        'nav_title' => 'obravnavaj',
        'no_current_vote' => 'nisi še podal glasov.',
        'update' => 'posodobi',
        'unsaved_changes' => 'neshranjene spremembe',
        'validation' => [
            'missing_score' => 'manjkajoč rezultat',
            'contest_vote_judged' => 'glasovanje ni mogoče v tekmovanjih s sojenjem',
        ],
        'voted' => 'Si že dal glas na ta vnos.',
    ],

    'judge_results' => [
        '_' => 'Rezultati sojenja',
        'creator' => 'ustvarjalec',
        'hosts_only' => 'Samo gostitelj in skrbniki tekmovanja lahko trenutno vidijo rezultate.',
        'provisional' => 'Sojenje še ni bilo dokončano, rezultati morda niso natančni!',
        'score' => 'Rezultati',
        'score_std' => 'Standarden rezultat',
        'total_score' => 'skupen rezultat',
        'total_score_std' => 'skupen standarden rezultat',
    ],

    'voting' => [
        'host_link' => 'Ti si gostitelj tega tekmovanja. Poglej predhodne rezultate tukaj!',
        'judge_link' => 'Ti si sodnik v tem tekmovanju. Sodi vnose tukaj!',
        'judged_notice' => 'Tekmovanje uporablja sistem sojenja. Sodniki trenutno pregledujejo vnose.',
        'login_required' => 'Prosimo vpiši se za glasovanje.',
        'over' => 'Glasovanje za to tekmovanje se je zaključilo',
        'show_voted_only' => 'Prikaži glasovane',

        'best_of' => [
            'none_played' => "Videti je, da nisi igral še nobene beatmape, ki so kvalificirane za to tekmovanje!",
        ],

        'button' => [
            'add' => 'Glasuj',
            'remove' => 'Odstrani glas',
            'used_up' => 'Uporabil si vse svoje glasove',
        ],

        'progress' => [
            '_' => ':used / :max uporabljenih glasov',
        ],

        'requirement' => [
            'playlist_beatmapsets' => [
                'incomplete_play' => 'Igrati moraš vse beatmape iz določenih seznamov pred glasovanjem ',
            ],
        ],
    ],

    'entry' => [
        '_' => 'prijava',
        'login_required' => 'Prosimo vpiši se, da se lahko pridružiš tekmovanju.',
        'silenced_or_restricted' => 'Ne moreš se udeležiti tekmovanj, ko si utišan ali imaš omejitev na računu.',
        'preparation' => 'Trenutno pripravljamo to tekmovanje. Prosimo počakaj strpno!',
        'drop_here' => 'Svojo prijavo oddaj tukaj',
        'allowed_extensions' => 'dovoljene so samo datoteke :types',
        'max_size' => 'Največja dovoljena velikost: :limit',
        'required_dimensions' => 'Dimenzije morajo biti :widthx:height',
        'download' => 'Prenesi .osz',
        'wrong_file_type' => 'Samo datoteke tipa :types so dovoljene v tem tekmovanju.',
        'wrong_dimensions' => 'Prijave za to tekmovanje morajo biti :widthx:height',
        'too_big' => 'Dostopov v to tekmovanje je samo do :limit.',
    ],

    'beatmaps' => [
        'download' => 'Prenos vpisa',
    ],

    'vote' => [
        'list' => 'glasovi',
        'count' => ':count_delimited glas|:count_delimited glasov',
        'points' => ':count_delimited točka|:count_delimited točk',
        'points_float' => ':points točk',
    ],

    'dates' => [
        'ended' => 'Zaključeno :date',
        'ended_no_date' => 'Zaključeno',

        'starts' => [
            '_' => 'Začetek :date',
            'soon' => 'soon™',
        ],
    ],

    'states' => [
        'entry' => 'Vpisi odprti',
        'voting' => 'Začetek glasovanja',
        'results' => 'Rezultati objavljeni',
    ],

    'show' => [
        'admin' => [
            'page' => 'Preglej informacije in vnose',
        ],
    ],
];
