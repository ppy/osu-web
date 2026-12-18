<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'invalid_scope' => [
        'all_scope_no_client_credentials' => '* ni dovoljeno s poverilnicami odjemalca',
        'all_scope_no_mix' => '* ni veljavno z ostalimi obsegi',
        'client_missing_owner' => 'Odjemalcu manjka lastnik.',
        'client_unauthorized' => 'Odjemalec ni avtoriziran.',
        'delegate_bot_only' => 'Pooblastilo s poverilnicami odjemalca je na voljo samo robotom.',
        'client_credentials_only' => 'Ta obseg je veljaven samo za žetone client_credentials.',
        'delegate_invalid_combination' => 'Pooblastilo ni podprto za to kombinacijo obsegov.',
        'delegate_required' => 'Potreben je obseg pooblastila.',
        'empty' => 'Žetoni brez obsega niso veljavni.',
        'bot_only' => 'Ta obseg je na voljo samo robotom in vašim odjemalcem.',
    ],
];
