<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'hidden_replies' => ':count_delimited válasz elrejtve.|:count_delimited válaszok elrejtve.',

    'authorizations' => [
        'update' => [
            'null_user' => 'A szerkesztéshez be kell lépni.',
            'system_generated' => 'Rendszer által generált posztot nem lehet szerkeszteni.',
            'wrong_user' => 'Csak a tulajdonos szerkesztheti a posztot.',
        ],
    ],

    'events' => [
        'empty' => 'Semmi sem történt... eddig.',
    ],

    'formatting' => [
        'blockquote' => 'Idézet',
        'bold' => 'Félkövér',
        'code_block' => 'Kódblokk',
        'code_inline' => 'Beágyazott kód',
        'image' => 'Kép',
        'italic' => 'Dőlt',
        'link' => 'Link',
    ],

    'index' => [
        'deleted_beatmap' => 'törölve',
        'none_found' => 'Nem található a keresési feltételeknek megfelelő beszélgetés.',
        'title' => 'Beatmap Megbeszélés',

        'form' => [
            '_' => 'Keresés',
            'deleted' => 'Törölt beszélgetések mellékelése',
            'mode' => 'Beatmap mód',
            'only_unresolved' => 'Csak a megoldatlan beszélgetéseket mutasd',
            'show_review_embeds' => 'Értékelő posztok mutatása',
            'types' => 'Üzenettípusok',
            'username' => 'Felhasználónév',

            'beatmapset_status' => [
                '_' => 'Beatmap státusz',
                'all' => 'Mind',
                'disqualified' => 'Diszkvalifikálva',
                'never_qualified' => 'Sohasem kvalifikált',
                'qualified' => 'Kvalifikált',
                'ranked' => 'Rangsorolt',
            ],

            'user' => [
                'label' => 'Felhasználó',
                'overview' => 'Tevékenység áttekintés',
            ],
        ],
    ],

    'item' => [
        'created_at' => 'Beküldés időpontja',
        'deleted_at' => 'Törlés dátuma',
        'message_type' => 'Típus',
        'permalink' => 'Permalink',
    ],

    'nearby_posts' => [
        'confirm' => 'Egy poszt sem foglalkozik a problémámmal',
        'notice' => 'Már vannak posztok :timestamp (:existing_timestamps) körül. Kérlek nézd meg posztolás előtt.',
        'unsaved' => ':count ellenőrzés alatt áll',
    ],

    'owner_editor' => [
        'button' => 'Nehézség',
        'reset_confirm' => 'Visszaállítod ennek a nehézségi szintnek a tulajdonosát?',
        'user' => 'Tulajdonos',
        'version' => 'Nehézség',
    ],

    'refresh' => [
        'checking' => 'Frissítések keresése...',
        'has_updates' => 'A beszélgetésben vannak változások, kattints a frissítéshez.',
        'no_updates' => 'Nincsenek frissítések.',
        'updating' => 'Frissítés...',
    ],

    'reply' => [
        'open' => [
            'guest' => 'Jelentkezz be a válaszoláshoz',
            'user' => 'Válasz',
        ],
    ],

    'review' => [
        'block_count' => ':used / :max blokk használva',
        'go_to_parent' => 'Legújabb hozzászólások mutatása',
        'go_to_child' => 'Megbeszélés megtekintése',
        'validation' => [
            'block_too_large' => 'a maximális karakter szám :limit',
            'external_references' => 'az áttekintés olyan kérdésekre hivatkozik, amelyek nem tartoznak ehhez a felülvizsgálathoz',
            'invalid_block_type' => 'érvénytelen blokk típus',
            'invalid_document' => 'érévnytelen értékelés',
            'invalid_discussion_type' => 'hibás megbeszélés típus',
            'minimum_issues' => 'az áttekintésnek tartalmaznia kell legalább :count problémát|Az áttekintésnek tartalmaznia kell legalább :count problémákat',
            'missing_text' => 'hiányzó szöveg',
            'too_many_blocks' => 'a beszámolók csak :count bekezdés/problémát tartalmazhatnak|a beszámolók legfeljebb :count bekezdést/problémát tartalmazhatnak',
        ],
    ],

    'system' => [
        'resolved' => [
            'true' => 'Megoldottnak jelölve :user által',
            'false' => 'Újranyitva :user által',
        ],
    ],

    'timestamp_display' => [
        'general' => 'általános',
        'general_all' => 'általános (mind)',
    ],

    'user_filter' => [
        'everyone' => 'Mindenki',
        'label' => 'Szűrés felhasználó szerint',
        'multiple' => ':count_delimited felhasználó kiválasztva|:count_delimited felhasználók kiválasztva',
    ],
];
