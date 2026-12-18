<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'availability' => [
        'disabled' => 'Ta beatmapa trenutno ni na voljo za prenos.',
        'parts-removed' => 'Zaradi prošnje ustvarjalca beatmape ali avtorskih pravic tretje osebe so bile odstranjene porcije te beatmape.',
        'more-info' => 'Preveri tukaj za več informacij.',
        'rule_violation' => 'Nekatera sredstva v tej mapa so bila odstranjena po presoji, ker niso primerna za uporabo v osu!.',
    ],

    'cover' => [
        'deleted' => 'Odstranjena beatmapa',
    ],

    'download' => [
        'limit_exceeded' => 'Upočasni se, igraj več.',
        'no_mirrors' => 'Nobenih strežnikov za nalaganje ni na voljo.',
    ],

    'featured_artist_badge' => [
        'label' => 'Izpostavljeni izvajalci',
    ],

    'index' => [
        'title' => 'Seznam beatmap',
        'guest_title' => 'Beatmape',
    ],

    'ogp' => [
        'favourites' => ':count_delimited priljubljenost|:count_delimited prilubljenosti',
        'playcount' => ':count_delimited igranje|:count_delimited igranj',
    ],

    'panel' => [
        'empty' => 'ni beatmap',

        'download' => [
            'all' => 'prenesi',
            'video' => 'prenesi z videoposnetkom',
            'no_video' => 'prenesi brez videoposnetka',
            'direct' => 'odpri v osu!direct',
            'lazer' => 'odpri v osu!',
        ],
    ],

    'nominate' => [
        'bng_limited_too_many_rulesets' => 'Poskusni nominatorji ne morejo nominirati več pravilnikov.',
        'full_nomination_required' => 'Moraš biti polni nominator, da lahko opraviš končno nominacijo pravilnika.',
        'hybrid_requires_modes' => 'Hibridna beatmapa zahteva izbiro vsaj enega igralnega načina za nominacijo.',
        'incorrect_mode' => 'Nimaš dovoljenja za nominacijo igralnega načina: :mode',
        'invalid_limited_nomination' => 'Ta mapa ima neveljavne nominacije in ne more biti kvalificirana v tem stanju.',
        'invalid_ruleset' => 'Ta nominacija ima neveljavne pravilnike.',
        'too_many' => 'Pogoj za nominacijo je že izpolnjen.',
        'too_many_non_main_ruleset' => 'Potreba po nominaciji za ne glavne pravilnike je že izpolnjena.',

        'dialog' => [
            'confirmation' => 'Ali si prepričan za nominacijo te beatmape?',
            'different_nominator_warning' => 'Kvalificiranje te mape z drugimi nominatorji bo ponastavilo njeno kvalifikacijsko mesto v vrsti.',
            'header' => 'Nominiraj beatmapo',
            'hybrid_warning' => 'opomba: nominiraš lahko le enkrat, zato poskrbi, da nominiraš za vse nameravane igralne načine',
            'current_main_ruleset' => 'Glaven pravilnik je trenutno: :ruleset',
            'which_modes' => 'Nominacija katerih igralnih načinov?',
        ],
    ],

    'nsfw_badge' => [
        'label' => 'Eksplicitno',
    ],

    'rate' => [
        'invalid' => 'Nepravilna ocena.',
    ],

    'show' => [
        'discussion' => 'Razprava',

        'admin' => [
            'full_size_cover' => 'Poglej naslovnico v polni velikosti',
            'page' => 'Poglej skrbniško stran',
        ],

        'deleted_banner' => [
            'title' => 'Ta beatmapa je bila izbrisana.',
            'message' => '(to lahko vidijo samo moderatorji)',
        ],

        'details' => [
            'by_artist' => 'od :artist',
            'favourite' => 'Dodaj beatmapo med priljubljene',
            'favourite_login' => 'Vpiši se za dodajanje beatmape med priljubljene',
            'logged-out' => 'Preden lahko preneseš beatmapo moraš biti vpisan!',
            'mapped_by' => 'mappal :mapper',
            'mapped_by_guest' => 'težavnost od gosta: :mapper',
            'unfavourite' => 'Odstrani beatmapo iz priljubljenih',
            'updated_timeago' => 'zadnje posodobljeno :timeago',

            'download' => [
                '_' => 'Prenesi',
                'direct' => '',
                'lazer' => 'Odpri v osu!',
                'no-video' => 'brez videoposnetka',
                'video' => 'z videoposnetkom',
            ],

            'login_required' => [
                'bottom' => 'za dostop do več funkcij',
                'top' => 'Vpiši se',
            ],
        ],

        'details_date' => [
            'approved' => 'sprejeto :timeago',
            'loved' => 'ljubljena :timeago',
            'qualified' => 'kvalificirano :timeago',
            'ranked' => 'uvrščeno :timeago',
            'submitted' => 'objavljeno :timeago',
            'updated' => 'zadnje posodobljeno :timeago',
        ],

        'favourites' => [
            'limit_reached' => 'Dosegel si največje število priljubljenih beatmap! Prosimo odstrani nekaj beatmap preden poskusiš znova.',
        ],

        'hype' => [
            'action' => 'Če si užival v igranju te mape, podpri to mapo in pomagaj doseči <strong>Uvrščeno</strong> stanje.',

            'current' => [
                '_' => 'Ta beatmapa je trenutno v stanju :status.',

                'status' => [
                    'pending' => 'v teku',
                    'qualified' => 'kvalificirano',
                    'wip' => 'v poteku izdelave',
                ],
            ],

            'disqualify' => [
                '_' => 'Če najdeš katerokoli težavo s to beatmapo, te prosimo za diskvalifikacijo te beatmape :link.',
            ],

            'report' => [
                '_' => 'Če najdeš katerokoli težavo s to beatmapo, te prosimo za prijavo ekipi :link.',
                'button' => 'Prijavi težavo',
                'link' => 'tukaj',
            ],
        ],

        'info' => [
            'description' => 'Opis',
            'genre' => 'Žanr',
            'language' => 'Jezik',
            'mapper_tags' => 'Oznake mapperja',
            'no_scores' => 'Podatki v preračunavanju...',
            'nominators' => 'Nominatorji',
            'nsfw' => 'Eksplicitna vsebina',
            'offset' => 'Spletni odmik',
            'pack_tags' => 'Paketi beatmapov',
            'points-of-failure' => 'Točke neuspehov',
            'source' => 'Vir',
            'storyboard' => 'Ta mapa vsebuje storyboard',
            'success-rate' => 'Stopnja uspešnosti',
            'success_rate_plays' => ':passes od :count_delimited igranja|:passes od :count_delimited igranja',
            'user_tags' => 'Uporabniške oznake',
            'video' => 'Ta beatmapa vsebuje videoposnetek',
        ],

        'lazer_only' => [
            'title' => 'Samo v Lazer',
            'description' => 'Zaradi določenih mehanik je ta mapa na voljo samo v osu!lazer.',

            'scoreboard_switch_mode' => [
                '_' => ':enable_link za vpogled v rezultate na tej mapi.',
                'enable_link' => 'Vklopi Lazer',
            ],
        ],

        'nsfw_warning' => [
            'details' => 'Ta beatmapa vsebuje eksplicitno, žaljivo ali neželeno vsebino. Ali si vseeno želiš ogledati beatmapo?',
            'title' => 'Eksplicitna Vsebina',

            'buttons' => [
                'disable' => 'Onemogoči opozorila',
                'listing' => 'Seznam beatmap',
                'show' => 'Prikaži',
            ],
        ],

        'scoreboard' => [
            'achieved' => 'doseženo :when',
            'country' => 'Državna lestvica',
            'error' => 'Neuspešno nalaganje uvrstitev',
            'friend' => 'Lestvica prijateljev',
            'global' => 'Svetovna lestvica',
            'supporter-link' => 'Klikni <a href=":link">tukaj</a>, kakšne funkcije lahko dobiš!',
            'supporter-only' => 'Za dostop do državnih, prijateljskih in mod specifičnih lestvic potrebuješ osu!supporter značko!',
            'team' => 'Skupinski položaj',
            'title' => 'Točkovnik',

            'headers' => [
                'accuracy' => 'Natančnost',
                'combo' => 'Max Combo',
                'miss' => 'Miss',
                'mods' => 'Modifikatorji',
                'pin' => 'Pripni',
                'player' => 'Igralec',
                'pp' => '',
                'rank' => 'Položaj',
                'score' => 'Točke',
                'score_total' => 'Skupaj točk',
                'time' => 'Čas',
            ],

            'no_scores' => [
                'country' => 'Nihče iz tvoje države še ni dosegel rezultata na tej beatmapi!',
                'friend' => 'Nihče od tvojih prijateljev še ni dosegel rezultata na tej beatmapi!',
                'global' => 'Ni še rezultatov. Mogoče lahko ti poskusiš za rezultat?',
                'loading' => 'Nalaganje rezultatov...',
                'team' => 'Nihče iz tvoje ekipe še ni dosegel rezultata na tej mapi!',
                'unranked' => 'Neuvrščena mapa.',
            ],
            'score' => [
                'first' => 'V vodstvu',
                'own' => 'Tvoj najboljši',
            ],
            'supporter_link' => [
                '_' => 'Klikni :here, kakšne funkcije lahko dobiš!',
                'here' => 'tukaj',
            ],
        ],

        'stats' => [
            'cs' => 'Velikost Krogov',
            'cs-mania' => 'Število tipk',
            'drain' => 'Upadanje življenja',
            'accuracy' => 'Natančnost',
            'ar' => 'Stopnja približevanja',
            'stars' => 'Število zvezdic',
            'total_length' => 'Dolžina (Dolžina izgube :hit_length)',
            'bpm' => 'BPM',
            'count_circles' => 'Število Krogov',
            'count_sliders' => 'Število Drsnikov',
            'offset' => 'Spletni odmik: :offset',
            'user-rating' => 'Igralčeva Ocena',
            'rating-spread' => 'Razpon Ocen',
            'nominations' => 'Nominacije',
            'playcount' => 'Število igranj',
            'favourites' => 'Priljubljenost',
            'no_favourites' => 'Ni še priljubljenosti',
        ],

        'status' => [
            'ranked' => 'Uvrščeno',
            'approved' => 'Odobreno',
            'loved' => 'Ljubljeno',
            'qualified' => 'Kvalificirano',
            'wip' => 'WIP',
            'pending' => 'V čakanju',
            'graveyard' => 'Pokopališče',
        ],
    ],

    'spotlight_badge' => [
        'label' => 'Spotlight',
    ],
];
