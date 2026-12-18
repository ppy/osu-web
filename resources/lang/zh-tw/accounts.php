<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'edit' => [
        'title_compact' => '帳號設定',
        'username' => '使用者名稱',

        'avatar' => [
            'title' => '頭像',
            'reset' => '重設',
            'rules' => '請確保您的頭貼遵守 :link 的規範。<br/>這表示它必須<strong>適合所有年齡層</strong>，也就是說不能包含裸露、冒犯性或暗示性的內容。',
            'rules_link' => '視覺內容注意事項',
        ],

        'email' => [
            'new' => '新電子郵件地址',
            'new_confirmation' => '再次輸入電子郵件地址',
            'title' => '電子郵件',
            'locked' => [
                '_' => '如果您需要更新您的電子郵件地址，請聯絡:accounts。',
                'accounts' => '帳號支援團隊',
            ],
        ],

        'legacy_api' => [
            'api' => 'api',
            'irc' => 'irc',
            'title' => '舊版 API',
        ],

        'password' => [
            'current' => '目前密碼',
            'new' => '新密碼',
            'new_confirmation' => '確認新密碼',
            'title' => '密碼',
        ],

        'profile' => [
            'country' => '國家',
            'title' => '個人檔案',

            'country_change' => [
                '_' => "您的帳號的國家/地區似乎與您的所在地不符。:update_link。",
                'update_link' => '更新為 :country',
            ],

            'user' => [
                'user_discord' => '',
                'user_from' => '目前所在地',
                'user_interests' => '喜好',
                'user_occ' => '職業',
                'user_twitter' => '',
                'user_website' => '個人網站',
            ],
        ],

        'signature' => [
            'title' => '簽名',
            'update' => '更新',
        ],
    ],

    'github_user' => [
        'info' => "如果你是 osu! 開源專案的貢獻者，在這裡連結你的 GitHub 帳號即可將你的更新日誌紀錄關聯至你的 osu! 個人檔案。無 osu! 貢獻紀錄的 GitHub 帳號將無法連結。",
        'link' => '連結 GitHub 帳號',
        'title' => 'GitHub',
        'unlink' => '取消連結 GitHub 帳號',

        'error' => [
            'already_linked' => '這個 GitHub 帳號已經連結至另一位玩家的帳號上。',
            'no_contribution' => 'GitHub 帳號在 osu! 儲存庫中沒有任何貢獻紀錄，因此無法連結。',
            'unverified_email' => '請先在 GitHub 上驗證您的主要電子郵件地址，然後再嘗試連結您的帳號。',
        ],
    ],

    'notifications' => [
        'beatmapset_discussion_reply' => '接收您參與的圖譜討論區被回覆的通知',
        'beatmapset_discussion_qualified_problem' => '接收以下模式的合格圖譜新問題通知',
        'beatmapset_disqualify' => '在以下模式的圖譜被標記為取消資格時收到通知',
        'comment_reply' => '接收您留言被回覆的通知',
        'news_post' => '接收新貼文的消息貼文',
        'title' => '通知',
        'topic_auto_subscribe' => '自動啟用您建立或回覆的新論壇主題通知',

        'options' => [
            '_' => '傳送選項',
            'beatmap_owner_change' => '客串難度',
            'beatmapset:modding' => '圖譜製作',
            'channel_mention' => '聊天室提及',
            'channel_message' => '私訊',
            'channel_team' => '團隊聊天訊息',
            'comment_new' => '新評論',
            'forum_topic_reply' => '主題回覆',
            'mail' => '郵件',
            'mapping' => '譜師',
            'news_post' => '新聞貼文',
            'push' => '推送',
        ],

        'tooltips' => [
            'beatmap_owner_change' => '當你以客串譜師的身分新增至一個圖譜難度',
            'beatmapset:modding' => '當你正在關注的圖譜討論區有任何更動，或者你的圖譜被提出問題或建議。',
            'channel_mention' => '當你在公開頻道裡被提及',
            'channel_message' => '當你收到新的私人訊息',
            'channel_team' => '當你的團隊聊天室頻道有新的訊息',
            'comment_new' => '當你追蹤的項目有新的留言',
            'forum_topic_reply' => '當你正在關注的論壇主題有新的回覆',
            'mapping' => '當你追蹤的譜師發布新的圖譜',
            'news_post' => '當有新的貼文被發佈',
        ],
    ],

    'oauth' => [
        'authorized_clients' => '已授權客戶端',
        'own_clients' => '擁有的用戶端',
        'title' => 'OAuth',
    ],

    'options' => [
        'beatmapset_show_anime_cover' => '顯示動漫風格的圖譜封面',
        'beatmapset_show_nsfw' => '隱藏成人內容圖譜的警告',
        'beatmapset_title_show_original' => '以原語言顯示圖譜資料',
        'title' => '選項',

        'beatmapset_download' => [
            '_' => '預設圖譜下載類型',
            'all' => '包含影片',
            'direct' => '在 osu!direct 中開啟',
            'lazer' => '在 osu! 中開啟',
            'no_video' => '不包含影片',
        ],
    ],

    'playstyles' => [
        'default_ruleset' => '預設遊戲模式',
        'keyboard' => '鍵盤',
        'mouse' => '滑鼠',
        'tablet' => '繪圖板',
        'title' => '遊戲方式',
        'touch' => '觸控螢幕',
    ],

    'privacy' => [
        'friends_only' => '封鎖非好友的私人訊息',
        'friends_only_info' => '這個封鎖設定也適用於 osu!lazer 的多人遊戲邀請和排位對戰決鬥請求',
        'hide_online' => '隱藏線上狀態',
        'hide_online_info' => '這會使你的帳號在 osu!lazer 中處於離線狀態',
        'title' => '隱私權政策',
    ],

    'security' => [
        'current_session' => '目前',
        'end_session' => '結束工作階段',
        'end_session_confirmation' => '這將立即結束您在該裝置上的工作階段。您確定嗎？',
        'last_active' => '上次使用：',
        'title' => '安全性',
        'web_sessions' => '瀏覽器工作階段',
    ],

    'update_email' => [
        'update' => '更新',
    ],

    'update_password' => [
        'update' => '更新',
    ],

    'user_totp' => [
        'title' => '驗證應用程式',
        'usage_note' => '使用驗證器應用程式取代電子郵件進行驗證。電子郵件驗證仍可作為備援方案使用。',

        'button' => [
            'remove' => '移除',
            'setup' => '新增驗證應用程式',
        ],
        'status' => [
            'label' => '狀態',
            'not_set' => '未設定',
            'set' => '已設定',
        ],
    ],

    'verification_completed' => [
        'text' => '您現在可以關閉此分頁/視窗',
        'title' => '驗證已經完成',
    ],

    'verification_invalid' => [
        'title' => '驗證連結無效或已過期',
    ],
];
