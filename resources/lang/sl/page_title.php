<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'admin' => [
        '_' => 'admin',
    ],
    'error' => [
        'error' => [
            '400' => 'neveljavna zahteva',
            '404' => 'manjka',
            '403' => 'ni dovoljeno',
            '401' => 'nepooblaščeno',
            '401-verification' => 'verifikacija računa',
            '405' => 'manjka',
            '422' => 'neveljavna zahteva',
            '429' => 'preveč zahtev',
            '500' => 'nekaj se je zalomilo',
            '503' => 'vzdrževanje',
        ],
    ],
    'forum' => [
        '_' => 'forum',
        'topic_logs_controller' => [
            'index' => 'dnevniki teme',
        ],
    ],
    'main' => [
        'account_controller' => [
            'verify_link' => 'verifikacija računa',
        ],
        'artists_controller' => [
            '_' => 'izpostavljeni izvajalci',
        ],
        'beatmap_discussion_posts_controller' => [
            '_' => 'objave beatmap razprav',
        ],
        'beatmap_discussions_controller' => [
            '_' => 'beatmap razprave',
        ],
        'beatmap_packs_controller' => [
            '_' => 'paketi beatmapov',
        ],
        'beatmapset_discussion_votes_controller' => [
            '_' => 'glasovi na beatmap razpravah',
        ],
        'beatmapset_events_controller' => [
            '_' => 'zgodovina beatmap',
        ],
        'beatmapsets_controller' => [
            'discussion' => 'beatmap razprava',
            'index' => 'seznam beatmap',
            'show' => 'info beatmape',
            'versions' => 'zgodovina različic mape',
        ],
        'changelog_controller' => [
            '_' => 'dnevnik sprememb',
        ],
        'chat_controller' => [
            '_' => 'klepet',
        ],
        'comments_controller' => [
            '_' => 'komentarji',
        ],
        'contest_entries_controller' => [
            'judge_results' => 'rezultati presoje tekmovanj',
        ],
        'contests_controller' => [
            '_' => 'tekmovanja',
            'judge' => 'presoja tekmovanj',
        ],
        'group_history_controller' => [
            '_' => 'zgodovina skupine',
        ],
        'groups_controller' => [
            'show' => 'skupine',
        ],
        'home_controller' => [
            'get_download' => 'prenesi',
            'index' => 'nadzorna plošča',
            'search' => 'išči',
            'support_the_game' => 'podpri igro',
            'testflight' => 'testflight',
        ],
        'legacy_matches_controller' => [
            '_' => 'igre',
        ],
        'legal_controller' => [
            '_' => 'informacije',
        ],
        'livestreams_controller' => [
            '_' => 'oddajanja v živo',
        ],
        'news_controller' => [
            '_' => 'novice',
        ],
        'notifications_controller' => [
            '_' => 'zgodovina obvestil',
        ],
        'password_reset_controller' => [
            '_' => 'ponastavitev gesla',
        ],
        'ranking_controller' => [
            '_' => 'uvrstitve',
        ],
        'scores_controller' => [
            '_' => 'uspešnost',
        ],
        'seasons_controller' => [
            '_' => 'uvrstitve',
        ],
        'teams_controller' => [
            '_' => 'ekipe',
            'create' => 'ustvari ekipo',
            'edit' => 'nastavitve ekipe',
            'leaderboard' => 'lestvica ekipe',
            'show' => 'informacije o ekipi',
        ],
        'tournaments_controller' => [
            '_' => 'turnirji',
        ],
        'user_cover_presets_controller' => [
            '_' => 'predloge uporabniške naslovnice',
        ],
        'user_totp_controller' => [
            '_' => 'overilniška aplikacija',
        ],
        'users_controller' => [
            '_' => 'informacije o igralcu',
            'create' => 'ustvari račun',
            'disabled' => 'obvestilo',
        ],
        'wiki_controller' => [
            '_' => 'wiki',
        ],
    ],
    'multiplayer' => [
        'rooms_controller' => [
            'events' => 'zgodovina sobe',
        ],
    ],
    'passport' => [
        'authorization_controller' => [
            '_' => 'pooblasti aplikacijo',
        ],
    ],
    'store' => [
        '_' => 'trgovina',
    ],
    'teams' => [
        'members_controller' => [
            'index' => 'člani ekipe',
        ],
    ],
    'users' => [
        'modding_history_controller' => [
            '_' => 'informacije o modderju',
        ],
        'multiplayer_controller' => [
            '_' => 'zgodovina večigralskih tekem',
        ],
    ],
];
