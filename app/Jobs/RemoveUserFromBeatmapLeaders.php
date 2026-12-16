<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Jobs;

use App\Models\BeatmapLeader;
use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class RemoveUserFromBeatmapLeaders implements ShouldQueue
{
    use Queueable;

    public function __construct(private int $userId)
    {
    }

    public function handle(): void
    {
        BeatmapLeader::where('user_id', $this->userId)->chunkById(100, function ($leaders) {
            foreach ($leaders as $leader) {
                $newLeader = BeatmapLeader::sync($leader->beatmap_id, $leader->ruleset_id, $leader->user_id);

                if ($newLeader !== null) {
                    Event::where([
                        'beatmap_id' => $leader->beatmap_id,
                        'user_id' => $newLeader->user_id,
                        'legacy_score_event' => false,
                    ])->where('text_clean', 'LIKE', '% has lost first place on %')
                    ->orderByDesc('event_id')
                    ->limit(1)
                    ->delete();
                }
            }
        });
    }
}
