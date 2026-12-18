<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'pinned_topics' => 'Замацаваныя тэмы',
    'slogan' => "небяспечна гуляць аднаму.",
    'subforums' => 'Падфорум',
    'title' => 'osu! Форум',

    'covers' => [
        'edit' => 'Змяніць вокладку',

        'create' => [
            '_' => 'Усталяваць фонавы відарыс',
            'button' => 'Запампаваць выяву',
            'info' => 'Памер фону павінен быць :dimensions. Вы таксама можаце перацягнуць вашу выяву сюды для запампоўкі.',
        ],

        'destroy' => [
            '_' => 'Выдаліць фонавую выяву',
            'confirm' => 'Вы ўпэўнены, што хочаце выдаліць гэту фонавую выяву?',
        ],
    ],

    'forums' => [
        'forums' => 'Форумы',
        'latest_post' => 'Апошні допіс',

        'index' => [
            'title' => 'Індэкс форума',
        ],

        'topics' => [
            'empty' => 'Няма тэм!',
        ],
    ],

    'mark_as_read' => [
        'forum' => 'Пазначыць форум як прачытаны',
        'forums' => 'Пазначыць форумы як прачытаныя',
        'busy' => 'Пазначыць як прачытанае...',
    ],

    'post' => [
        'confirm_destroy' => 'Выдаліць допіс?',
        'confirm_restore' => 'Аднавіць допіс?',
        'edited' => 'Апошняе рэдагаванне :user а :when, адрэдагавана :count раз.',
        'posted_at' => 'апублікаваны :when',
        'posted_by_in' => 'апублікавана :username у :forum',

        'actions' => [
            'destroy' => 'Выдаліць допіс',
            'edit' => 'Рэдагаваць допіс',
            'report' => 'Паскардзіцца на пост',
            'restore' => 'Аднавіць допіс',
        ],

        'create' => [
            'title' => [
                'reply' => 'Новы адказ',
            ],
        ],

        'info' => [
            'post_count' => ':count_delimited допіс|:count_delimited допісы|:count_delimited допісаў',
            'topic_starter' => 'Аўтар',
        ],
    ],

    'search' => [
        'go_to_post' => 'Перайсці да допісу',
        'post_number_input' => 'увядзіце нумар допісу',
        'total_posts' => 'усяго :posts_count допісаў',
    ],

    'topic' => [
        'confirm_destroy' => 'Сапраўды выдаліць тэму?',
        'confirm_restore' => 'Сапраўды аднавіць тэму?',
        'deleted' => 'выдаленая тэма',
        'go_to_latest' => 'праглядзець апошні допіс',
        'go_to_unread' => 'перайсці да першага непрачытанага адказу',
        'has_replied' => 'Вы адказалі на гэтую тэму',
        'in_forum' => 'у :forum',
        'latest_post' => ':when ад :user',
        'latest_reply_by' => 'апошні адказ ад :user',
        'new_topic' => 'Новая тэма',
        'new_topic_login' => 'Увайдзіце, каб апублікаваць новую тэму',
        'post_reply' => 'Размясціць',
        'reply_box_placeholder' => 'Пішыце тут',
        'reply_title_prefix' => 'Адказ',
        'started_by' => 'ад :user',
        'started_by_verbose' => 'пачата :user',

        'actions' => [
            'destroy' => 'Выдаліць тэму',
            'restore' => 'Аднавіць тэму',
        ],

        'create' => [
            'close' => 'Закрыць',
            'preview' => 'Перадпрагляд',
            // TL note: this is used in the topic reply preview, when
            // the user goes back from previewing to editing the reply
            'preview_hide' => 'Запісаць',
            'submit' => 'Размясціць',

            'necropost' => [
                'default' => 'Гэтая тэма была неактыўна нейкі час. Размяшчайце ў ёй допісы, толькі пры неабходнасці.',

                'new_topic' => [
                    '_' => "Гэтая тэма была неактыўна нейкі час. Калі вы не маеце прычын для размяшчэння ў ёй допісаў, калі ласка :create.",
                    'create' => 'стварыць новую тэму',
                ],
            ],

            'placeholder' => [
                'body' => 'Пішыце змесціва допісу тут',
                'title' => 'Загаловак тэмы',
            ],
        ],

        'jump' => [
            'enter' => 'націсніце тут, каб перайсці да асаблівага допісу',
            'first' => 'перайсці да першага допісу',
            'last' => 'перайсці да апошняга допісу',
            'next' => 'прапусціць наступныя 10 допісаў',
            'previous' => 'вярнуцца на папярэднія 10 допісаў',
        ],

        'logs' => [
            '_' => 'Статыстыка тэмы',
            'button' => 'Пошук па тэмам',

            'columns' => [
                'action' => 'Дзеянне',
                'date' => 'Дата',
                'user' => 'Карыстальнiк',
            ],

            'data' => [
                'add_tag' => 'дададзен ":tag" тэг',
                'announcement' => 'замацаваць тэму і пазначыць як анонс',
                'edit_topic' => 'у :title',
                'fork' => 'з :topic',
                'pin' => 'замацаваная тэма',
                'post_operation' => 'апублікаванна :username',
                'remove_tag' => 'выдалены ":tag" тэг',
                'source_forum_operation' => 'з :forum',
                'unpin' => 'адмацаваная тэма',
            ],

            'no_results' => 'няма запiсаў...',

            'operations' => [
                'delete_post' => 'Выдалены допіс',
                'delete_topic' => 'Выдаленая тэма',
                'edit_topic' => 'Змененая назва тэмы',
                'edit_poll' => 'Адрэдагаванае апытанне тэмы',
                'fork' => 'Скапіяваная тэма',
                'issue_tag' => 'Выдадзены тэг',
                'lock' => 'Закрытая тэма',
                'merge' => 'Аб\'яднаныя паведамленні ў гэтую тэму',
                'move' => 'Ссунутая тэма',
                'pin' => 'Замацаваная тэма',
                'post_edited' => 'Адрэдагаваны допіс',
                'restore_post' => 'Адноўлены допіс',
                'restore_topic' => 'Адноўлена тэма',
                'split_destination' => 'Перамешчаныя падзеленыя паведамленні',
                'split_source' => 'Падзяліць запісы',
                'topic_type' => 'Усталяваць тып тэмы',
                'topic_type_changed' => 'Зменены тып тэмы',
                'unlock' => 'Адкрытая тэма',
                'unpin' => 'Адманцаваная тэма',
                'user_lock' => 'Закрыць сваю тэму',
                'user_unlock' => 'Адкрыць сваю тэму',
            ],
        ],

        'post_edit' => [
            'cancel' => 'Скасаваць',
            'post' => 'Захаваць',
        ],
    ],

    'topic_watches' => [
        'index' => [
            'title_compact' => 'форум падпіскі',

            'box' => [
                'total' => 'Падпіскі на тэмы',
                'unread' => 'Новы адказы ў тэмах',
            ],

            'info' => [
                'total' => 'Вы падпісаны на :total тэм.',
                'unread' => 'У вас :unread непрачытаных адказаў у тэмах, на якіх вы падпісаны.',
            ],
        ],

        'topic_buttons' => [
            'remove' => [
                'confirmation' => 'Адпісацца ад тэмы?',
                'title' => 'Адпісацца',
            ],
        ],
    ],

    'topics' => [
        '_' => 'Тэмы',

        'actions' => [
            'login_reply' => 'Увайсці, каб адказаць',
            'reply' => 'Адказаць',
            'reply_with_quote' => 'Адказ з цытаваным допісам',
            'search' => 'Пошук',
        ],

        'create' => [
            'create_poll' => 'Стварэння апытання',

            'preview' => 'Перадпрагляд допіса',

            'create_poll_button' => [
                'add' => 'Стварыць апытанне',
                'remove' => 'Скасаваць стварэнне апытання',
            ],

            'poll' => [
                'hide_results' => 'Схаваць вынікі апытання.',
                'hide_results_info' => 'Яны будуць паказаныя толькі пасля сканчэння запыта.',
                'length' => 'Абмежаваць апытанне па часу на',
                'length_days_suffix' => 'дзён',
                'length_info' => 'Пакінуць пустым, каб не абмяжоўваць апытанне часам',
                'max_options' => 'Параметры на карыстальніка',
                'max_options_info' => 'Гэта колькасць параметраў, якія карыстальнік можа выбраць падчас галасавання.',
                'options' => 'Параметры',
                'options_info' => 'Кожны параметр на новай лініі. Вы можаце ўвесці да 10 параметраў.',
                'title' => 'Пытанне',
                'vote_change' => 'Дазволіць паўторнае галасаванне.',
                'vote_change_info' => 'Калі ўключана, карыстальнікі могуць змяніць свае галасы.',
            ],
        ],

        'edit_title' => [
            'start' => 'Рэдагаваць назву',
        ],

        'index' => [
            'feature_votes' => 'зорны прыярытэт',
            'replies' => 'адказаў',
            'views' => 'праглядаў',
        ],

        'lock' => [
            'is_locked' => 'Гэтая тэма заблакаваная і адказваць у ёй немагчыма',
            'to_0' => 'Адкрыць тэму',
            'to_0_confirm' => 'Разблакаваць тэму?',
            'to_0_done' => 'Тэма была адкрыта',
            'to_1' => 'Закрыць тэму',
            'to_1_confirm' => 'Закрыць тэму?',
            'to_1_done' => 'Тэма была закрыта',
        ],

        'moderate_move' => [
            'title' => 'Перамясціць у іншы форум',
        ],

        'moderate_pin' => [
            'to_0' => 'Адмацаваць тэму',
            'to_0_confirm' => 'Адмацаваць тэму?',
            'to_0_done' => 'Тэма была адмацавана',
            'to_1' => 'Замацаваць тэму',
            'to_1_confirm' => 'Замацаваць тэму?',
            'to_1_done' => 'Тэма была замацавана',
            'to_2' => 'Замацаваць тэму і пазначыць як апавяшчэнне',
            'to_2_confirm' => 'Замацаваць тэму і пазначыць як аб\'яву?',
            'to_2_done' => 'Тэма была замацавана і пазначана як абвяшчэння',
        ],

        'moderate_toggle_deleted' => [
            'show' => 'Паказаць выдаленыя пасты',
            'hide' => 'Схаваць выдаленыя пасты',
        ],

        'show' => [
            'deleted-posts' => 'Выдалена допісаў',
            'total_posts' => 'Агульна допісаў',
            'total_watches' => '',

            'feature_vote' => [
                'current' => 'Бягучы прыярытэт: +:count',
                'do_generic' => '',

                'info_generic' => [
                    '_' => '',
                    'supporters' => '',
                ],

                'user' => [
                    'count' => ':count голас|:count галасы|:count галасоў',
                    'current' => 'У вас засталося :votes галасоў.',
                    'not_enough' => "Вы не маеце больш даступных галасоў",
                ],

                'variations' => [
                    'feature_requests' => [
                        'button' => '',
                        'info_name' => '',
                        'info_type' => '',
                    ],

                    'ranking_criteria' => [
                        'button' => '',
                        'info_name' => '',
                        'info_type' => '',
                    ],
                ],
            ],

            'poll' => [
                'edit' => 'Рэдагаванне апытання',
                'edit_warning' => 'Рэдагаванне апытання прывядзе да выдалення бягучых вынікаў!',
                'vote' => 'Галасаваць',

                'button' => [
                    'change_vote' => 'Змяніць голас',
                    'edit' => 'Рэдагаванне апытання',
                    'view_results' => 'Перайсці да вынікаў',
                    'vote' => 'Галасаваць',
                ],

                'detail' => [
                    'end_time' => 'Апытанне скончыцца :time',
                    'ended' => 'Апытанне скончана :time',
                    'results_hidden' => 'Вынікі будуц ьвядомы пасля сканчэння апытання.',
                    'total' => 'Усяго галасоў: :count',
                ],
            ],
        ],

        'watch' => [
            'to_not_watching' => 'Няма ў закладках',
            'to_watching' => 'Закладка',
            'to_watching_mail' => 'Закладна ў апавяшчэннях',
            'tooltip_mail_disable' => 'Апавяшчэнні ўключаны. Націсніце, каб адключыць',
            'tooltip_mail_enable' => 'Апавяшчэнні адключаны. Націсніце, каб уключыць',
        ],
    ],
];
