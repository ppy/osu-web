<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

namespace App\Models;

use App\Libraries\BeatmapsetDiscussion\UserParam;
use Carbon\Carbon;

/**
 * @property Beatmapset $beatmapset
 * @property int $beatmapset_id
 * @property string|null $comment
 * @property \Carbon\Carbon|null $created_at
 * @property int $id
 * @property mixed|null $type
 * @property \Carbon\Carbon|null $updated_at
 * @property User $user
 * @property int|null $user_id
 */
class BeatmapsetEvent extends Model
{
    const NOMINATE = 'nominate';
    const LOVE = 'love';
    const REMOVE_FROM_LOVED = 'remove_from_loved';
    const QUALIFY = 'qualify';
    const DISQUALIFY = 'disqualify';
    const APPROVE = 'approve';
    const RANK = 'rank';

    const KUDOSU_ALLOW = 'kudosu_allow';
    const KUDOSU_DENY = 'kudosu_deny';
    const KUDOSU_GAIN = 'kudosu_gain';
    const KUDOSU_LOST = 'kudosu_lost';
    const KUDOSU_RECALCULATE = 'kudosu_recalculate';

    const ISSUE_RESOLVE = 'issue_resolve';
    const ISSUE_REOPEN = 'issue_reopen';

    const DISCUSSION_LOCK = 'discussion_lock';
    const DISCUSSION_UNLOCK = 'discussion_unlock';

    const DISCUSSION_DELETE = 'discussion_delete';
    const DISCUSSION_RESTORE = 'discussion_restore';

    const DISCUSSION_POST_DELETE = 'discussion_post_delete';
    const DISCUSSION_POST_RESTORE = 'discussion_post_restore';

    const NOMINATION_RESET = 'nomination_reset';
    const NOMINATION_RESET_RECEIVED = 'nomination_reset_received';

    const GENRE_EDIT = 'genre_edit';
    const LANGUAGE_EDIT = 'language_edit';
    const NSFW_TOGGLE = 'nsfw_toggle';
    const OFFSET_EDIT = 'offset_edit';
    const TAGS_EDIT = 'tags_edit';

    const BEATMAP_OWNER_CHANGE = 'beatmap_owner_change';

    const QUALIFICATION_RESET_EVENTS = [
        self::DISQUALIFY,
        self::NOMINATION_RESET,
    ];

    public static function log($type, $user, $object, $extraData = [])
    {
        if ($object instanceof BeatmapDiscussionPost) {
            $discussionPostId = $object->getKey();
            $discussionId = $object->beatmap_discussion_id;
            $beatmapsetId = $object->beatmapDiscussion->beatmapset_id;
        } elseif ($object instanceof BeatmapDiscussion) {
            $discussionId = $object->getKey();
            $beatmapsetId = $object->beatmapset_id;
        } elseif ($object instanceof Beatmapset) {
            $beatmapsetId = $object->getKey();
        }

        return new static([
            'beatmapset_id' => $beatmapsetId,
            'user_id' => isset($user) ? $user->getKey() : null,
            'type' => $type,
            'comment' => [
                'beatmap_discussion_id' => $discussionId ?? null,
                'beatmap_discussion_post_id' => $discussionPostId ?? null,
                ...$extraData,
            ],
        ]);
    }

    public static function search($rawParams = [], array $extraParams = [])
    {
        [$query, $params] = static::searchQueryAndParams($rawParams);

        $searchByUser = present($rawParams['user'] ?? null);

        $extraParams['current_user_id'] ??= null;
        $extraParams['is_kudosu_moderator'] ??= false;
        $extraParams['is_moderator'] ??= false;

        UserParam::apply($query, $rawParams, $extraParams, $params);

        if (present($rawParams['beatmapset_id'] ?? null)) {
            $params['beatmapset_id'] = $rawParams['beatmapset_id'];
            $query->where('beatmapset_id', '=', $params['beatmapset_id']);
        }

        $sortParam = presence(get_string($rawParams['sort'] ?? null));
        if (isset($sortParam)) {
            $sort = explode('_', strtolower($sortParam));

            if (in_array($sort[0] ?? null, ['id'], true)) {
                $sortField = $sort[0];
            }

            if (in_array($sort[1] ?? null, ['asc', 'desc'], true)) {
                $sortOrder = $sort[1];
            }
        }

        $sortField ??= 'id';
        $sortOrder ??= 'desc';

        if ($sortField !== 'id' && $sortOrder !== 'desc') {
            $params['sort'] = "{$sortField}_{$sortOrder}";
        }

        $query->orderBy($sortField, $sortOrder);

        $params['types'] = [];

        if (get_string($rawParams['type'] ?? null) !== null) {
            $params['types'][] = $rawParams['type'];
        }

        if (isset($rawParams['types'])) {
            $params['types'] = array_merge($params['types'], get_arr($rawParams['types'], 'get_string') ?? []);
        }

        if ($searchByUser) {
            $allowedTypes = static::types('public');
            if ($extraParams['is_moderator']) {
                $allowedTypes = array_merge($allowedTypes, static::types('moderation'));
            }
            if ($extraParams['is_kudosu_moderator']) {
                $allowedTypes = array_merge($allowedTypes, static::types('kudosuModeration'));
            }
        } else {
            $allowedTypes = static::types('all');
        }

        $params['types'] = array_intersect($params['types'], $allowedTypes);

        if (empty($params['types'])) {
            if ($searchByUser) {
                $query->whereIn('type', $allowedTypes);
            }
        } else {
            $query->whereIn('type', $params['types']);
        }

        if (isset($rawParams['min_date'])) {
            $timestamp = strtotime($rawParams['min_date']);

            if ($timestamp !== false) {
                $minDate = Carbon::createFromTimestamp($timestamp)->startOfDay();
                $params['min_date'] = json_date($minDate);
                $query->where('created_at', '>=', $minDate);
            }
        }

        if (isset($rawParams['max_date'])) {
            $timestamp = strtotime($rawParams['max_date']);

            if ($timestamp !== false) {
                $maxDate = Carbon::createFromTimestamp($timestamp)->endOfDay();
                $params['max_date'] = json_date($maxDate);
                $query->where('created_at', '<=', $maxDate);
            }
        }

        return ['query' => $query, 'params' => $params];
    }

