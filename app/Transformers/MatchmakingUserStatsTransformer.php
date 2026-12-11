<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Transformers;

use App\Models\MatchmakingUserStats;
use League\Fractal\Resource\ResourceInterface;

class MatchmakingUserStatsTransformer extends TransformerAbstract
{
    protected array $availableIncludes = [
        'pool',
        'recent_history',
    ];

    public function transform(MatchmakingUserStats $stats): array
    {
        $rank = $stats->getRank();

        return [
            'first_placements' => $stats->first_placements,
            'is_rating_provisional' => $stats->isRatingProvisional(),
            'placement_matches_remaining' => $stats->placement_matches_remaining,
            'placements_started_at' => $stats->getJsonTime('placements_started_at'),
            'plays' => $stats->plays,
            'pool_id' => $stats->pool_id,
            'rank' => $rank,
            'rank_percent' => $stats->getRankPercent($rank),
            'rating' => $stats->rating,
            'total_points' => $stats->total_points,
            'user_id' => $stats->user_id,
        ];
    }

    public function includePool(MatchmakingUserStats $stats): ResourceInterface
    {
        return $this->item($stats->pool, new MatchmakingPoolTransformer());
    }

    public function includeRecentHistory(MatchmakingUserStats $stats): ResourceInterface
    {
        if ($stats->pool?->active !== true) {
            return $this->primitive([]);
        }

        $entries = $stats->history()->orderByDesc('id')->limit(10)->get();

        return $this->collection($entries, new MatchmakingUserEloHistoryTransformer());
    }
}
