<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'page_description' => 'Izpostavljeni izvajalci na osu!',
    'title' => 'Izpostavljeni izvajalci',

    'admin' => [
        'hidden' => 'GLASBENIK JE TRENUTNO SKRIT',
    ],

    'beatmaps' => [
        '_' => 'Beatmapi',
        'download' => 'Prenesite predlogo Beatmapa',
        'download-na' => 'Predloga Beatmapa še ni na voljo',
    ],

    'index' => [
        'description' => 'Izpostavljeni izvajalci so izvajalci, s katerimi se trudimo v osu! dodati novo in originalno glasbo. Te glasbenike in izbor njihovih pesmi je ročno izbrala ekipa osu!, ker so dobre za znoret in primerne za mappanje. Nekateri izmed teh glasbenikov so izdelali tudi nove pesmi samo za osu!.<br><br>Vse pesmi v tem izboru so .osz datoteke z uradno licenco za uporabo v osu! in vsebinah, povezanih z osu!.',
    ],

    'links' => [
        'beatmaps' => 'osu! Beatmape',
        'osu' => 'osu! profil',
        'site' => 'Uradna spletna stran',
    ],

    'songs' => [
        '_' => 'Pesmi',
        'count' => ':count pesem|:count pesmi',
        'original' => 'osu! original',
        'original_badge' => 'ORIGINAL',
    ],

    'tracklist' => [
        'title' => 'naslov',
        'length' => 'trajanje',
        'bpm' => 'bpm',
        'genre' => 'žanr',
    ],

    'tracks' => [
        'index' => [
            '_' => 'iskanje pesmi',

            'exclusive_only' => [
                'all' => 'Vse',
                'exclusive_only' => 'osu! original',
            ],

            'form' => [
                'advanced' => 'Napredno iskanje',
                'album' => 'Album',
                'artist' => 'Ustvarjalec',
                'bpm_gte' => 'Minimalni BPM',
                'bpm_lte' => 'Maksimalni BPM',
                'empty' => 'Najdena ni bila nobena pesem, ki bi ustrezala iskalnim kriterijem.',
                'exclusive_only' => 'Tip',
                'genre' => 'Žanr',
                'genre_all' => 'Vse',
                'length_gte' => 'Minimalno trajanje',
                'length_lte' => 'Maksimalno trajanje',
            ],
        ],
    ],
];
