<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'edit' => [
        'title_compact' => 'nastavitve računa',
        'username' => 'uporabniško ime',

        'avatar' => [
            'title' => 'Profilna slika',
            'reset' => 'ponastavi',
            'rules' => 'Prosimo, da naj se tvoja profilna slika drži :link.<br/>To pomeni, da mora biti <strong>primerno za vse starosti</strong>. t.j. Nič golote, kletvic ali druge neželene vsebine.',
            'rules_link' => 'pravila skupnosti',
        ],

        'email' => [
            'new' => 'nova e-pošta',
            'new_confirmation' => 'potrditev e-pošte',
            'title' => 'E-pošta',
            'locked' => [
                '_' => 'Kontaktirajte :accounts če želite posodobiti e-pošto.',
                'accounts' => 'ekipa za pomoč z profilom',
            ],
        ],

        'legacy_api' => [
            'api' => 'api',
            'irc' => 'irc',
            'title' => 'Starejši API',
        ],

        'password' => [
            'current' => 'trenutno geslo',
            'new' => 'novo geslo',
            'new_confirmation' => 'potrditev gesla',
            'title' => 'Geslo',
        ],

        'profile' => [
            'country' => 'država',
            'title' => 'Profil',

            'country_change' => [
                '_' => "Zdi se kot da se vaša država računa ne sklada z vašo državo prebivališča. :update_link.",
                'update_link' => 'Posodobite v :country',
            ],

            'user' => [
                'user_discord' => '',
                'user_from' => 'trenutna lokacija',
                'user_interests' => 'hobiji',
                'user_occ' => 'zaposlitev',
                'user_twitter' => '',
                'user_website' => 'spletna stran',
            ],
        ],

        'signature' => [
            'title' => 'Podpis',
            'update' => 'posodobi',
        ],
    ],

    'github_user' => [
        'info' => "Če prispevate v osu! repozitorije lahko povežete svoj GitHub račun in vaši prispevki bodo vidni na vašem osu! profilu. Računa brez prispevkov ne morate povezati.",
        'link' => 'Poveži GitHub račun',
        'title' => 'GitHub',
        'unlink' => 'Prekini povezavo z GitHub računom',

        'error' => [
            'already_linked' => 'Ta GitHub račun je že povezan z drugim uporabnikom.',
            'no_contribution' => 'Ni mogoče povezati GitHub računa brez prispevkov na osu! repozitorije.',
            'unverified_email' => 'Potrdi primarni e-poštni naslov na GitHubu, nato znova poskusi povezati račun.',
        ],
    ],

    'notifications' => [
        'beatmapset_discussion_reply' => 'Prejemaj obvestila o odgovorih v razpravah o beatmapih, v katerih sodeluješ.',
        'beatmapset_discussion_qualified_problem' => 'prejmi obvestila o novih težavah na kvalificiranih beatmapah pri naslednjih modifikatorjih',
        'beatmapset_disqualify' => 'prejmi obvestila ko so beatmape pri naslednjih modifikatorjih diskvalificirane',
        'comment_reply' => 'prejmi obvestila, ko nekdo odgovori na tvoj komentar',
        'news_post' => 'prejemaj obvestila o novicah',
        'title' => 'Obvestila',
        'topic_auto_subscribe' => 'avtomatsko omogoči obvestila o novih temah na forumu v tvoji lasti',

        'options' => [
            '_' => 'možnosti pošiljanja',
            'beatmap_owner_change' => 'težavnost za goste',
            'beatmapset:modding' => 'modificiranje beatmape',
            'channel_mention' => 'omemba v klepetu',
            'channel_message' => 'zasebna sporočila',
            'channel_team' => 'sporočila v ekipnem klepetu',
            'comment_new' => 'novi komentarji',
            'forum_topic_reply' => 'odgovor na temo',
            'mail' => 'e-pošta',
            'mapping' => 'ustvarjalec beatmap',
            'news_post' => 'novice',
            'push' => 'potisno',
        ],

        'tooltips' => [
            'beatmap_owner_change' => 'ko si dodan kot gost na mapi za določeno težavnost',
            'beatmapset:modding' => 'ko je problem ali novost v razprava o tvojem beatmapu, ali pa beatmapu ki ga gledaš  ',
            'channel_mention' => 'ko si omenjen v javnem kanalu',
            'channel_message' => 'ko dobiš novo zasebno sporočilo',
            'channel_team' => 'ko ima tvoj ekipni klepet novo sporočilo',
            'comment_new' => 'ko je objavljen nov komentar na predmet ki mu slediš',
            'forum_topic_reply' => 'ko teme na forumu, katerim slediš, dobijo nov odgovor',
            'mapping' => 'ko mapper, ki mu slediš, objavi novo mapo',
            'news_post' => 'ko so nove novice',
        ],
    ],

    'oauth' => [
        'authorized_clients' => 'pooblaščene stranke',
        'own_clients' => 'zasebne stranke',
        'title' => 'OAuth',
    ],

    'options' => [
        'beatmapset_show_anime_cover' => 'prikaži anime naslovnice',
        'beatmapset_show_nsfw' => 'skrij opozorila za eksplicitno vsebino v beatmapah',
        'beatmapset_title_show_original' => 'prikaži metadata beatmape v originalnem jeziku',
        'title' => 'Možnosti',

        'beatmapset_download' => [
            '_' => 'privzeti tip prenosa beatmape',
            'all' => 'z videoposnetkom',
            'direct' => 'odpri v osu!direct',
            'lazer' => 'odpri v osu!',
            'no_video' => 'brez videoposnetka',
        ],
    ],

    'playstyles' => [
        'default_ruleset' => 'privzet način igre',
        'keyboard' => 'tipkovnica',
        'mouse' => 'miška',
        'tablet' => 'tablica',
        'title' => 'Načini igranja',
        'touch' => 'dotik',
    ],

    'privacy' => [
        'friends_only' => 'blokiranje zasebnih sporočil ljudi, ki niso na vašem seznamu prijateljev',
        'friends_only_info' => 'ta blokada velja tudi za povabila v večigralski način osu!lazer in zahteve za tekmovalni dvoboj',
        'hide_online' => 'skrij svojo prisotnost',
        'hide_online_info' => 'to je enakovredno izbiri "Zakrij povezavo" v osu!lazer',
        'title' => 'Zasebnost',
    ],

    'security' => [
        'current_session' => 'trenutno',
        'end_session' => 'Končaj sejo',
        'end_session_confirmation' => 'Dejanje bo nemudoma končalo sejo na tej napravi. Si prepričan?',
        'last_active' => 'Zadnje aktiven:',
        'title' => 'Varnost',
        'web_sessions' => 'spletne seje',
    ],

    'update_email' => [
        'update' => 'posodobi',
    ],

    'update_password' => [
        'update' => 'posodobi',
    ],

    'user_totp' => [
        'title' => 'Aplikacija za overitev',
        'usage_note' => 'Uporabi aplikacijo za overtiev namesto e-pošte. E-pošta ostane na voljo.',

        'button' => [
            'remove' => 'Odstrani',
            'setup' => 'Dodaj aplikacijo za overitev',
        ],
        'status' => [
            'label' => 'stanje',
            'not_set' => 'Ni nastavljeno',
            'set' => 'Nastavljeno',
        ],
    ],

    'verification_completed' => [
        'text' => 'Zdaj lahko zapreš ta zavihek/okno',
        'title' => 'Verifikacija je bila uspešna',
    ],

    'verification_invalid' => [
        'title' => 'Napačna ali potekla verifikacijska povezava',
    ],
];
