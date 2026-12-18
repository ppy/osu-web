<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'invalid_ruleset' => 'Ongeldige spelmodus opgegeven.',

    'change_owner' => [
        'too_many' => 'Te veel gast mappers.',
    ],

    'discussion-votes' => [
        'update' => [
            'error' => 'Stem bijwerken mislukt',
        ],
    ],

    'discussions' => [
        'allow_kudosu' => 'kudosu toestaan',
        'delete' => 'verwijder',
        'deleted' => 'Verwijderd door :editor :delete_time.',
        'deny_kudosu' => 'kudosu ontzeggen',
        'edit' => 'bewerk',
        'edited' => 'Laatst bewerkt door :editor :update_time.',
        'guest' => 'Gast moeilijkheidsgraad door :user',
        'kudosu_denied' => 'Verkrijgen van kudosu ontzegd.',
        'include_replies' => 'Zet antwoorden erbij',
        'message_placeholder_deleted_beatmap' => 'Deze moeilijkheidsgraad is verwijderd en mag niet meer besproken worden.',
        'message_placeholder_locked' => 'Discussie voor deze beatmap is uitgeschakeld.',
        'message_placeholder_silenced' => "Kan discussie niet plaatsen als je account niet in goede staat is.",
        'message_type_select' => 'Selecteer Commentaartype',
        'reply_notice' => 'Druk op enter om te antwoorden.',
        'reply_resolve_notice' => 'Druk op enter om te antwoorden. Druk op ctrl+enter om te antwoorden en op te lossen.',
        'reply_placeholder' => 'Type hier je reactie',
        'require-login' => 'Log in om te posten of te antwoorden',
        'resolved' => 'Opgelost',
        'restore' => 'herstel',
        'show_deleted' => 'Toon verwijderde',
        'show_other_replies' => 'Laat andere antwoorden zien',
        'title' => 'Discussies',
        'unresolved_count' => ':count_delimited ongelezen opmerking|:count_delimited opmerkingen',

        'collapse' => [
            'all-collapse' => 'Alles invouwen',
            'all-expand' => 'Alles openvouwen',
        ],

        'empty' => [
            'empty' => 'Er bestaan nog geen discussies!',
            'hidden' => 'Geen discussies komen overeen met de geselecteerde filter.',
        ],

        'lock' => [
            'button' => [
                'lock' => 'Vergrendel discussie',
                'unlock' => 'Ontgrendel discussie',
            ],

            'prompt' => [
                'lock' => 'Reden voor vergrendeling',
                'unlock' => 'Weet je zeker dat je het wilt ontgrendelen?',
            ],
        ],

        'message_hint' => [
            'in_general' => 'Deze post gaat naar de algemene beatmap-discussie. Om deze map te modden moet je beginnen met een tijdstip (bijv. 00:12:345).',
            'in_timeline' => 'Om meerdere tijdstippen te modden moet je meerdere keren posten (een post per tijdstip).',
        ],

        'message_placeholder' => [
            'general' => 'Typ hier om in General te posten (:version)',
            'generalAll' => 'Typ hier om in General te posten (Alle moeilijkheidsgraden)',
            'review' => 'Typ hier om een recensie te plaatsen',
            'timeline' => 'Typ hier om op de tijdlijn te posten (:version)',
        ],

        'message_type' => [
            'disqualify' => 'Diskwalificeer',
            'hype' => 'Hype!',
            'mapper_note' => 'Notitie',
            'nomination_reset' => 'Reset Nominatie',
            'praise' => 'Prijs',
            'problem' => 'Probleem',
            'problem_warning' => 'Rapporteer Probleem',
            'review' => 'Recensie',
            'suggestion' => 'Suggestie',
        ],

        'message_type_title' => [
            'disqualify' => 'Post Diskwalificeren',
            'hype' => 'Post Hype!',
            'mapper_note' => 'Plaats notitie',
            'nomination_reset' => 'Verwijder alle Nominaties',
            'praise' => 'Plaats lof',
            'problem' => 'Rapporteer Probleem',
            'problem_warning' => 'Rapporteer Probleem',
            'review' => 'Beoordeling plaatsen',
            'suggestion' => 'Plaats suggestie',
        ],

        'mode' => [
            'events' => 'Geschiedenis',
            'general' => 'Algemeen :scope',
            'reviews' => 'Recensies',
            'timeline' => 'Tijdlijn',
            'scopes' => [
                'general' => 'Deze moeilijkheidsgraad',
                'generalAll' => 'Alle moeilijkheidsgraden',
            ],
        ],

        'new' => [
            'pin' => 'Vastzetten',
            'timestamp' => 'Tijdstip',
            'timestamp_missing' => 'ctrl+c in de bewerkmodus en plak in je bericht om een tijdstip toe te voegen!',
            'title' => 'Nieuwe Discussie',
            'unpin' => 'Losmaken',
        ],

        'review' => [
            'new' => 'Nieuwe Recensie',
            'embed' => [
                'delete' => 'Verwijderen',
                'missing' => '[DISCUSSIE VERWIJDERD]',
                'unlink' => 'Ontkoppelen',
                'unsaved' => 'Niet-opgeslagen',
                'timestamp' => [
                    'all-diff' => 'Posts op "All difficulties" kunnen niet worden getimestamped.',
                    'diff' => 'Als deze post begint met een tijdstempel, dan wordt deze getoond onder de tijdlijn.',
                ],
            ],
            'insert-block' => [
                'mapper_note' => 'voeg notitie toe',
                'paragraph' => 'paragraaf invoegen',
                'praise' => 'praise toevoegen',
                'problem' => 'probleem toevoegen',
                'suggestion' => 'suggestie toevoegen',
            ],
        ],

        'show' => [
            'title' => ':title gemapt door :mapper',
        ],

        'sort' => [
            'created_at' => 'Gemaakt op',
            'timeline' => 'Tijdlijn',
            'updated_at' => 'Laatst bijgewerkt',
        ],

        'stats' => [
            'deleted' => 'Verwijderd',
            'mapper_notes' => 'Opmerkingen',
            'mine' => 'Van Mij',
            'pending' => 'Afwachtend',
            'praises' => 'Aangeprezen',
            'resolved' => 'Opgelost',
            'total' => 'Alle',
        ],

        'status-messages' => [
            'approved' => 'Deze beatmap werd goedgekeurd op :date!',
            'graveyard' => "Deze beatmap is niet meer bijgewerkt sinds :date en is waarschijnlijk opgegeven door de maker...",
            'loved' => 'Deze map was bij de geliefde categorie toegevoegd op: datum!',
            'ranked' => 'Deze beatmap werd ranked op :date!',
            'wip' => 'Deze beatmap is gemarkeerd als work-in-progress door de maker.',
        ],

        'votes' => [
            'none' => [
                'down' => 'Nog geen downvotes',
                'up' => 'Nog geen upvotes',
            ],
            'latest' => [
                'down' => 'Laatste downvotes',
                'up' => 'Laatste upvotes',
            ],
        ],
    ],

    'hype' => [
        'button' => 'Hype Beatmap!',
        'button_done' => 'Al Gehyped!',
        'confirm' => "Weet je dit zeker? Dit zal een van je :n hypes gebruiken en kan niet ongedaan gemaakt worden.",
        'explanation' => 'Hype deze beatmap om ze zichtbaarder te maken voor nominatie en ranking!',
        'explanation_guest' => 'Log in en hype deze beatmap om ze zichtbaarder te maken voor nominatie en ranking!',
        'new_time' => "Je krijgt nog een hype :new_time.",
        'remaining' => 'Je hebt nog :remaining hype over.',
        'required_text' => 'Hype: :current/:required',
        'section_title' => 'Hype Train',
        'title' => 'Hype',
    ],

    'feedback' => [
        'button' => 'Geef Feedback',
    ],

    'nominations' => [
        'already_nominated' => 'Je hebt deze beatmap al genomineerd.',
        'cannot_nominate' => 'Je kunt deze beatmap spelmodus niet nomineren.',
        'delete' => 'Verwijder',
        'delete_own_confirm' => 'Weet je het zeker? De beatmap zal worden verwijderd en je zult worden terug gestuurd naar je profiel.',
        'delete_other_confirm' => 'Weet je het zeker? De beatmap zal worden verwijderd en je zult worden terug gestuurd naar het profiel van de gebruiker.',
        'disqualification_prompt' => 'Reden voor diskwalificatie?',
        'disqualified_at' => 'Gediskwalificeerd :time_ago (:reason).',
        'disqualified_no_reason' => 'geen reden opgegeven',
        'disqualify' => 'Diskwalificeer',
        'incorrect_state' => 'Fout tijdens het uitvoeren van deze bewerking, probeer de pagina te herladen.',
        'love' => 'Love',
        'love_choose' => 'Kies moeilijkheid voor loved',
        'love_confirm' => 'Love deze beatmap?',
        'nominate' => 'Nomineer',
        'nominate_confirm' => 'Nomineer deze beatmap?',
        'nominated_by' => 'genomineerd door :users',
        'not_enough_hype' => "Er is niet genoeg hype.",
        'remove_from_loved' => 'Verwijderen uit Loved',
        'remove_from_loved_prompt' => 'Reden voor het verwijderen uit Loved:',
        'required_text' => 'Nominaties: :current/:required',
        'reset_message_deleted' => 'verwijderd',
        'title' => 'Nominatiestatus',
        'unresolved_issues' => 'Er zijn nog steeds onopgeloste problemen die eerst moeten worden aangepakt.',

        'rank_estimate' => [
            '_' => 'Deze map staat gepland om ranked te worden op :date als er geen problemen worden gevonden. Het is #:position in de :queue.',
            'unresolved_problems' => 'Deze map is momenteel geblokkeerd om de Gekwalificeerde sectie te verlaten totdat :problems zijn opgelost.',
            'problems' => 'deze problemen',
            'on' => 'op :date',
            'queue' => 'ranking wachtlijst',
            'soon' => 'binnenkort',
        ],

        'reset_at' => [
            'nomination_reset' => 'Nominatieprocess :time_ago gereset door :user met nieuw probleem :discussion (:message).',
            'disqualify' => 'Gediskwalificeerd :time_ago door :user met nieuw probleem :discussion (:message).',
        ],

        'reset_confirm' => [
            'disqualify' => 'Weet je het zeker? Hierdoor zal de beatmap worden verwijderd van kwalificatie en wordt het nominatie proces gereset.',
            'nomination_reset' => 'Weet je dat zeker? Een nieuw probleem posten zal het nominatieproces resetten.',
            'problem_warning' => 'Weet je zeker dat je een probleem op deze beatmap wilt rapporteren? Dit zal de Beatmap Nominators waarschuwen.',
        ],
    ],

    'listing' => [
        'search' => [
            'prompt' => 'typ sleutelwoorden in...',
            'login_required' => 'Log in om te zoeken.',
            'options' => 'Meer Zoekopties',
            'rank_filter_note' => 'Profiel top rang nummers en resultaten die op deze pagina worden weergegeven zijn gebaseerd op je hoogste "gestandaardiseerde" (aka "lazer") scores op beatmaps.',
            'supporter_filter' => 'Filteren met :filters vereist een actieve osu!supporter tag',
            'not-found' => 'geen resultaten',
            'not-found-quote' => '... nope, niets gevonden.',
            'filters' => [
                'extra' => 'Extra',
                'general' => 'Algemeen',
                'genre' => 'Genre',
                'language' => 'Taal',
                'mode' => 'Mode',
                'nsfw' => 'Expliciete Inhoud',
                'played' => 'Gespeeld',
                'rank' => 'Behaalde Rank',
                'status' => 'Categorieën',
            ],
            'sorting' => [
                'title' => 'Titel',
                'artist' => 'Artiest',
                'difficulty' => 'Moeilijkheidsgraad',
                'favourites' => 'Favorieten',
                'updated' => 'Bijgewerkt',
                'ranked' => 'Ranked',
                'rating' => 'Beoordeling',
                'plays' => 'Keren gespeeld',
                'relevance' => 'Relevantie',
                'nominations' => 'Nominaties',
            ],
            'supporter_filter_quote' => [
                '_' => 'Filteren met :filters vereist een :link',
                'link_text' => 'osu!supporter tag',
            ],
            'tag_picker' => [
                'tooltip' => 'gebruiker labels bekijken',
                'prompt' => 'typ om te zoeken',
            ],
        ],
    ],
    'general' => [
        'converts' => 'Tel geconverteerde beatmaps mee',
        'featured_artists' => 'Uitgelichte artiesten',
        'follows' => 'Geabonneerde mappers',
        'recommended' => 'Aanbevolen moeilijkheid',
        'spotlights' => 'Uitgelichte beatmaps',
    ],
    'mode' => [
        'all' => 'Alle',
        'any' => 'Alles',
        'osu' => '',
        'taiko' => '',
        'fruits' => '',
        'mania' => '',
        'undefined' => 'niet ingesteld',
    ],
    'status' => [
        'any' => 'Alles',
        'approved' => 'Goedgekeurd',
        'favourites' => 'Favorieten',
        'graveyard' => 'Begraafplaats',
        'leaderboard' => 'Heeft Ranglijst',
        'loved' => 'Loved',
        'mine' => 'Mijn Mappen',
        'pending' => 'Pending',
        'wip' => 'WIP',
        'qualified' => 'Gekwalificeerd',
        'ranked' => 'Ranked',
    ],
    'genre' => [
        'any' => 'Alles',
        'unspecified' => 'Niet Gespecificeerd',
        'video-game' => 'Video Game',
        'anime' => 'Anime',
        'rock' => 'Rock',
        'pop' => 'Pop',
        'other' => 'Anders',
        'novelty' => 'Novelty',
        'hip-hop' => 'Hip Hop',
        'electronic' => 'Electronic',
        'metal' => 'Metal',
        'classical' => 'Klassiek',
        'folk' => 'Volksmuziek',
        'jazz' => 'Jazz',
    ],
    'language' => [
        'any' => 'Alles',
        'english' => 'Engels',
        'chinese' => 'Chinees',
        'french' => 'Frans',
        'german' => 'Duits',
        'italian' => 'Italiaans',
        'japanese' => 'Japans',
        'korean' => 'Koreaans',
        'spanish' => 'Spaans',
        'swedish' => 'Zweeds',
        'russian' => 'Russisch',
        'polish' => 'Pools',
        'instrumental' => 'Instrumentaal',
        'other' => 'Anders',
        'unspecified' => 'Niet Gespecificeerd',
    ],

    'nsfw' => [
        'exclude' => 'Verbergen',
        'include' => 'Weergeven',
    ],

    'played' => [
        'any' => 'Alles',
        'played' => 'Gespeeld',
        'unplayed' => 'Ongespeeld',
    ],
    'extra' => [
        'video' => 'Heeft Video',
        'storyboard' => 'Heeft Storyboard',
    ],
    'rank' => [
        'any' => 'Alles',
        'XH' => 'Zilveren SS',
        'X' => '',
        'SH' => 'Zilveren S',
        'S' => '',
        'A' => '',
        'B' => '',
        'C' => '',
        'D' => '',
    ],
    'panel' => [
        'playcount' => 'Speelaantal: :count',
        'favourites' => 'Favorieten: :count',
    ],
    'variant' => [
        'mania' => [
            '4k' => '4K',
            '7k' => '7K',
            'all' => 'Alles',
        ],
    ],
];
