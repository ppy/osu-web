<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Libraries\User;

use App\Models\BeatmapDiscussionPost;
use App\Models\BeatmapsetEvent;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class ModdingActivityHeatmap
{
    private const CACHE_DURATION = 6 * 3600;

    private readonly CarbonImmutable $end;
    private readonly CarbonImmutable $start;
    private readonly CarbonImmutable $until;

    public function __construct(private readonly User $user)
    {
        $this->end = CarbonImmutable::now('UTC')->startOfDay();
        $this->start = $this->end->subMonths(7)->startOfWeek(CarbonImmutable::MONDAY);
        $this->until = $this->end->addDay();
    }

    public function calculate(): array
    {
        if ($this->user->isBot()) {
            return [
                'days' => [],
                'end_date' => json_date($this->end),
                'start_date' => json_date($this->start),
            ];
        }

        $userId = $this->user->getKey();

        $posts = $this->countsByDate(
            BeatmapDiscussionPost::where('user_id', $userId)
                ->withoutSystem()
                ->visible()
                ->whereHas(
                    'beatmapDiscussion',
                    fn ($query) => $query
                        ->ofType(['suggestion', 'problem', 'review'])
                        ->whereHas(
                            'visibleBeatmapset',
                            fn ($q) => $q->where('user_id', '<>', $userId),
                        ),
                ),
        );

        $nominations = $this->countsByDate(
            BeatmapsetEvent::where('user_id', $userId)
                ->where('type', BeatmapsetEvent::NOMINATE),
        );

        $ranks = $this->countsByDate(
            BeatmapsetEvent::where('type', BeatmapsetEvent::RANK)
                ->whereHas('beatmapset', fn ($query) => $query->where('user_id', $userId)),
        );

        $daysByDate = [];
        foreach (['nominations' => $nominations, 'posts' => $posts, 'ranks' => $ranks] as $type => $counts) {
            foreach ($counts as $date => $count) {
                $daysByDate[$date] ??= ['date' => $date];
                $daysByDate[$date][$type] = $count;
            }
        }
        ksort($daysByDate);

        return [
            'days' => array_values($daysByDate),
            'end_date' => json_date($this->end),
            'start_date' => json_date($this->start),
        ];
    }

    public function get(): array
    {
        return \Cache::remember(
            "modding_activity_heatmap:{$this->user->getKey()}:".json_date(CarbonImmutable::now('UTC')),
            static::CACHE_DURATION,
            fn () => $this->calculate(),
        );
    }

    private function countsByDate(Builder $query): array
    {
        return $query
            ->where('created_at', '>=', $this->start)
            ->where('created_at', '<', $this->until)
            ->toBase()
            ->selectRaw('DATE(created_at) date, COUNT(*) count')
            ->groupBy('date')
            ->pluck('count', 'date')
            ->all();
    }
}
