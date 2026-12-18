<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

return [
    'play_more' => '为何不先玩几局 osu! 呢？',
    'require_login' => '请先登录以继续。',
    'require_verification' => '请验证以继续。',
    'restricted' => "账户受限，无法进行该操作。",
    'silenced' => "账户禁言中，无法进行该操作。",
    'unauthorized' => '拒绝访问。',

    'beatmap_discussion' => [
        'destroy' => [
            'is_hype' => '无法撤销推荐。',
            'has_reply' => '无法删除有回复的讨论。',
            'caused_disqualify_or_nomination_reset' => '无法删除导致谱面下架或重置提名的讨论。',
        ],
        'nominate' => [
            'exhausted' => '你今天的提名次数已达上限，请明天再试。',
            'incorrect_state' => '操作出错了，请尝试刷新页面。',
            'owner' => "不能提名自己的谱面。",
            'set_metadata' => '您必须在提名之前设置流派和语言。',
        ],
        'resolve' => [
            'not_owner' => '只有楼主和谱面所有者才能标记为已解决。',
        ],

        'store' => [
            'mapper_note_wrong_user' => '只有谱面作者、提名该谱面的谱面审核成员 (BN)、审核评估团队 (NAT) 成员可以在讨论区发送备注。',
        ],

        'vote' => [
            'bot' => "不能对机器人的讨论投票",
            'limit_exceeded' => '请稍等后再投票',
            'owner' => "不能为自己的讨论投票！",
            'wrong_beatmapset_state' => '只能给待定 (Pending) 谱面的讨论投票。',
        ],
    ],

    'beatmap_discussion_post' => [
        'destroy' => [
            'not_owner' => '你只能删除你自己的帖子。',
            'resolved' => '你不能删除已解决的讨论帖。',
            'system_generated' => '无法删除自动生成的帖子。',
            'caused_disqualify_or_nomination_reset' => '无法删除导致谱面下架或重置提名的帖子。',
        ],

        'edit' => [
            'not_owner' => '只有作者可以编辑。',
            'resolved' => '你不能编辑已解决讨论里的帖子。',
            'system_generated' => '无法编辑自动生成的帖子。',
            'caused_disqualify_or_nomination_reset' => '无法编辑导致谱面下架或重置提名的帖子。',
        ],
    ],

    'beatmapset' => [
        'discussion_locked' => '谱面已上锁，以供讨论。',

        'metadata' => [
            'nominated' => '您不能自行修改已提名谱面的信息。如果您认为其不正确，请联系谱面审核成员 (BN) 或审核评估团队 (NAT) 更改。',
        ],

        'rate' => [
            'owner' => '您不能给您参与制作的谱面评分。',
            'status' => '您不能给当前状态的谱面评分。',
        ],
    ],

    'beatmap_tag' => [
        'store' => [
            'no_score' => '要添加标签，必须先在谱面内留下成绩。',
        ],
    ],

    'chat' => [
        'blocked' => '无法向你已拉黑的用户发消息，或者你已经被对方拉黑了。',
        'friends_only' => '用户拒收了来自陌生人的消息。',
        'moderated' => '该频道现在正在被管制中。',
        'no_access' => '你没有权限访问该频道。',
        'no_announce' => '您没有发布公告的权限。',
        'receive_friends_only' => '此用户可能无法回复你，因为你设置了只接受来自好友的消息。',
        'restricted' => '账户被禁言、受限或封禁期间不能发消息。',
        'silenced' => '账户被禁言、受限或封禁期间不能发消息。',
    ],

    'comment' => [
        'store' => [
            'disabled' => '评论已禁用',
        ],
        'update' => [
            'deleted' => "无法编辑已删除的回复。",
        ],
    ],

    'contest' => [
        'judging_not_active' => '这场竞赛还没有进入打分环节。',
        'voting_over' => '投票已结束，无法修改投票。',

        'entry' => [
            'limit_reached' => '您提交的参赛文件大小超出限制',
            'over' => '感谢参与！提交已经关闭，投票即将开始。',
        ],
    ],

    'forum' => [
        'moderate' => [
            'no_permission' => '没有权限编辑该板块。',
        ],

        'post' => [
            'delete' => [
                'only_last_post' => '只能删除最后一条回复。',
                'locked' => '无法删除已锁定主题的回复。',
                'no_forum_access' => '没有权限进入该板块。',
                'not_owner' => '只有作者能删除此回复。',
            ],

            'edit' => [
                'deleted' => '无法编辑已删除的回复。',
                'locked' => '此回复已被锁定。',
                'no_forum_access' => '没有权限进入该板块。',
                'no_permission' => '没有编辑权限。',
                'not_owner' => '只有作者能编辑此回复。',
                'topic_locked' => '无法编辑被锁定主题的回复。',
            ],

            'store' => [
                'play_more' => '在发帖之前先玩上两局吧！如果你在游戏时遇到问题，请在“Help”或“中文”版块发帖求助。',
                'too_many_help_posts' => "如果你想发更多的帖子，再多玩几局吧！如果你在游戏时仍遇到问题，请发送邮件至 support@ppy.sh", // FIXME: unhardcode email address.
            ],
        ],

        'topic' => [
            'reply' => [
                'double_post' => '请编辑您的最后一条评论，而不是再发一遍。',
                'locked' => '无法回复被锁定的主题。',
                'no_forum_access' => '没有权限进入该板块。',
                'no_permission' => '没有权限，无法回复。',

                'user' => [
                    'require_login' => '回复前请先登录。',
                    'restricted' => "账户处于限制模式，无法回复。",
                    'silenced' => "账户被禁言，无法回复。",
                ],
            ],

            'store' => [
                'no_forum_access' => '没有权限，无法进入该板块。',
                'no_permission' => '没有权限，无法创建新主题。',
                'forum_closed' => '该板块已关闭，无法发表新主题。',
            ],

            'vote' => [
                'no_forum_access' => '没有权限，无法进入该板块。',
                'over' => '投票已结束！',
                'play_more' => '你需要再多玩一会游戏才能在论坛中投票。',
                'voted' => '不允许修改投票。',

                'user' => [
                    'require_login' => '投票前请先登录。',
                    'restricted' => "账户处于限制模式，无法投票。",
                    'silenced' => "账户禁言中，无法投票。",
                ],
            ],

            'watch' => [
                'no_forum_access' => '没有权限，无法进入该板块。',
            ],
        ],

        'topic_cover' => [
            'edit' => [
                'uneditable' => '指定的封面不可用。',
                'not_owner' => '只有楼主可以编辑封面。',
            ],
            'store' => [
                'forum_not_allowed' => '本论坛不接受主题涵盖范围。',
            ],
        ],

        'view' => [
            'admin_only' => '该板块仅限管理员查看。',
        ],
    ],

    'room' => [
        'destroy' => [
            'not_owner' => '只有房主可以关闭它。',
        ],
    ],

    'score' => [
        'pin' => [
            'disabled_type' => "无法置顶这类分数",
            'failed' => "无法置顶未通过的分数。",
            'not_owner' => '只有获得此成绩的玩家才可以置顶它。',
            'too_many' => '已置顶的成绩过多',
        ],
    ],

    'team' => [
        'application' => [
            'store' => [
                'already_member' => "你已经是战队成员了。",
                'already_other_member' => "你已经是其他战队的成员了。",
                'currently_applying' => '你有待处理的加入战队请求。',
                'team_closed' => '这个战队暂不接受任何加入战队请求。',
                'team_full' => "这个战队已满，无法容纳更多成员。",
            ],
        ],
        'part' => [
            'is_leader' => "队长无法离开战队。",
            'not_member' => '不是战队成员。',
        ],
        'store' => [
            'require_supporter_tag' => '只有支持者才能创建战队。',
        ],
    ],

    'user' => [
        'page' => [
            'edit' => [
                'locked' => '个人页面被锁定。',
                'not_owner' => '只能编辑自己的个人页面。',
                'require_supporter_tag' => '需要成为支持者。',
            ],
        ],
        'update_email' => [
            'locked' => '邮箱地址已锁定',
        ],
    ],
];
