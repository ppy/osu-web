<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Models;

/**
 * @property int $pool_id
 * @property int|null $rank
 * @property int $rating
 * @property \Carbon\Carbon|null $updated_at
 * @property User $user
 * @property int $user_id
 */
class MatchmakingUserStatsHighest extends Model
{
    public $incrementing = false;

    protected $casts = [
        'updated_at' => 'datetime',
    ];

    protected $primaryKey = ':composite';
    protected $primaryKeys = ['user_id', 'pool_id'];
    protected $table = 'matchmaking_user_stats_highest';
}
