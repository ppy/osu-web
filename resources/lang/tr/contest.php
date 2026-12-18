<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'header' => [
        'small' => 'Yalnızca dairelere tıklamaktan başka yollarda yarışın.',
        'large' => 'Topluluk Yarışmaları',
    ],

    'index' => [
        'nav_title' => 'katalog',
    ],

    'judge' => [
        'comments' => 'yorumlar',
        'hide_judged' => 'değerlendirilen girişleri gizle',
        'nav_title' => 'yargıç',
        'no_current_vote' => 'henüz oy vermedin.',
        'update' => 'güncelle',
        'unsaved_changes' => 'kaydedilmemiş değişiklikler',
        'validation' => [
            'missing_score' => 'eksik skor',
            'contest_vote_judged' => 'değerlendirilen girişlere oy veremezsiniz',
        ],
        'voted' => 'Bu girişe zaten oy verdiniz.',
    ],

    'judge_results' => [
        '_' => 'Sonuçlar değerlendiriliyor',
        'creator' => 'yapımcı',
        'hosts_only' => 'Şu anda sonuçları yalnızca müsabaka düzenleyicileri ve yöneticileri görebilir.',
        'provisional' => 'Değerlendirme henüz tamamlanmadı, ve skorlar doğru olmayabilir!',
        'score' => 'Skor',
        'score_std' => 'Standardize puan',
        'total_score' => 'toplam skor',
        'total_score_std' => 'toplam standardize puan',
    ],

    'voting' => [
        'host_link' => 'Bu müsabakanın düzenleyicilerinden birisin. Ön sonuçları buradan görüntüleyebilirsin!',
        'judge_link' => 'Bu yarışmanın jürisi sensin. Yapımları değerlendir!',
        'judged_notice' => 'Bu yarışma yargı sistemini kullanıyor, yargılar şu anda girişleri işliyor.',
        'login_required' => 'Oylamak için lütfen giriş yapınız.',
        'over' => 'Bu yarışma için oylama sona erdi',
        'show_voted_only' => 'Oy verilenleri göster',

        'best_of' => [
            'none_played' => "Bu yarışma için geçerli olan hiçbir beatmapi oynamamışsınız!",
        ],

        'button' => [
            'add' => 'Oyla',
            'remove' => 'Oyu Kaldır',
            'used_up' => 'Tüm oylarını kullandın',
        ],

        'progress' => [
            '_' => ':used / :max oy kullanıldı',
        ],

        'requirement' => [
            'playlist_beatmapsets' => [
                'incomplete_play' => 'Oylama yapabilmek için belirli playlistlerdeki bütün beatmapleri oynamanız gerekmektedir',
            ],
        ],
    ],

    'entry' => [
        '_' => 'girdi',
        'login_required' => 'Yarışmaya katılmak için giriş yapınız.',
        'silenced_or_restricted' => 'Kısıtlanmış veya susturulmuşken yarışmalara katılamazsınız.',
        'preparation' => 'Şu an bu yarışmayı hazırlıyoruz. Lütfen sabırla bekleyiniz!',
        'drop_here' => 'Girdinizi buraya bırakın',
        'allowed_extensions' => ':types dosyaları kabul edilir',
        'max_size' => 'Maksimum boyut: :limit',
        'required_dimensions' => 'Boyutlar :widthx:height olmalı',
        'download' => '.osz indir',
        'wrong_file_type' => 'Sadece :types dosyaları bu yarışma için kabul edildi.',
        'wrong_dimensions' => 'Bu yarışma için başvurular şu şekilde olmalıdır: :widthx:height',
        'too_big' => 'Bu yarışma için :limit girdi gönderilebilir.',
    ],

    'beatmaps' => [
        'download' => 'Girdiyi İndir',
    ],

    'vote' => [
        'list' => 'oylar',
        'count' => ':count_delimited oy|:count_delimited oy',
        'points' => ':count_delimited puan|:count_delimited puan',
        'points_float' => ':points noktalar',
    ],

    'dates' => [
        'ended' => ':date tarihinde sona erdi',
        'ended_no_date' => 'Sona erdi',

        'starts' => [
            '_' => 'Başlangıç :date',
            'soon' => 'yakında™',
        ],
    ],

    'states' => [
        'entry' => 'Girişler Açık',
        'voting' => 'Oylama Başladı',
        'results' => 'Sonuçlar Çıktı',
    ],

    'show' => [
        'admin' => [
            'page' => 'Bilgiyi ve girdileri görüntüle',
        ],
    ],
];
