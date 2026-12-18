<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'pinned_topics' => 'Tópicos fixados',
    'slogan' => "é perigoso jogar sozinho.",
    'subforums' => 'Subfóruns',
    'title' => 'Foruns',

    'covers' => [
        'edit' => 'Editar capa',

        'create' => [
            '_' => 'Definir imagem de capa',
            'button' => 'Enviar imagem',
            'info' => 'O tamanho da capa deve ser :dimensions. Você também pode arrastar sua imagem aqui para enviar.',
        ],

        'destroy' => [
            '_' => 'Remover imagem de capa',
            'confirm' => 'Tem certeza de que deseja remover a imagem de capa?',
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
        'forum' => 'Marcar fórum como lido',
        'forums' => 'Marcar fóruns como lidos',
        'busy' => 'Marcando como lido...',
    ],

    'post' => [
        'confirm_destroy' => 'Tem certeza que deseja excluir essa publicação?',
        'confirm_restore' => 'Tem certeza que deseja restaurar essa publicação?',
        'edited' => 'Última edição por :user :when, editado :count vezes no total.',
        'posted_at' => 'publicado a :when',
        'posted_by_in' => 'publicado por :username em :forum',

        'actions' => [
            'destroy' => 'Excluir publicação',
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
            'topic_starter' => 'Autor do tópico',
        ],
    ],

    'search' => [
        'go_to_post' => 'Ir para a publicação',
        'post_number_input' => 'insira o número da publicação',
        'total_posts' => ':posts_count publicações no total',
    ],

    'topic' => [
        'confirm_destroy' => 'Tem certeza que deseja excluir esse tópico?',
        'confirm_restore' => 'Tem certeza que deseja restaurar esse tópico?',
        'deleted' => 'tópico excluído',
        'go_to_latest' => 'ver a ultima publicação',
        'go_to_unread' => 'ver primeira publicação não lida',
        'has_replied' => 'Você respondeu a este tópico',
        'in_forum' => 'em :forum',
        'latest_post' => ':when por :user',
        'latest_reply_by' => 'última resposta por :user',
        'new_topic' => 'Criar novo tópico',
        'new_topic_login' => 'Entre para publicar um novo tópico',
        'post_reply' => 'Publicar',
        'reply_box_placeholder' => 'Escreva aqui para responder',
        'reply_title_prefix' => 'Re',
        'started_by' => 'por :user',
        'started_by_verbose' => 'publicado por :user',

        'actions' => [
            'destroy' => 'Excluir tópico',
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
                'default' => 'Este tópico está inativo por um tempo. Apenas publique aqui se você tiver um motivo específico para isso.',

                'new_topic' => [
                    '_' => "Este tópico está inativo por um tempo. Se não tiver uma razão especifica para publicar aqui, por favor :create como alternativa.",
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
            'next' => 'pular as próximas 10 publicações',
            'previous' => 'voltar 10 publicações',
        ],

        'logs' => [
            '_' => 'Logs do tópico',
            'button' => 'Procurar por logs do tópico',

            'columns' => [
                'action' => 'Acão',
                'date' => 'Data',
                'user' => 'Usuário',
            ],

            'data' => [
                'add_tag' => 'adicionou a etiqueta ":tag"',
                'announcement' => 'tópico fixado e marcado como anúncio',
                'edit_topic' => 'para :title',
                'fork' => 'de :topic',
                'pin' => 'tópico fixado',
                'post_operation' => 'postado por :username',
                'remove_tag' => 'removeu a etiqueta ":tag"',
                'source_forum_operation' => 'de :forum',
                'unpin' => 'tópico desafixado',
            ],

            'no_results' => 'nenhum log encontrado...',

            'operations' => [
                'delete_post' => 'Postagem excluída',
                'delete_topic' => 'Tópico apagado',
                'edit_topic' => 'Título do tópico alterado',
                'edit_poll' => 'Enquete do tópico editada',
                'fork' => 'Tópico copiado',
                'issue_tag' => 'Etiqueta emitida',
                'lock' => 'Tópico trancado',
                'merge' => 'Mensagens mescladas neste tópico',
                'move' => 'Tópico movido',
                'pin' => 'Tópico fixado',
                'post_edited' => 'Postagem editada',
                'restore_post' => 'Postagem restaurada',
                'restore_topic' => 'Tópico restaurado',
                'split_destination' => 'Publicações divididas movidas',
                'split_source' => 'Dividir publicações',
                'topic_type' => 'Definir tipo de tópico',
                'topic_type_changed' => 'Tipo de tópico alterado',
                'unlock' => 'Tópico destrancado',
                'unpin' => 'Tópico desafixado',
                'user_lock' => 'Trancar o próprio tópico',
                'user_unlock' => 'Destrancar o próprio tópico',
            ],
        ],

        'post_edit' => [
            'cancel' => 'Cancelar',
            'post' => 'Salvar',
        ],
    ],

    'topic_watches' => [
        'index' => [
            'title_compact' => 'inscrições de fórum',

            'box' => [
                'total' => 'Tópicos inscritos',
                'unread' => 'Tópicos com novas respostas',
            ],

            'info' => [
                'total' => 'Você se inscreveu em :total tópicos.',
                'unread' => 'Você tem :unread respostas não lidas de tópicos inscritos.',
            ],
        ],

        'topic_buttons' => [
            'remove' => [
                'confirmation' => 'Cancelar inscrição no tópico?',
                'title' => 'Cancelar inscrição',
            ],
        ],
    ],

    'topics' => [
        '_' => 'Tópicos',

        'actions' => [
            'login_reply' => 'Entre para responder',
            'reply' => 'Responder',
            'reply_with_quote' => 'Citar publicação na resposta',
            'search' => 'Pesquisar',
        ],

        'create' => [
            'create_poll' => 'Criação de Enquete',

            'preview' => 'Pré-visualizar a publicação',

            'create_poll_button' => [
                'add' => 'Criar enquete',
                'remove' => 'Cancelar criação de enquete',
            ],

            'poll' => [
                'hide_results' => 'Esconder os resultados da enquete.',
                'hide_results_info' => 'Eles apenas serão exibidos após a conclusão da enquete.',
                'length' => 'Manter enquete aberta por',
                'length_days_suffix' => 'dias',
                'length_info' => 'Deixe em branco para uma votação sem fim',
                'max_options' => 'Opções por usuário',
                'max_options_info' => 'Este é o número de opções que cada usuário pode selecionar ao votar.',
                'options' => 'Opções',
                'options_info' => 'Coloque cada uma das opções em uma nova linha. Você pode inserir até 10 opções.',
                'title' => 'Pergunta',
                'vote_change' => 'Permitir alteração de voto.',
                'vote_change_info' => 'Caso ativado, usuários poderão alterar o voto.',
            ],
        ],

        'edit_title' => [
            'start' => 'Editar título',
        ],

        'index' => [
            'feature_votes' => 'prioridade de estrela',
            'replies' => 'respostas',
            'views' => 'visualizações',
        ],

        'lock' => [
            'is_locked' => 'Este tópico está trancado e não pode mais ser respondido',
            'to_0' => 'Destrancar tópico',
            'to_0_confirm' => 'Destrancar tópico?',
            'to_0_done' => 'Tópico destrancado',
            'to_1' => 'Trancar tópico',
            'to_1_confirm' => 'Trancar tópico?',
            'to_1_done' => 'Tópico trancado',
        ],

        'moderate_move' => [
            'title' => 'Mover para outro fórum',
        ],

        'moderate_pin' => [
            'to_0' => 'Desafixar tópico',
            'to_0_confirm' => 'Desafixar tópico?',
            'to_0_done' => 'Tópico desafixado',
            'to_1' => 'Fixar tópico',
            'to_1_confirm' => 'Fixar tópico?',
            'to_1_done' => 'Tópico fixado',
            'to_2' => 'Fixar tópico e marcar como anúncio',
            'to_2_confirm' => 'Fixar tópico e marcar como anúncio?',
            'to_2_done' => 'Tópico fixado e marcado como anúncio',
        ],

        'moderate_toggle_deleted' => [
            'show' => 'Exibir publicações excluídas',
            'hide' => 'Ocultar publicações excluídas',
        ],

        'show' => [
            'deleted-posts' => 'Publicações Excluídas',
            'total_posts' => 'Total de publicações',
            'total_watches' => 'Inscritos totais',

            'feature_vote' => [
                'current' => 'Prioridade Atual: +:count',
                'do_generic' => '',

                'info_generic' => [
                    '_' => '',
                    'supporters' => '',
                ],

                'user' => [
                    'count' => '{0} sem votos|{1} :count voto|[2,*] :count votos',
                    'current' => 'Você tem :votes restantes.',
                    'not_enough' => "Você não tem mais votos restantes",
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
                'edit' => 'Edição de enquete',
                'edit_warning' => 'Editar uma enquete irá remover os resultados atuais!',
                'vote' => 'Votar',

                'button' => [
                    'change_vote' => 'Alterar voto',
                    'edit' => 'Editar enquete',
                    'view_results' => 'Ir para resultados',
                    'vote' => 'Votar',
                ],

                'detail' => [
                    'end_time' => 'A votação encerrará às :time',
                    'ended' => 'Votação encerrada :time',
                    'results_hidden' => 'Os resultados serão exibidos após a conclusão da enquete.',
                    'total' => 'Total de votos: :count',
                ],
            ],
        ],

        'watch' => [
            'to_not_watching' => 'Não marcada',
            'to_watching' => 'Marcar',
            'to_watching_mail' => 'Marcar com notificação',
            'tooltip_mail_disable' => 'Notificação está habilitada. Clique para desativar',
            'tooltip_mail_enable' => 'Notificação está desativada. Clique para habilitar',
        ],
    ],
];
