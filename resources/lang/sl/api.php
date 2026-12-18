<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'error' => [
        'chat' => [
            'empty' => 'Praznega sporočila ni možno poslati.',
            'limit_exceeded' => 'Sporočila pošiljate prehitro. Prosimo, malo počakajte, preden zopet poskusite.',
            'too_long' => 'Sporočilo je predolgo.',
        ],
    ],

    'scopes' => [
        'bot' => 'Delovanje kot klepetalni robot.',
        'identify' => 'Identifikacija in branje tvojega javnega profila.',

        'chat' => [
            'read' => 'Bere sporočila v vašem imenu.',
            'write' => 'Pošlji sporočila v tvojem imenu.',
            'write_manage' => 'Se pridruži in odide iz kanalov v vašem imenu.',
        ],

        'forum' => [
            'write' => 'Ustvari in uredi teme in objave na forumu v tvojem imenu.',
            'write_manage' => 'Upravlja teme na forumu in objave v vašem imenu.',
        ],

        'friends' => [
            'read' => 'Prikaži komu slediš.',
        ],

        'multiplayer' => [
            'write_manage' => 'Ustvari in upravljaj z večigralskimi sobami v vašem imenu.',
        ],

        'public' => 'Branje javnih podatkov v tvojem imenu.',
    ],
];
