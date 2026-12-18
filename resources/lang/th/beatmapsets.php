<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'availability' => [
        'disabled' => 'บีทแมพนี้ยังไม่สามารถดาวน์โหลดได้',
        'parts-removed' => 'บางส่วนของบีทแมพนี้ถูกลบตามคำขอของผู้แต่งหรือผู้ถือสิทธิ์บุคคลสาม',
        'more-info' => 'เช็คที่นี่เพื่อดูรายละเอียดเพิ่มเติม',
        'rule_violation' => 'เนื้อหาบางส่วนในแมพนี้ได้ถูกนำออกเนื่องจากถูกตัดสินว่าไม่เหมาะสมใน osu!',
    ],

    'cover' => [
        'deleted' => 'บีทแมพที่ถูกลบ',
    ],

    'download' => [
        'limit_exceeded' => 'ช้าลงหน่อย เล่นมากขึ้น',
        'no_mirrors' => 'ไม่มีเซิร์ฟเวอร์สำหรับดาวน์โหลด',
    ],

    'featured_artist_badge' => [
        'label' => 'ศิลปินที่โดดเด่น',
    ],

    'index' => [
        'title' => 'รายการบีทแมพ',
        'guest_title' => 'บีทแมพ',
    ],

    'ogp' => [
        'favourites' => ':count_delimited รายการโปรด|:count_delimited รายการโปรด',
        'playcount' => ':count_delimited เล่นแล้ว|:count_delimited เล่นแล้ว',
    ],

    'panel' => [
        'empty' => 'ไม่มีบีทแมพ',

        'download' => [
            'all' => 'ดาวน์โหลด',
            'video' => 'ดาวน์โหลดพร้อมวิดีโอ',
            'no_video' => 'ดาวน์โหลดโดยไม่มีวิดีโอ',
            'direct' => 'เปิดใน osu!direct',
            'lazer' => 'เปิดใน osu!',
        ],
    ],

    'nominate' => [
        'bng_limited_too_many_rulesets' => 'Probationary nominators cannot nominate multiple rulesets.',
        'full_nomination_required' => 'You must be a full nominator to perform the final nomination of a ruleset.',
        'hybrid_requires_modes' => 'บีตแมปแบบไฮบริดจำเป็นให้คุณต้องเลือกโหมดการเล่นอย่างน้อยหนึ่งโหมดเพื่อเสนอชื่อเข้าชิง',
        'incorrect_mode' => 'คุณไม่มีสิทธิในการเสนอชื่อในโหมด :mode',
        'invalid_limited_nomination' => 'บีทแมพนี้มีการเสนอชื่อที่ไม่ถูกต้องและไม่สามารถผ่านการคัดเลือกในสถานะนี้ได้',
        'invalid_ruleset' => 'การเสนอชื่อนี้มีรูลเซ็ตที่ไม่ถูกต้อง',
        'too_many' => 'ความต้องการเสนอชื่อได้สำเร็จแล้ว',
        'too_many_non_main_ruleset' => 'ข้อกำหนดการเสนอชื่อสำหรับรูลเซ็ตที่ไม่ใช่รูลเซ็ตหลักได้ถูกทำครบแล้ว',

        'dialog' => [
            'confirmation' => 'คุณแน่ใจที่จะเสนอชื่อแมพนี้ใช่ไหม',
            'different_nominator_warning' => 'การผ่านคุณสมบัติบีทแมพนี้กับโนมิเนเตอร์ที่แตกต่างกันจะรีเซ็ตตำแหน่งในคิวการตรวจสอบคุณสมบัติ',
            'header' => 'เสนอชื่อบีทแมพ',
            'hybrid_warning' => 'โน้ต: คุณสามารถเสนอชื่อได้เพียงแค่ครั้งเดียว ดังนั้นโปรดตรวจสอบให้แน่ใจว่าคุณเสนอชื่อในเกมโหมดทั้งหมดที่คุณต้องการจะเสนอชื่อ',
            'current_main_ruleset' => 'รูลเซ็ตในตอนนี้คือ: :ruleset',
            'which_modes' => 'เสนอชื่อให้โหมดไหน',
        ],
    ],

    'nsfw_badge' => [
        'label' => 'ไม่เหมาะสม',
    ],

    'rate' => [
        'invalid' => '',
    ],

    'show' => [
        'discussion' => 'การสนทนา',

        'admin' => [
            'full_size_cover' => 'ดูภาพปกขนาดเต็ม',
            'page' => 'ดูหน้าผู้ดูแล',
        ],

        'deleted_banner' => [
            'title' => 'บีทแมพนี้ถูกลบไปแล้ว',
            'message' => '(ผู้ดูแลเท่านั้นที่สามารถเห็นสิ่งนี้)',
        ],

        'details' => [
            'by_artist' => 'โดย :artist',
            'favourite' => 'ชื่นชอบบีทแมพนี้',
            'favourite_login' => 'ลงชื่อเข้าใช้เพื่อเพิ่มบีทแมพนี้เข้าในรายการโปรด',
            'logged-out' => 'คุณต้องเข้าสู่ระบบก่อนที่จะดาวน์โหลดบีทแมพ',
            'mapped_by' => 'แมพโดย :mapper',
            'mapped_by_guest' => 'ระดับความยากโดย :mapper',
            'unfavourite' => 'นำบีทแมพนี้ออกจากรายการโปรด',
            'updated_timeago' => 'อัปเดตล่าสุดเมื่อ :timeago',

            'download' => [
                '_' => 'ดาวน์โหลด',
                'direct' => '',
                'lazer' => 'เปิดใน osu!',
                'no-video' => 'ไม่มีวิดิโอ',
                'video' => 'พร้อมวิดิโอ',
            ],

            'login_required' => [
                'bottom' => 'เพื่อได้รับคุณสมบัติเพิ่มเติม',
                'top' => 'เข้าสู่ระบบ',
            ],
        ],

        'details_date' => [
            'approved' => 'อนุมัติ :timeago',
            'loved' => 'เลิฟด์เมื่อ :timeago',
            'qualified' => 'ผ่านการรับรอง :timeago',
            'ranked' => 'จัดอันดับแล้วเมื่อ :timeago',
            'submitted' => 'ส่งเมื่อ :timeago',
            'updated' => 'อัปเดตครั้งล่าสุดเมื่อ :timeago',
        ],

        'favourites' => [
            'limit_reached' => 'คุณมีบีทแมพที่ชื่นชอบมากเกินไป! กรุณาเอาออกบ้างแล้วลองอีกครั้ง',
        ],

        'hype' => [
            'action' => 'ให้กำลังใจแมพนี้ หากคุณสนุกกับการเล่นและต้องการช่วยเหลือไปยังสถานะ <strong>Ranked</strong>',

            'current' => [
                '_' => 'แมพนี้อยู่ในระหว่าง :status',

                'status' => [
                    'pending' => 'อยู่ระหว่างดำเนินการ',
                    'qualified' => 'ผ่านการรับรอง',
                    'wip' => 'อยู่ระหว่างดำเนินการ',
                ],
            ],

            'disqualify' => [
                '_' => 'ถ้าคุณพบปัญหากับบีทแมพนี้ ให้คุณยกเลิกสถานะ "ผ่านการรับรอง" ของบีทแมพนี้ออก :link',
            ],

            'report' => [
                '_' => 'ถ้าคุณพบปัญหากับบีทแมพนี้ โปรดรายงานให้เราทราบผ่าน :link',
                'button' => 'รายงานปัญหา',
                'link' => 'ที่นี่',
            ],
        ],

        'info' => [
            'description' => 'คำอธิบาย',
            'genre' => 'ประเภท',
            'language' => 'ภาษา',
            'mapper_tags' => 'แท็กผู้สร้างบีทแมพ',
            'no_scores' => 'ข้อมูลกำลังถูกคำนวณ...',
            'nominators' => 'ผู้เสนอชื่อ',
            'nsfw' => 'เนื้อหาไม่เหมาะสม',
            'offset' => 'ออฟเซ็ตออนไลน์',
            'pack_tags' => 'แพ็กบีทแมพ',
            'points-of-failure' => 'ความล้มเหลว',
            'source' => 'แหล่งที่มา',
            'storyboard' => 'บีทแมพนี้มี storyboard',
            'success-rate' => 'อัตราการผ่าน',
            'success_rate_plays' => ':passes/:count_delimited ครั้งที่เล่น|:passes/:count_delimited ครั้งที่เล่น',
            'user_tags' => 'แทกผู้ใช้',
            'video' => 'บีทแมพนี้มีวิดีโอ',
        ],

        'lazer_only' => [
            'title' => 'Lazer เท่านั้น',
            'description' => 'เนื่่องจากมีกลไกบางอย่างทำให้บีทแมพนี้สามารถเล่นได้บน osu!lazer เท่านั้น',

            'scoreboard_switch_mode' => [
                '_' => '',
                'enable_link' => 'เปิดใช้งานโหมด lazer',
            ],
        ],

        'nsfw_warning' => [
            'details' => 'บีทแมพนี้มีเนื้อหาไม่เหมาะสม, รุนแรง, หรือรบกวนใจ คุณยังจะต้องการดูมันไหม',
            'title' => 'เนื้อหาไม่เหมาะสม',

            'buttons' => [
                'disable' => 'ปิดการแจ้งเตือน',
                'listing' => 'รายชื่อบีทแมพ',
                'show' => 'แสดง',
            ],
        ],

        'scoreboard' => [
            'achieved' => 'ได้รับ :when',
            'country' => 'อันดับประเทศ',
            'error' => 'โหลดอันดับไม่สำเร็จ',
            'friend' => 'อันดับเพื่อน',
            'global' => 'อันดับโลก',
            'supporter-link' => 'คลิก <a href=":link">ที่นี่</a> เพื่อดูสิทธิประโยชน์ทั้งหมดที่คุณจะได้รับ!',
            'supporter-only' => 'คุณต้องเป็นผู้สนับสนุนเพื่อเข้าถึงการจัดอันดับเพื่อนและประเทศ!',
            'team' => 'อันดับทีม',
            'title' => 'กระดานคะแนน',

            'headers' => [
                'accuracy' => 'ความแม่นยำ',
                'combo' => 'คอมโบสูงสุด',
                'miss' => 'พลาด',
                'mods' => 'ม็อด',
                'pin' => 'ปักหมุด',
                'player' => 'ผู้เล่น',
                'pp' => '',
                'rank' => 'อันดับ',
                'score' => 'คะแนน',
                'score_total' => 'คะแนนรวม',
                'time' => 'เวลา',
            ],

            'no_scores' => [
                'country' => 'แมพนี้ยังไม่มีใครในประเทศทำคะแนนเลย!',
                'friend' => 'แมพนี้ยังไม่มีเพื่อนทำคะแนนเลย!',
                'global' => 'ตอนนี้ยังไม่มีคะแนน ลองทำคำแนนได้นะ',
                'loading' => 'กำลังโหลดคะแนน...',
                'team' => 'แมพนี้ยังไม่มีใครในทีมทำคะแนนเลย!',
                'unranked' => 'บีทแมพที่ไม่ได้จัดอันดับ',
            ],
            'score' => [
                'first' => 'สูงสุด',
                'own' => 'คะแนนดีที่สุดของคุณ',
            ],
            'supporter_link' => [
                '_' => 'คลิก :here เพื่อดูสิทธิประโยชน์ทั้งหมดที่คุณจะได้รับ!',
                'here' => 'ที่นี่',
            ],
        ],

        'stats' => [
            'cs' => 'ขนาดเซอร์เคิล',
            'cs-mania' => 'จำนวนคีย์',
            'drain' => 'การลด HP',
            'accuracy' => 'ความแม่นยำ',
            'ar' => 'อัตราการเข้าใกล้',
            'stars' => 'ระดับความยาก',
            'total_length' => 'ความยาว (ความยาว Drain: :hit_length)',
            'bpm' => 'BPM',
            'count_circles' => 'จำนวนเซอร์เคิล',
            'count_sliders' => 'จำนวนสไลเดอร์',
            'offset' => 'ออฟเซ็ตออนไลน์: :offset',
            'user-rating' => 'คะแนน',
            'rating-spread' => 'การกระจายคะแนนโหวต',
            'nominations' => 'การเสนอชื่อ',
            'playcount' => 'จำนวนครั้งที่เล่น',
            'favourites' => 'รายการโปรด',
            'no_favourites' => 'ยังไม่มีรายการโปรด',
        ],

        'status' => [
            'ranked' => 'จัดอันดับแล้ว',
            'approved' => 'อนุมัติ',
            'loved' => 'เลิฟด์',
            'qualified' => 'ผ่านการรับรอง',
            'wip' => 'WIP',
            'pending' => 'อยู่ระหว่างดำเนินการ',
            'graveyard' => 'สุสาน',
        ],
    ],

    'spotlight_badge' => [
        'label' => 'สปอตไลท์',
    ],
];
