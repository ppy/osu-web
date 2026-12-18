<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'edit' => [
        'title_compact' => 'ayarlar',
        'username' => 'kullanıcı adı',

        'avatar' => [
            'title' => 'Avatar',
            'reset' => 'sıfırla',
            'rules' => 'Lütfen profil resminizin :link uyduğundan emin olun.<br/>Bu, profil resminizin <strong>her yaş grubuna uygun olması</strong> gerektiği anlamına gelir. Yani çıplaklık, küfür veya müstehcen içerik bulundurmamalıdır.',
            'rules_link' => 'Görsel içerik kurallarına',
        ],

        'email' => [
            'new' => 'yeni e-posta',
            'new_confirmation' => 'e-posta onayı',
            'title' => 'E-posta',
            'locked' => [
                '_' => 'E-postanızı güncellemeniz gerekiyorsa lütfen :accounts ile iletişime geçin.',
                'accounts' => 'hesap destek birimi',
            ],
        ],

        'legacy_api' => [
            'api' => 'api',
            'irc' => 'irc',
            'title' => 'Eski API',
        ],

        'password' => [
            'current' => 'mevcut şifre',
            'new' => 'yeni şifre',
            'new_confirmation' => 'şifre onayı',
            'title' => 'Şifre',
        ],

        'profile' => [
            'country' => 'ülke',
            'title' => 'Profil',

            'country_change' => [
                '_' => "Görünüşe göre hesabınızın ülkesi ikamet ettiğiniz ülkeyle eşleşmiyor.  :update_link.",
                'update_link' => ':country olarak güncelle',
            ],

            'user' => [
                'user_discord' => '',
                'user_from' => 'mevcut konum',
                'user_interests' => 'ilgi alanları',
                'user_occ' => 'meslek',
                'user_twitter' => '',
                'user_website' => 'web sitesi',
            ],
        ],

        'signature' => [
            'title' => 'İmza',
            'update' => 'güncelle',
        ],
    ],

    'github_user' => [
        'info' => "Eğer osu!'nun açık kaynaklı repositorylerine katkıda bulunuyorsanız, GitHub hesabınızı bağlamak changelog girişlerinizi osu! profilinizle ilişkilendirecektir. osu!'ya hiç katkıda bulunmamış GitHub hesapları bağlanamaz.",
        'link' => 'GitHub Hesabını Bağla',
        'title' => 'GitHub',
        'unlink' => 'GitHub Hesabının Bağlantısını Kaldır',

        'error' => [
            'already_linked' => 'Bu GitHub hesabı zaten başka bir kullanıcıya bağlı.',
            'no_contribution' => 'osu! repositorylerine hiç katkıda bulunmamış GitHub hesabı bağlanamaz.',
            'unverified_email' => 'Lütfen GitHub\'daki ana e-postanızı doğrulayın, sonra hesabınızı tekrar bağlamayı deneyin.',
        ],
    ],

    'notifications' => [
        'beatmapset_discussion_reply' => 'katılımcısı olduğun beatmap tartışmasında yeni bir yanıt olduğunda bildirimler al',
        'beatmapset_discussion_qualified_problem' => 'belirtilen modlardaki nitelikli maplerin yeni sorunlarında bildirim al ',
        'beatmapset_disqualify' => 'belirtilen modların beatmapleri diskalifiye edildiğinde bildirim al',
        'comment_reply' => 'yorumlarına yapılan yanıtlar için bildirim al',
        'news_post' => 'Yeni haber gönderileri için bildirim al',
        'title' => 'Bildirimler',
        'topic_auto_subscribe' => 'oluşturduğunuz yeni forum başlıklarında bildirimleri otomatik olarak etkinleştir',

        'options' => [
            '_' => 'bildirim seçenekleri',
            'beatmap_owner_change' => 'konuk zorluk',
            'beatmapset:modding' => 'beatmap modlama',
            'channel_mention' => 'sohbet etiketlenmesi',
            'channel_message' => 'özel sohbet mesajları',
            'channel_team' => 'takım sohbet mesajları',
            'comment_new' => 'yeni yorumlar',
            'forum_topic_reply' => 'konu yanıtı',
            'mail' => 'posta',
            'mapping' => 'beatmap mapper',
            'news_post' => 'haber paylaşımları',
            'push' => 'anlık',
        ],

        'tooltips' => [
            'beatmap_owner_change' => 'bir beatmap zorluğunda konuk mapper olarak eklendiğinde',
            'beatmapset:modding' => 'izlediğin beatmap tartışmaları güncellemeler aldığında veya sahip olduğun bir beatmapte bir problem veya öneri olduğunda.',
            'channel_mention' => 'açık bir kanalda bahsedildiğinde',
            'channel_message' => 'yeni özel mesaj aldığında',
            'channel_team' => 'takım sohbeti kanalında yeni mesaj olduğunda',
            'comment_new' => 'takip ettiğin bir öğede yeni bir yorum olduğunda',
            'forum_topic_reply' => 'izlediğin forum konularında yeni yanıtlar olduğunda',
            'mapping' => 'takip ettiğin mapper bir beatmap yüklediğinde',
            'news_post' => 'yeni haber gönderileri olduğunda',
        ],
    ],

    'oauth' => [
        'authorized_clients' => 'izin verilen istemciler',
        'own_clients' => 'size ait istemciler',
        'title' => 'OAuth',
    ],

    'options' => [
        'beatmapset_show_anime_cover' => 'Anime tarzı beatmap kapaklarını göster',
        'beatmapset_show_nsfw' => 'beatmaplerdeki müstehcen içerikler için uyarıları gizle',
        'beatmapset_title_show_original' => 'beatmap metaverisini orijinal dilinde göster',
        'title' => 'Seçenekler',

        'beatmapset_download' => [
            '_' => 'varsayılan beatmap indirme tipi',
            'all' => 'eğer varsa video ile beraber',
            'direct' => 'osu!direct\'de aç',
            'lazer' => 'osu!\'da aç!',
            'no_video' => 'video olmadan',
        ],
    ],

    'playstyles' => [
        'default_ruleset' => 'varsayılan oyun modu',
        'keyboard' => 'klavye',
        'mouse' => 'fare',
        'tablet' => 'tablet',
        'title' => 'Oynayış Tarzları',
        'touch' => 'dokunmatik',
    ],

    'privacy' => [
        'friends_only' => 'arkadaş listende olmayan kişilerden gelen mesajları engelle',
        'friends_only_info' => 'bu blok, osu!lazer çok oyunculu davetleri ve dereceli karşılaşma istekleri için de geçerlidir',
        'hide_online' => 'çevrimiçi durumunu gizle',
        'hide_online_info' => 'bu osu!lazer\'de "çevrimdışı olarak görün" modunu atayacak',
        'title' => 'Gizlilik',
    ],

    'security' => [
        'current_session' => 'şu anki',
        'end_session' => 'Oturumu Sonlandır',
        'end_session_confirmation' => 'Bu, o cihazdaki oturumunuzu hemen sonlandırır. Emin misiniz?',
        'last_active' => 'Son etkinlik:',
        'title' => 'Güvenlik',
        'web_sessions' => 'web oturumları',
    ],

    'update_email' => [
        'update' => 'güncelle',
    ],

    'update_password' => [
        'update' => 'güncelle',
    ],

    'user_totp' => [
        'title' => 'Doğrulayıcı uygulama',
        'usage_note' => 'Doğrulama için e-posta yerine doğrulayıcı uygulama kullan. E-posta doğrulaması yedek olarak hala mevcut olacak.',

        'button' => [
            'remove' => 'Kaldır',
            'setup' => 'Doğrulayıcı uygulama ekle',
        ],
        'status' => [
            'label' => 'durum',
            'not_set' => 'Yapılandırılmamış',
            'set' => 'Yapılandırılmış',
        ],
    ],

    'verification_completed' => [
        'text' => 'Şimdi bu sekmeyi/pencereyi kapatabilirsiniz',
        'title' => 'Doğrulama tamamlandı',
    ],

    'verification_invalid' => [
        'title' => 'Geçersiz veya süresi dolmuş doğrulama bağlantısı',
    ],
];
