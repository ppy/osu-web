<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'edit' => [
        'title_compact' => 'configurações da conta',
        'username' => 'nome de usuário',

        'avatar' => [
            'title' => 'Avatar',
            'reset' => 'redefinir',
            'rules' => 'Certifique-se de que seu avatar respeite :link.<br/>Isso significa que deve ser <strong>adequado para todas as idades</strong>, ou seja, sem nudez, conteúdo ofensivo ou sugestivo.',
            'rules_link' => 'as Considerações de conteúdo visual',
        ],

        'email' => [
            'new' => 'novo email',
            'new_confirmation' => 'confirmar email',
            'title' => 'Email',
            'locked' => [
                '_' => 'Entre em contato com a :accounts caso precise atualizar o seu email.',
                'accounts' => 'equipe de suporte de contas',
            ],
        ],

        'legacy_api' => [
            'api' => 'api',
            'irc' => 'irc',
            'title' => 'API legada',
        ],

        'password' => [
            'current' => 'senha atual',
            'new' => 'nova senha',
            'new_confirmation' => 'confirmar senha',
            'title' => 'Senha',
        ],

        'profile' => [
            'country' => 'país',
            'title' => 'Perfil',

            'country_change' => [
                '_' => "Parece que o país da sua conta não corresponde ao seu país de residência. :update_link.",
                'update_link' => 'Atualizar para :country',
            ],

            'user' => [
                'user_discord' => '',
                'user_from' => 'localização atual',
                'user_interests' => 'interesses',
                'user_occ' => 'ocupação',
                'user_twitter' => '',
                'user_website' => 'website',
            ],
        ],

        'signature' => [
            'title' => 'Assinatura',
            'update' => 'atualizar',
        ],
    ],

    'github_user' => [
        'info' => "Se você é um contribuidor dos repositórios de código aberto do osu!, vincular sua conta do GitHub aqui associará suas entradas ao registro de alterações com seu perfil do osu!. Contas do GitHub sem histórico de contribuições para o osu! não podem ser vinculadas.",
        'link' => 'Vincular conta do GitHub',
        'title' => 'GitHub',
        'unlink' => 'Desvincular conta do GitHub',

        'error' => [
            'already_linked' => 'Esta conta do GitHub já está vinculada a outro usuário.',
            'no_contribution' => 'Não é possível vincular a conta GitHub sem qualquer histórico de contribuição nos repositórios do osu!.',
            'unverified_email' => 'Verifique seu email principal no GitHub e tente vincular sua conta novamente.',
        ],
    ],

    'notifications' => [
        'beatmapset_discussion_reply' => 'receber notificações de respostas em discussões de beatmap que você está participando',
        'beatmapset_discussion_qualified_problem' => 'receber notificações para novos problemas em beatmaps qualificados dos seguintes modos',
        'beatmapset_disqualify' => 'receber notificações quando os beatmaps dos seguintes modos forem desqualificados',
        'comment_reply' => 'receber notificações de respostas aos seus comentários',
        'news_post' => 'receber notificações de notícias',
        'title' => 'Notificações',
        'topic_auto_subscribe' => 'ativar automaticamente notificações em tópicos que você criar ou responder no fórum',

        'options' => [
            '_' => 'opções de entrega',
            'beatmap_owner_change' => 'dificuldade de convidado',
            'beatmapset:modding' => 'modding de beatmap',
            'channel_mention' => 'menções no bate-papo',
            'channel_message' => 'mensagens privadas',
            'channel_team' => 'mensagens do bate-papo da equipe',
            'comment_new' => 'novos comentários',
            'forum_topic_reply' => 'resposta em tópico',
            'mail' => 'correio',
            'mapping' => 'criador do beatmap',
            'news_post' => 'notícias',
            'push' => 'push',
        ],

        'tooltips' => [
            'beatmap_owner_change' => 'quando você é adicionado como mapper convidado em uma dificuldade de um beatmap',
            'beatmapset:modding' => 'quando as discussões de beatmap que você está assistindo recebem atualizações, ou houver um problema ou sugestão em seu beatmap',
            'channel_mention' => 'quando você for mencionado em um canal público',
            'channel_message' => 'quando você receber uma nova mensagem privada',
            'channel_team' => 'quando o canal de bate-papo da sua equipe tiver uma nova mensagem',
            'comment_new' => 'quando houver um novo comentário sobre um item que você está seguindo',
            'forum_topic_reply' => 'quando tópicos do fórum que você está assistindo receberem novas respostas',
            'mapping' => 'quando um mapper que você segue enviar um beatmap',
            'news_post' => 'quando houver novas publicações de notícias',
        ],
    ],

    'oauth' => [
        'authorized_clients' => 'clientes autorizados',
        'own_clients' => 'clientes próprios',
        'title' => 'OAuth',
    ],

    'options' => [
        'beatmapset_show_anime_cover' => 'mostrar capas de beatmaps no estilo anime',
        'beatmapset_show_nsfw' => 'ocultar avisos para conteúdo explícito em beatmaps',
        'beatmapset_title_show_original' => 'mostrar metadados do beatmap no idioma original',
        'title' => 'Opções',

        'beatmapset_download' => [
            '_' => 'tipo de download padrão de beatmap',
            'all' => 'com vídeo se disponível',
            'direct' => 'abrir no osu!direct',
            'lazer' => 'abrir no osu!',
            'no_video' => 'sem vídeo',
        ],
    ],

    'playstyles' => [
        'default_ruleset' => 'modo de jogo padrão',
        'keyboard' => 'teclado',
        'mouse' => 'mouse',
        'tablet' => 'mesa digitalizadora',
        'title' => 'Estilos de jogo',
        'touch' => 'touch',
    ],

    'privacy' => [
        'friends_only' => 'bloquear mensagens de pessoas que não estão na sua lista de amigos',
        'friends_only_info' => 'este bloqueio também se aplica a convites multiplayer do osu!lazer e a pedidos de duelo competitivo',
        'hide_online' => 'ocultar sua presença online',
        'hide_online_info' => 'isso corresponde ao modo "aparecer offline" no osu!lazer',
        'title' => 'Privacidade',
    ],

    'security' => [
        'current_session' => 'atual',
        'end_session' => 'Encerrar sessão',
        'end_session_confirmation' => 'Isso vai encerrar imediatamente sua sessão neste dispositivo. Você tem certeza?',
        'last_active' => 'Última atividade:',
        'title' => 'Segurança',
        'web_sessions' => 'sessões web',
    ],

    'update_email' => [
        'update' => 'atualizar',
    ],

    'update_password' => [
        'update' => 'atualizar',
    ],

    'user_totp' => [
        'title' => 'Autenticador',
        'usage_note' => 'Use um app de autenticação no lugar do seu email para verificação. A verificação por email continuará disponível como uma segunda opção.',

        'button' => [
            'remove' => 'Remover',
            'setup' => 'Adicionar autenticador',
        ],
        'status' => [
            'label' => 'status',
            'not_set' => 'Não configurado',
            'set' => 'Configurado',
        ],
    ],

    'verification_completed' => [
        'text' => 'Você já pode fechar esta aba/janela',
        'title' => 'Verificação concluída',
    ],

    'verification_invalid' => [
        'title' => 'Link de verificação inválido ou expirado',
    ],
];
