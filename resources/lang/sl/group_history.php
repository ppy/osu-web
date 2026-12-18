<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'none' => 'Ni bila najdena nobena zgodovina skupine!',
    'view' => 'Poglej zgodovino ekipe',

    'event' => [
        'actor' => 'od :user',

        'message' => [
            'group_add' => ':group ustvarjeno',
            'group_remove' => ':group izbrisano',
            'group_rename' => ':previous_group se sedaj imenuje :group.',
            'user_add' => ':user je dodan v :group.',
            'user_add_with_playmodes' => ':user je dodan v :group za :rulesets.',
            'user_add_playmodes' => ':rulesets so dodani članstvu uporabnika :user v skupini :group.',
            'user_remove' => ':user odstranjen iz :group.',
            'user_remove_playmodes' => ':rulesets so odstranjeni iz članstva uporabnika :user v skupini :group.',
            'user_set_default' => 'Privzeta skupina uporabnika :user je nastavljena na :group.',
        ],
    ],

    'form' => [
        'group' => 'Skupina',
        'group_all' => 'Vse skupine',
        'max_date' => 'Do',
        'min_date' => 'Od',
        'user' => 'Uporabnik',
        'user_prompt' => 'Uporabniško ime ali ID',
    ],

    'staff_log' => [
        '_' => 'Starešo zgodovino skupine lahko najdete v :wiki_articles.',
        'wiki_articles' => 'wiki članki o dnevniku osebja',
    ],
];