    /**
     * Currently used for:
     * - generating type filter checkboxes in events index page
     *   - searching by user should limit the allowed types
     * - checking whether or not user id should be visible
     * Order affects how they're displayed.
     */
    public static function types($privilege)
    {
        static $ret;

        if ($ret === null) {
            $ret = [
                'public' => [
                    static::NOMINATE,
                    static::QUALIFY,
                    static::RANK,
                    static::LOVE,
                    static::NOMINATION_RESET,
                    static::NOMINATION_RESET_RECEIVED,
                    static::DISQUALIFY,
                    static::REMOVE_FROM_LOVED,

                    static::KUDOSU_GAIN,
                    static::KUDOSU_LOST,

                    static::GENRE_EDIT,
                    static::LANGUAGE_EDIT,
                    static::NSFW_TOGGLE,
                    static::OFFSET_EDIT,
                    static::TAGS_EDIT,

                    static::ISSUE_RESOLVE,
                    static::ISSUE_REOPEN,

                    static::BEATMAP_OWNER_CHANGE,
                ],
                'kudosuModeration' => [
                    static::KUDOSU_ALLOW,
                    static::KUDOSU_DENY,
                ],
                'moderation' => [
                    static::APPROVE, // not actually used

                    static::KUDOSU_RECALCULATE,

                    static::DISCUSSION_LOCK,
                    static::DISCUSSION_UNLOCK,

                    static::DISCUSSION_DELETE,
                    static::DISCUSSION_RESTORE,

                    static::DISCUSSION_POST_DELETE,
                    static::DISCUSSION_POST_RESTORE,
                ],
            ];
        }

        if ($privilege === 'all' && !isset($ret['all'])) {
            $all = [];

            foreach ($ret as $_priv => $types) {
                $all = array_merge($all, $types);
            }

            $ret['all'] = $all;
        }

        return $ret[$privilege];
    }

    public function beatmapset()
    {
        // FIXME: consistency with BeatmapDiscussion which includes deleted.
        return $this->belongsTo(Beatmapset::class, 'beatmapset_id');
    }

    public function getBeatmapDiscussionIdAttribute()
    {
        return $this->comment['beatmap_discussion_id'] ?? null;
    }

    public function getNominationModesAttribute()
    {
        if ($this->type !== self::NOMINATE) {
            return null;
        }

        return $this->comment['modes'] ?? [];
    }

    public function beatmapDiscussion()
    {
        return $this->belongsTo(BeatmapDiscussion::class, 'beatmap_discussion_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeNominations($query)
    {
        return $query->where('type', self::NOMINATE);
    }

    public function scopeNominationResetReceiveds($query)
    {
        return $query->where('type', self::NOMINATION_RESET_RECEIVED);
    }

    public function scopeNominationResets($query)
    {
        return $query->where('type', self::NOMINATION_RESET);
    }

    public function scopeDisqualifications($query)
    {
        return $query->where('type', self::DISQUALIFY);
    }

    public function scopeDisqualificationAndNominationResetEvents($query)
    {
        return $query->whereIn('type', [self::DISQUALIFY, self::NOMINATION_RESET]);
    }

    public function getCommentAttribute($value)
    {
        $json = json_decode($value ?? '[]', true);

        if ($json !== null) {
            $discussionId = $this->beatmapset_discussion_id;
            if ($discussionId !== null) {
                $json['beatmap_discussion_id'] = $discussionId;
            }
            $value = empty($json) ? null : $json;
        }

        return $value;
    }

    public function setCommentAttribute($value)
    {
        if (is_array($value)) {
            if (array_key_exists('beatmap_discussion_id', $value)) {
                $this->beatmapset_discussion_id = $value['beatmap_discussion_id'];
                unset($value['beatmap_discussion_id']);
            }
            if (!isset($value['beatmap_discussion_post_id'])) {
                unset($value['beatmap_discussion_post_id']);
            }
            $value = empty($value) ? null : json_encode_safe($value);
        }

        $this->attributes['comment'] = $value;
    }
}
