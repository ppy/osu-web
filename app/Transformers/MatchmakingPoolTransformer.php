<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Transformers;

use App\Models\MatchmakingPool;

class MatchmakingPoolTransformer extends TransformerAbstract
{
    public function transform(MatchmakingPool $pool): array
    {
        return [
            'active' => $pool->active,
            'id' => $pool->getKey(),
            'inactivity_days' => $pool->inactivity_days,
            'name' => $pool->name,
            'placement_matches' => $pool->placement_matches,
            'ruleset_id' => $pool->ruleset_id,
            'type' => $pool->type,
            'variant_id' => $pool->variant_id,
        ];
    }
}
