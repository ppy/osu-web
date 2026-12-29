<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Transformers;

use App\Models\MatchmakingUserStatsHighest;

class MatchmakingUserStatsHighestTransformer extends TransformerAbstract
{
    public function transform(MatchmakingUserStatsHighest $statsHighest): array
    {
        return [
            'rank' => $statsHighest->rank,
            'rating' => $statsHighest->rating,
            'updated_at' => $statsHighest->getJsonTime('updated_at'),
        ];
    }
}
