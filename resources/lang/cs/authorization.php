<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'play_more' => 'Co si místo toho zahrát osu!?',
    'require_login' => 'Pro pokračování se prosím přihlaste.',
    'require_verification' => 'Prosím ověřte se pro pokračování.',
    'restricted' => "Toto nelze provést, když jste omezeni.",
    'silenced' => "Toto nelze provést, když jste umlčeni.",
    'unauthorized' => 'Přístup odepřen.',

    'beatmap_discussion' => [
        'destroy' => [
            'is_hype' => 'Hype nelze vrátit zpět.',
            'has_reply' => 'Nelze odstranit diskusi s odpověďmi',
            'caused_disqualify_or_nomination_reset' => 'Nelze odstranit diskusi, která způsobila diskvalifikaci nebo resetování nominace.',
        ],
        'nominate' => [
            'exhausted' => 'Dosáhl jsi dnešního limitu nominací, zkus to prosím zítra.',
            'incorrect_state' => 'Nastala chyba při provádění akce, zkuste stránku obnovit.',
            'owner' => "Nelze nominovat vlastní beatmapu.",
            'set_metadata' => 'Před nominováním musíte nastavit žánr a jazyk.',
        ],
        'resolve' => [
            'not_owner' => 'Pouze zakladatel vlákna a vlastník beatmapy může označit diskusi za vyřešenou.',
        ],

        'store' => [
            'mapper_note_wrong_user' => 'Pouze vlastník mapy nebo nominátor/člen týmu zajišťujícího kvalitu může přidat autorovy připomínky.',
        ],

        'vote' => [
            'bot' => "Nelze hlasovat pro diskuzi vytvořenou botem",
            'limit_exceeded' => 'Chvíli počkej, než budeš zasílat další hlasy',
            'owner' => "Ve vlastní diskusi nemůžeš hlasovat.",
            'wrong_beatmapset_state' => 'Hlasovat lze pouze v diskusích čekajících beatmap.',
        ],
    ],

    'beatmap_discussion_post' => [
        'destroy' => [
            'not_owner' => 'Můžeš odstranit pouze svoje příspěvky.',
            'resolved' => 'Nemůžete odstranit příspěvek v vyřešené diskusi.',
            'system_generated' => 'Automaticky generované příspěvky nelze odstranit.',
            'caused_disqualify_or_nomination_reset' => 'Nelze odstranit příspěvek, který způsobil diskvalifikaci nebo resetování nominace.',
        ],

        'edit' => [
            'not_owner' => 'Pouze autor může příspěvek upravovat.',
            'resolved' => 'Nemůžete upravit příspěvek ve vyřešené diskusi.',
            'system_generated' => 'Nelze upravovat automaticky generovaný příspěvek.',
            'caused_disqualify_or_nomination_reset' => 'Nelze upravit příspěvek, který způsobil diskvalifikaci nebo resetování nominace.',
        ],
    ],

    'beatmapset' => [
        'discussion_locked' => 'Tato beatmapa je k diskuzi uzamčena.',

        'metadata' => [
            'nominated' => 'Nemůžete změnit metadata nominované beatmapy. Pokud si myslíte, že jsou nastavena nesprávně, kontaktujte člena BN nebo NAT.',
        ],

        'rate' => [
            'owner' => 'Nemůžeš ohodnotit sadu beatmap, na jejíž tvorbě jsi se podílel.',
            'status' => 'Nemůžeš ohodnotit sadu beatmap s tímto stavem.',
        ],
    ],

    'beatmap_tag' => [
        'store' => [
            'no_score' => 'Pro přidání tagu musíš na beatmapě zahrát skóre.',
        ],
    ],

    'chat' => [
        'blocked' => 'Nemůžete napsat uživateli, kterého máte buď zablokovaného nebo vás má v zablokovaných.',
        'friends_only' => 'Uživatel blokuje zprávy od lidí, kteří nejsou v jeho listu přátel.',
        'moderated' => 'Tento kanál je právě moderován.',
        'no_access' => 'Nemáte přístup k tomu kanálu.',
        'no_announce' => 'Nemáte oprávnění postnout oznámení.',
        'receive_friends_only' => 'Tento uživatel nemusí být schopen odpovědět, protože přijímáte zprávy pouze od lidí ve vašem seznamu přátel.',
        'restricted' => 'Nemůžete posílat zprávy, když jste umlčen, omezen nebo zabanován.',
        'silenced' => 'Nemůžete posílat zprávy, když jste umlčen, omezen nebo zabanován.',
    ],

    'comment' => [
        'store' => [
            'disabled' => 'Komentáře jsou vypnuty',
        ],
        'update' => [
            'deleted' => "Nemůžete editovat již odstraněný příspěvek.",
        ],
    ],

    'contest' => [
        'judging_not_active' => 'Posuzování pro tuto soutěž není aktivní.',
        'voting_over' => 'Po skončení hlasovací doby pro tuto soutěž již nemůžeš změnit svůj hlas.',

        'entry' => [
            'limit_reached' => 'Dosáhl jsi limitu vstupů pro tuto soutěž',
            'over' => 'Díky za vaše vstupy! Podání byla uzavřena a hlasování se brzy otevře.',
        ],
    ],

    'forum' => [
        'moderate' => [
            'no_permission' => 'Nemáte povolení k moderování tohoto fóra.',
        ],

        'post' => [
            'delete' => [
                'only_last_post' => 'Lze odstranit pouze poslední příspěvek.',
                'locked' => 'Nelze odstranit příspěvek uzamčeného tématu.',
                'no_forum_access' => 'K vybranému fóru je vyžadován přístup.',
                'not_owner' => 'Pouze autor může odstranit příspěvek.',
            ],

            'edit' => [
                'deleted' => 'Nelze upravovat odstraněný příspěvek.',
                'locked' => 'Příspěvek je uzamčen od upravování.',
                'no_forum_access' => 'K vybranému fóru je vyžadován přístup.',
                'no_permission' => 'Nemáte oprávnění upravovat.',
                'not_owner' => 'Pouze autor může příspěvek upravit.',
                'topic_locked' => 'Nelze upravit příspěvek uzamčeného tématu.',
            ],

            'store' => [
                'play_more' => 'Předtím, než přidáte příspěvek na fórech zkuste si hru zahrát prosím! Pokud máte problém s hraním, prosím zeptejte se na fóru Pomoc a Podpora.',
                'too_many_help_posts' => "Musíš víc hrát hru, aby jsi mohl psát další příspěvky. Jestli stále máš potíže při hraní, napiš na email support@ppy.sh", // FIXME: unhardcode email address.
            ],
        ],

        'topic' => [
            'reply' => [
                'double_post' => 'Prosím upravte váš poslední příspěvek namísto psaní nového.',
                'locked' => 'Na uzamčené vlákno nelze odpovědět.',
                'no_forum_access' => 'K vybranému fóru je vyžadován přístup.',
                'no_permission' => 'Nemáte oprávnění odpovědět.',

                'user' => [
                    'require_login' => 'Pro zaslání odpovědi se prosím přihlaste.',
                    'restricted' => "Nelze odpovědět, když jste omezeni.",
                    'silenced' => "Nelze odpovědět, když jste umlčeni.",
                ],
            ],

            'store' => [
                'no_forum_access' => 'K vybranému fóru je vyžadován přístup.',
                'no_permission' => 'Nemáte oprávnění na vytvoření nového tématu.',
                'forum_closed' => 'Fórum je uzavřeno a další příspěvky se už nesmí přidávat.',
            ],

            'vote' => [
                'no_forum_access' => 'K vybranému fóru je vyžadován přístup.',
                'over' => 'Hlasování je ukončeno a už nelze hlasovat.',
                'play_more' => 'Potřebuješ hrát více před hlasováním na fóru.',
                'voted' => 'Změna hlasu není povolena.',

                'user' => [
                    'require_login' => 'Pro hlasování se prosím přihlaste.',
                    'restricted' => "Nelze hlasovat, když jste omezeni.",
                    'silenced' => "Nelze hlasovat, když jste umlčeni.",
                ],
            ],

            'watch' => [
                'no_forum_access' => 'K vybranému fóru je vyžadován přístup.',
            ],
        ],

        'topic_cover' => [
            'edit' => [
                'uneditable' => 'Neplatné záhlaví.',
                'not_owner' => 'Pouze vlastník může upravit záhlaví.',
            ],
            'store' => [
                'forum_not_allowed' => 'Toto fórum nepřijímá náhledy témat.',
            ],
        ],

        'view' => [
            'admin_only' => 'Pouze admin může zobrazit toto fórum.',
        ],
    ],

    'room' => [
        'destroy' => [
            'not_owner' => 'Pouze vlastník místnosti ji může zavřít.',
        ],
    ],

    'score' => [
        'pin' => [
            'disabled_type' => "Nelze připnout tento typ skóre",
            'failed' => "Nelze připnout neprocházející skóre.",
            'not_owner' => 'Pouze vlastník skóre může připnout skóre.',
            'too_many' => 'Připnuto příliš mnoho skóre.',
        ],
    ],

    'team' => [
        'application' => [
            'store' => [
                'already_member' => "Jsi již součástí tohoto týmu.",
                'already_other_member' => "Jsi již součástí jiného týmu.",
                'currently_applying' => 'Máte čekající žádosti o připojení.',
                'team_closed' => 'Tým v současné době nepřijímá žádné žádosti o připojení.',
                'team_full' => "Tým je plný a nemůže přijmout žádné další členy.",
            ],
        ],
        'part' => [
            'is_leader' => "Vedoucí týmu nemůže opustit tým.",
            'not_member' => 'Není členem tohoto týmu.',
        ],
        'store' => [
            'require_supporter_tag' => 'osu!supporter tag je vyžadován pro vytvoření týmu.',
        ],
    ],

    'user' => [
        'page' => [
            'edit' => [
                'locked' => 'Uživatelská stránka je uzamčená.',
                'not_owner' => 'Lze upravit pouze svou vlastní uživatelskou stránku.',
                'require_supporter_tag' => 'supporter tag je vyžadován.',
            ],
        ],
        'update_email' => [
            'locked' => 'emailová adresa je uzamčená',
        ],
    ],
];
