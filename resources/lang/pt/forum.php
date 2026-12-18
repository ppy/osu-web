<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'pinned_topics' => 'Tópicos afixados',
    'slogan' => "é perigoso brincar sozinho.",
    'subforums' => 'Sub-fóruns',
    'title' => 'Fóruns do osu!',

    'covers' => [
        'edit' => 'Editar capa',

        'create' => [
            '_' => 'Definir a imagem de capa',
            'button' => 'Carregar imagem',
            'info' => 'O tamanho da capa deve ser :dimensions. Também pode largar a sua imagem aqui para a enviar.',
        ],

        'destroy' => [
            '_' => 'Remover a imagem de capa',
            'confirm' => 'Tem a certeza de que pretende remover a imagem de capa?',
        ],
    ],

    'forums' => [
        'forums' => 'Fóruns',
        'latest_post' => 'Última publicação',

        'index' => [
            'title' => 'Índice do fórum',
        ],

        'topics' => [
            'empty' => 'Sem tópicos!',
        ],
    ],

    'mark_as_read' => [
        'forum' => 'Marcar o fórum como visto',
        'forums' => 'Marcar os fóruns como vistos',
        'busy' => 'A marcar como visto...',
    ],

    'post' => [
        'confirm_destroy' => 'Quer mesmo apagar a publicação?',
        'confirm_restore' => 'Quer mesmo restaurar a publicação?',
        'edited' => 'Editado pela última vez por :user a :when, editado :count_delimited vez no total.|Editado pela última vez por :user a :when, editado :count_delimited vezes no total.',
        'posted_at' => 'publicado a :when',
        'posted_by_in' => 'publicado por :username em :forum',

        'actions' => [
            'destroy' => 'Eliminar publicação',
            'edit' => 'Editar publicação',
            'report' => 'Denunciar publicação',
            'restore' => 'Restaurar publicação',
        ],

        'create' => [
            'title' => [
                'reply' => 'Nova resposta',
            ],
        ],

        'info' => [
            'post_count' => ':count_delimited publicação|:count_delimited publicações',
            'topic_starter' => 'Criador do tópico',
        ],
    ],

    'search' => [
        'go_to_post' => 'Ir para a publicação',
        'post_number_input' => 'inserir o número da publicação',
        'total_posts' => ':posts_count publicações no total',
    ],

    'topic' => [
        'confirm_destroy' => 'Quer mesmo apagar o tópico?',
        'confirm_restore' => 'Quer mesmo restaurar o tópico?',
        'deleted' => 'tópico eliminado',
        'go_to_latest' => 'ver ultima publicação',
        'go_to_unread' => 'ver a primeira mensagem não lida',
        'has_replied' => 'Respondeu a este tópico',
        'in_forum' => 'em :forum',
        'latest_post' => 'a :when por :user',
        'latest_reply_by' => 'última resposta por :user',
        'new_topic' => 'Novo tópico',
        'new_topic_login' => 'Inicie a sessão para publicar um novo tópico',
        'post_reply' => 'Publicar',
        'reply_box_placeholder' => 'Escreva aqui para responder',
        'reply_title_prefix' => 'Re',
        'started_by' => 'por :user',
        'started_by_verbose' => 'começado por :user',

        'actions' => [
            'destroy' => 'Eliminar tópico',
            'restore' => 'Restaurar tópico',
        ],

        'create' => [
            'close' => 'Fechar',
            'preview' => 'Pré-visualizar',
            // TL note: this is used in the topic reply preview, when
            // the user goes back from previewing to editing the reply
            'preview_hide' => 'Escrever',
            'submit' => 'Publicar',

            'necropost' => [
                'default' => 'Este tópico está inativo há algum tempo. Só deve publicar aqui se tiver um motivo específico para isso.',

                'new_topic' => [
                    '_' => "Este tópico está inativo há algum tempo. Se não tiver um motivo específico para publicar aqui, por favor, faça o seguinte: :create.",
                    'create' => 'criar um novo tópico',
                ],
            ],

            'placeholder' => [
                'body' => 'Escreva o conteúdo da publicação aqui',
                'title' => 'Clique aqui para definir o título',
            ],
        ],

        'jump' => [
            'enter' => 'clique para inserir o número específico da publicação',
            'first' => 'ir para a primeira publicação',
            'last' => 'ir para a última publicação',
            'next' => 'saltar as próximas 10 publicações',
            'previous' => 'retroceder 10 publicações',
        ],

        'logs' => [
            '_' => 'Registos do tópico',
            'button' => 'Consultar os registos do tópico',

            'columns' => [
                'action' => 'Ação',
                'date' => 'Data',
                'user' => 'Utilizador',
            ],

            'data' => [
                'add_tag' => 'etiqueta ":tag" adicionada',
                'announcement' => 'tópico afixado e marcado como comunicado',
                'edit_topic' => 'para :title',
                'fork' => 'de :topic',
                'pin' => 'tópico afixado',
                'post_operation' => 'publicado por :username',
                'remove_tag' => 'etiqueta ":tag" removida',
                'source_forum_operation' => 'de :forum',
                'unpin' => 'tópico desafixado',
            ],

            'no_results' => 'nenhum registo encontrado...',

            'operations' => [
                'delete_post' => 'Publicação eliminada',
                'delete_topic' => 'Tópico eliminado',
                'edit_topic' => 'Título do tópico alterado',
                'edit_poll' => 'Sondagem do tópico editada',
                'fork' => 'Tópico copiado',
                'issue_tag' => 'Etiqueta emitida',
                'lock' => 'Tópico bloqueado',
                'merge' => 'Publicações fundidas para este tópico',
                'move' => 'Tópico movido',
                'pin' => 'Tópico afixado',
                'post_edited' => 'Publicação editada',
                'restore_post' => 'Publicação restaurada',
                'restore_topic' => 'Tópico restaurado',
                'split_destination' => 'Publicações divididas movidas',
                'split_source' => 'Publicações divididas',
                'topic_type' => 'Definir tipo de tópico',
                'topic_type_changed' => 'Tipo de tópico alterado',
                'unlock' => 'Tópico desbloqueado',
                'unpin' => 'Tópico desafixado',
                'user_lock' => 'Bloqueou o seu tópico',
                'user_unlock' => 'Desbloqueou o seu tópico',
            ],
        ],

        'post_edit' => [
            'cancel' => 'Cancelar',
            'post' => 'Guardar',
        ],
    ],

    'topic_watches' => [
        'index' => [
            'title_compact' => 'subscrições do fórum',

            'box' => [
                'total' => 'Tópicos subscritos',
                'unread' => 'Tópicos com novas respostas',
            ],

            'info' => [
                'total' => 'Subscreveste a :total tópicos.',
                'unread' => 'Tens :unread respostas não lidas a tópicos subscritos.',
            ],
        ],

        'topic_buttons' => [
            'remove' => [
                'confirmation' => 'Anular a subscrição do tópico?',
                'title' => 'Anular subscrição',
            ],
        ],
    ],

    'topics' => [
        '_' => 'Tópicos',

        'actions' => [
            'login_reply' => 'Inicia sessão para responderes',
            'reply' => 'Resposta',
            'reply_with_quote' => 'Publicação de citação para resposta',
            'search' => 'Procurar',
        ],

        'create' => [
            'create_poll' => 'Criação de sondagem',

            'preview' => 'Publicar amostra',

            'create_poll_button' => [
                'add' => 'Criar uma sondagem',
                'remove' => 'Cancelar a criação duma sondagem',
            ],

            'poll' => [
                'hide_results' => 'Ocultar os resultados da sondagem.',
                'hide_results_info' => 'Serão mostrados só quando a sondagem concluir.',
                'length' => 'Manter a sondagem por',
                'length_days_suffix' => 'dias',
                'length_info' => 'Deixa em branco para uma sondagem interminável',
                'max_options' => 'Opções por utilizador',
                'max_options_info' => 'Este é o número de opções que cada utilizador poderá selecionar ao votar.',
                'options' => 'Opções',
                'options_info' => 'Coloca cada conjunto de opções numa nova linha. Poderás inserir até 10 opções.',
                'title' => 'Pergunta',
                'vote_change' => 'Permitir re-votação.',
                'vote_change_info' => 'Se ativada, os utilizadores são capazes de alterar o seu voto.',
            ],
        ],

        'edit_title' => [
            'start' => 'Editar título',
        ],

        'index' => [
            'feature_votes' => 'prioridade estrela',
            'replies' => 'respostas',
            'views' => 'visualizações',
        ],

        'lock' => [
            'is_locked' => 'Este tópico está fechado e não pode ser respondido',
            'to_0' => 'Desbloquear tópico',
            'to_0_confirm' => 'Desbloquear tópico?',
            'to_0_done' => 'O tópico foi desbloqueado',
            'to_1' => 'Fechar tópico',
            'to_1_confirm' => 'Bloquear tópico?',
            'to_1_done' => 'O tópico foi fechado',
        ],

        'moderate_move' => [
            'title' => 'Mover para outro fórum',
        ],

        'moderate_pin' => [
            'to_0' => 'Desprender tópico',
            'to_0_confirm' => 'Desprender tópico?',
            'to_0_done' => 'O tópico foi despegado',
            'to_1' => 'Afixar tópico',
            'to_1_confirm' => 'Afixar tópico?',
            'to_1_done' => 'O tópico foi afixado',
            'to_2' => 'Afixar tópico e marcar como comunicado',
            'to_2_confirm' => 'Afixar tópico e marcar como comunicado?',
            'to_2_done' => 'O tópico foi afixado e marcado como comunicado',
        ],

        'moderate_toggle_deleted' => [
            'show' => 'Mostrar publicações eliminadas',
            'hide' => 'Ocultar publicações eliminadas',
        ],

        'show' => [
            'deleted-posts' => 'Publicações eliminadas',
            'total_posts' => 'Publicações totais',
            'total_watches' => 'Total de subscritores',

            'feature_vote' => [
                'current' => 'Prioridade atual: +:count',
                'do_generic' => '',

                'info_generic' => [
                    '_' => '',
                    'supporters' => '',
                ],

                'user' => [
                    'count' => '{0} sem votos|{1} :count_delimited voto|[2,*] :count_delimited votos',
                    'current' => 'Tem :votes votos restantes.',
                    'not_enough' => "Já não tem mais votos disponíveis",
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
                'edit' => 'Edição da sondagem',
                'edit_warning' => 'Editar uma sondagem irá remover os resultados atuais!',
                'vote' => 'Votar',

                'button' => [
                    'change_vote' => 'Alterar voto',
                    'edit' => 'Editar a sondagem',
                    'view_results' => 'Ir para os resultados',
                    'vote' => 'Votar',
                ],

                'detail' => [
                    'end_time' => 'A sondagem irá terminar em :time',
                    'ended' => 'A sondagem terminou a :time',
                    'results_hidden' => 'Os resultados serão mostrados após a sondagem terminar.',
                    'total' => 'Votos totais: :count',
                ],
            ],
        ],

        'watch' => [
            'to_not_watching' => 'Não marcado',
            'to_watching' => 'Marcador',
            'to_watching_mail' => 'Marcador com notificação',
            'tooltip_mail_disable' => 'A notificação está ativada. Clique para a desativar',
            'tooltip_mail_enable' => 'A notificação está desativada. Clique para a ativar',
        ],
    ],
];
