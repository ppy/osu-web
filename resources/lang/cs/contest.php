<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'header' => [
        'small' => 'Soutěž i jinak, než jen klikáním na kruhy.',
        'large' => 'Komunitní soutěže',
    ],

    'index' => [
        'nav_title' => 'výpis',
    ],

    'judge' => [
        'comments' => 'komentáře',
        'hide_judged' => 'skrýt posuzované položky',
        'nav_title' => 'porotce',
        'no_current_vote' => 'ještě jsi nehlasoval.',
        'update' => 'aktualizovat',
        'unsaved_changes' => 'neuložené změny',
        'validation' => [
            'missing_score' => 'chybějící skóre',
            'contest_vote_judged' => 'nelze hlasovat v posuzovaných soutěžích',
        ],
        'voted' => 'Již jsi pro tuto položku hlasoval.',
    ],

    'judge_results' => [
        '_' => 'Výsledky posuzování',
        'creator' => 'autor',
        'hosts_only' => 'Pouze pořadatelé soutěže a administrátoři můžou teď vidět výsledky.',
        'provisional' => 'Posuzování ještě nebylo dokončeno a skóre nemusí být přesná!',
        'score' => 'Skóre',
        'score_std' => 'Standardizované skóre',
        'total_score' => 'celkové skóre',
        'total_score_std' => 'celkové standardizované skóre',
    ],

    'voting' => [
        'host_link' => 'Jsi pořadatelem této soutěže. Podívej se zde na průběžné výsledky!',
        'judge_link' => 'Jsi porotcem této soutěže. Posuď příspěvky zde!',
        'judged_notice' => 'Tato soutěž využívá systém posuzování, porota v současné době zpracovávají příspěvky.',
        'login_required' => 'Pro hlasování se prosím přihlas.',
        'over' => 'Hlasování pro tuto soutěž bylo ukončeno',
        'show_voted_only' => 'Zobrazit odhlasované',

        'best_of' => [
            'none_played' => "Vypadá to, že nemáš odehrané žádné beatmapy, které jsou kvalifikované na tuto soutěž!",
        ],

        'button' => [
            'add' => 'Hlasovat',
            'remove' => 'Odebrat hlas',
            'used_up' => 'Využil jsi všechny svoje hlasy',
        ],

        'progress' => [
            '_' => 'Použito :used / :max hlasů',
        ],

        'requirement' => [
            'playlist_beatmapsets' => [
                'incomplete_play' => 'Musíte nejdříve zahrát všechny beatmapy v daném playlistu než budete moci hlasovat',
            ],
        ],
    ],

    'entry' => [
        '_' => 'vstup',
        'login_required' => 'Pro vstup do soutěže se prosím přihlas.',
        'silenced_or_restricted' => 'Nemůžeš se účastnit soutěží, zatímco je tvůj účet omezený nebo ztlumený.',
        'preparation' => 'Tuto soutěž právě připravujeme. Prosím čekej trpělivě!',
        'drop_here' => 'Tvůj vstup přetáhni sem',
        'allowed_extensions' => ':types soubory jsou přijímány',
        'max_size' => 'Maximální velikost: :limit',
        'required_dimensions' => 'Rozměry musí být :widthx:height',
        'download' => 'Stáhnout .osz',
        'wrong_file_type' => 'Pouze :types soubory jsou přijímány pro tuto soutěž.',
        'wrong_dimensions' => 'Příspěvky do soutěže musí mít rozměry :widthx:height',
        'too_big' => 'Možné vstupy pro tuto soutěž jsou :limit-krát.',
    ],

    'beatmaps' => [
        'download' => 'Stáhnout vstup',
    ],

    'vote' => [
        'list' => 'hlasy',
        'count' => ':count_delimited hlas|:count_delimited hlasy|:count_delimited hlasů',
        'points' => ':count_delimited bod|:count_delimited body|:count_delimited bodů',
        'points_float' => ':points bodů',
    ],

    'dates' => [
        'ended' => 'Ukončeno :date',
        'ended_no_date' => 'Ukončeno',

        'starts' => [
            '_' => 'Začíná :date',
            'soon' => 'brzy™',
        ],
    ],

    'states' => [
        'entry' => 'Vstup otevřen',
        'voting' => 'Hlasování začalo',
        'results' => 'Výsledky vyhlášeny',
    ],

    'show' => [
        'admin' => [
            'page' => 'Zobrazit info a položky',
        ],
    ],
];
