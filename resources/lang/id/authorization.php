<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'play_more' => 'Mengapa kamu tidak mencoba untuk bermain terlebih dahulu?',
    'require_login' => 'Silakan masuk untuk melanjutkan.',
    'require_verification' => 'Silakan verifikasi akunmu untuk melanjutkan.',
    'restricted' => "Kamu tidak bisa melakukan hal ini pada saat sedang di-restrict.",
    'silenced' => "Kamu tidak bisa melakukan hal ini pada saat sedang di-silence.",
    'unauthorized' => 'Akses ditolak.',

    'beatmap_discussion' => [
        'destroy' => [
            'is_hype' => 'Pemberian hype tidak bisa diurungkan.',
            'has_reply' => 'Topik diskusi yang memiliki balasan tidak bisa dihapus',
            'caused_disqualify_or_nomination_reset' => 'Topik diskusi yang menyebabkan diskualifikasi atau penganuliran nominasi tidak bisa dihapus.',
        ],
        'nominate' => [
            'exhausted' => 'Kamu sudah mencapai batas nominasi kamu untuk hari ini. Silakan coba lagi besok.',
            'incorrect_state' => 'Terjadi kesalahan pada saat melangsungkan tindakan ini. Cobalah untuk memuat ulang halaman.',
            'owner' => "Beatmap milik sendiri tidak bisa dinominasikan.",
            'set_metadata' => 'Kamu harus terlebih dahulu menentukan aliran dan bahasa sebelum memberikan nominasi.',
        ],
        'resolve' => [
            'not_owner' => 'Topik diskusi hanya bisa ditandai sebagai terjawab oleh penulis topik dan pemilik beatmap.',
        ],

        'store' => [
            'mapper_note_wrong_user' => 'Hanya pemilik beatmap atau anggota BN/NAT yang bisa mengirim catatan.',
        ],

        'vote' => [
            'bot' => "Topik diskusi yang dibuat oleh bot tidak bisa diberi suara",
            'limit_exceeded' => 'Silakan tunggu sejenak sebelum memberikan lebih banyak suara',
            'owner' => "Topik diskusi milik sendiri tidak bisa diberi suara.",
            'wrong_beatmapset_state' => 'Suara hanya bisa diberikan kepada topik diskusi di beatmap yang berstatus Pending.',
        ],
    ],

    'beatmap_discussion_post' => [
        'destroy' => [
            'not_owner' => 'Kamu hanya bisa menghapus postingan milikmu sendiri.',
            'resolved' => 'Kamu tidak bisa menghapus postingan pada topik diskusi yang sudah terjawab.',
            'system_generated' => 'Postingan yang dihasilkan secara otomatis tidak bisa dihapus.',
            'caused_disqualify_or_nomination_reset' => 'Postingan yang menyebabkan diskualifikasi atau penganuliran nominasi tidak bisa dihapus.',
        ],

        'edit' => [
            'not_owner' => 'Postingan ini hanya bisa disunting oleh pengirimnya.',
            'resolved' => 'Kamu tidak bisa menyunting postingan pada topik diskusi yang sudah terjawab.',
            'system_generated' => 'Kiriman yang dihasilkan secara otomatis tidak dapat disunting.',
            'caused_disqualify_or_nomination_reset' => 'Postingan yang menyebabkan diskualifikasi atau penganuliran nominasi tidak bisa disunting.',
        ],
    ],

    'beatmapset' => [
        'discussion_locked' => 'Diskusi pada beatmap ini sedang dikunci.',

        'metadata' => [
            'nominated' => 'Kamu tidak bisa mengubah metadata pada beatmap yang sudah dinominasikan. Hubungi anggota BN atau NAT apabila kamu merasa metadata ini tidak diatur dengan benar.',
        ],

        'rate' => [
            'owner' => 'Kamu tidak bisa memberikan nilai kepada set beatmap yang.mana kamu terlibat di dalamnya.',
            'status' => 'Kamu tidak bisa memberikan nilai kepada set beatmap dengan status ini.',
        ],
    ],

    'beatmap_tag' => [
        'store' => [
            'no_score' => 'Kamu harus mencetak skor pada beatmap ini untuk menambahkan tag.',
        ],
    ],

    'chat' => [
        'blocked' => 'Kamu tidak bisa mengirim pesan kepada pengguna yang kamu blokir atau memblokir dirimu.',
        'friends_only' => 'Pengguna ini memblokir pesan dari pengguna lain yang tidak ada dalam daftar temannya.',
        'moderated' => 'Kanal obrolan ini sedang dimoderasi.',
        'no_access' => 'Kamu tidak memiliki akses ke kanal obrolan ini.',
        'no_announce' => 'Kamu tidak memiliki izin untuk membuat pengumuman.',
        'receive_friends_only' => 'Pengguna ini mungkin tidak akan bisa membalas karena kamu hanya menerima pesan dari pengguna yang ada dalam daftar temanmu.',
        'restricted' => 'Kamu tidak bisa mengirim pesan pada saat kamu sedang di-silence, di-restrict, atau di-ban.',
        'silenced' => 'Kamu tidak bisa mengirim pesan pada saat kamu sedang di-silence, di-restrict, atau di-ban.',
    ],

    'comment' => [
        'store' => [
            'disabled' => 'Komentar dinonaktifkan',
        ],
        'update' => [
            'deleted' => "Postingan yang sudah dihapus tidak bisa disunting.",
        ],
    ],

    'contest' => [
        'judging_not_active' => 'Penjurian kontes ini sedang tidak aktif.',
        'voting_over' => 'Kamu tidak bisa mengubah pilihanmu setelah masa pemungutan suara untuk kontes ini berakhir.',

        'entry' => [
            'limit_reached' => 'Kamu sudah mencapai batas entri untuk kontes ini',
            'over' => 'Terima kasih atas entrimu! Pengumpulan entri untuk kontes ini sudah ditutup dan pemungutan suara akan segera dibuka.',
        ],
    ],

    'forum' => [
        'moderate' => [
            'no_permission' => 'Kamu tidak memiliki izin untuk memoderasi forum ini.',
        ],

        'post' => [
            'delete' => [
                'only_last_post' => 'Hanya postingan terakhir yang bisa dihapus.',
                'locked' => 'Postingan pada topik yang dikunci tidak bisa dihapus.',
                'no_forum_access' => 'Kamu tidak memiliki akses ke forum yang dituju.',
                'not_owner' => 'Postingan ini hanya bisa dihapus oleh pengirimnya.',
            ],

            'edit' => [
                'deleted' => 'Postingan yang dihapus tidak bisa disunting.',
                'locked' => 'Penyuntingan pada postingan ini dikunci.',
                'no_forum_access' => 'Kamu tidak memiliki akses ke forum yang dituju.',
                'no_permission' => 'Kamu tidak memiliki izin untuk menyunting.',
                'not_owner' => 'Postingan ini hanya bisa disunting oleh pengirimnya.',
                'topic_locked' => 'Postingan pada topik yang dikunci tidak bisa disunting.',
            ],

            'store' => [
                'play_more' => 'Cobalah untuk bermain terlebih dulu sebelum membuat postingan pada forum! Apabila kamu mengalami masalah saat bermain, silakan buat postingan pada forum Help & Support.',
                'too_many_help_posts' => "Kamu perlu untuk bermain lebih banyak sebelum kamu bisa membuat lebih banyak postingan. Apabila kamu masih menemui masalah saat bermain, silakan kirim email ke support@ppy.sh", // FIXME: unhardcode email address.
            ],
        ],

        'topic' => [
            'reply' => [
                'double_post' => 'Mohon sunting postingan terakhirmu alih-alih membuat postingan baru.',
                'locked' => 'Topik yang dikunci tidak bisa dibalas.',
                'no_forum_access' => 'Kamu tidak memiliki akses ke forum yang dituju.',
                'no_permission' => 'Tidak memiliki izin untuk membalas.',

                'user' => [
                    'require_login' => 'Silakan masuk untuk membalas.',
                    'restricted' => "Kamu tidak bisa mengirimkan balasan ketika akunmu sedang dibatasi.",
                    'silenced' => "Kamu tidak bisa mengirimkan balasan ketika akunmu sedang di-silence.",
                ],
            ],

            'store' => [
                'no_forum_access' => 'Kamu tidak memiliki akses ke forum yang dituju.',
                'no_permission' => 'Tidak memiliki izin untuk membuat topik baru.',
                'forum_closed' => 'Forum ini sudah ditutup dan tidak lagi bisa diposting.',
            ],

            'vote' => [
                'no_forum_access' => 'Kamu tidak memiliki akses ke forum yang dituju.',
                'over' => 'Jajak pendapat ini sudah berakhir dan tidak lagi bisa dipilih.',
                'play_more' => 'Kamu harus lebih banyak bermain sebelum kamu bisa memberikan suara pada forum.',
                'voted' => 'Pengubahan suara tidak diizinkan.',

                'user' => [
                    'require_login' => 'Silakan masuk untuk memberikan suara.',
                    'restricted' => "Kamu tidak bisa memberikan suara ketika akunmu sedang di-restrict.",
                    'silenced' => "Kamu tidak bisa memberikan suara ketika akunmu sedang di-silence.",
                ],
            ],

            'watch' => [
                'no_forum_access' => 'Kamu tidak memiliki akses ke forum yang dituju.',
            ],
        ],

        'topic_cover' => [
            'edit' => [
                'uneditable' => 'Gambar sampul yang ditentukan tidak valid.',
                'not_owner' => 'Gambar sampul hanya bisa disunting oleh pembuat utas.',
            ],
            'store' => [
                'forum_not_allowed' => 'Forum ini tidak mengizinkan pemasangan sampul topik.',
            ],
        ],

        'view' => [
            'admin_only' => 'Forum ini hanya bisa dilihat oleh admin.',
        ],
    ],

    'room' => [
        'destroy' => [
            'not_owner' => 'Hanya pemilik ruangan yang bisa menutup ruang permainan.',
        ],
    ],

    'score' => [
        'pin' => [
            'disabled_type' => "Jenis skor ini tidak bisa disematkan",
            'failed' => "Skor dari permainan yang tidak tuntas tidak bisa disematkan.",
            'not_owner' => 'Hanya pemilik skor yang bisa menyematkan skor.',
            'too_many' => 'Skor yang disematkan sudah terlalu banyak.',
        ],
    ],

    'team' => [
        'application' => [
            'store' => [
                'already_member' => "Kamu sudah menjadi bagian dari tim ini.",
                'already_other_member' => "Kamu sudah menjadi bagian dari tim yang berbeda.",
                'currently_applying' => 'Kamu memiliki permintaan untuk bergabung ke tim yang belum dijawab.',
                'team_closed' => 'Tim ini saat ini tidak menerima permintaan untuk bergabung.',
                'team_full' => "Tim ini sudah penuh dan tidak lagi bisa menerima lebih banyak anggota.",
            ],
        ],
        'part' => [
            'is_leader' => "Ketua tim tidak bisa meninggalkan tim.",
            'not_member' => 'Kamu bukan anggota tim ini.',
        ],
        'store' => [
            'require_supporter_tag' => 'Tag osu!supporter diperlukan untuk membuat tim.',
        ],
    ],

    'user' => [
        'page' => [
            'edit' => [
                'locked' => 'Halaman pengguna terkunci.',
                'not_owner' => 'Kamu hanya bisa menyunting halaman pengguna milikmu sendiri.',
                'require_supporter_tag' => 'tag osu!supporter dibutuhkan.',
            ],
        ],
        'update_email' => [
            'locked' => 'alamat email terkunci',
        ],
    ],
];
