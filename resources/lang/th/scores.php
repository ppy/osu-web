<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'show' => [
        'non_preserved' => 'คะแนนนี้ถูกทำเครื่องหมายสำหรับการลบและจะหายไปในไม่ช้า',
        'title' => ':username บน :title [:version]',

        'beatmap' => [
            'by' => 'โดย :artist',
        ],

        'player' => [
            'by' => 'เล่นโดย',
            'played_on' => 'เล่นบน',
            'submitted_on' => 'เล่นเมื่อ',
            'watched' => 'ดูไป',
            'watched_count' => ':count_delimited ครั้ง|:count_delimited ครั้ง',

            'rank' => [
                'country' => 'อันดับประเทศ',
                'global' => 'อันดับโลก',
            ],
        ],
    ],

    'status' => [
        'non_best' => 'เฉพาะคะแนนที่ดีที่สุดของผู้เล่น จะให้ pp',
        'no_pp' => 'ไม่สามารถรับ pp ได้สำหรับคะแนนนี้',
        'processing' => 'คะแนนนี้กำลังถูกคำนวนอยู่ และจะถูกแสดงในไม่ช้า',
        'no_rank' => 'คะแนนนี้ไม่มีอันดับเนื่องจากยังไม่ได้รับการจัดอันดับหรือถูกทำเครื่องหมายสำหรับการลบ',
    ],
];
