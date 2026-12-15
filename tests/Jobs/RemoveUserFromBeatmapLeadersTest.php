<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace Tests\Jobs;

use App\Jobs\RemoveUserFromBeatmapLeaders;
use App\Libraries\Search\ScoreSearch;
use App\Models\Beatmap;
use App\Models\BeatmapLeader;
use App\Models\Beatmapset;
use App\Models\Country;
use App\Models\Event;
use App\Models\Genre;
use App\Models\Language;
use App\Models\Solo\Score;
use App\Models\User;
use App\Models\UserGroup;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('RequiresScoreIndexer')]
class RemoveUserFromBeatmapLeadersTest extends TestCase
{
    protected $connectionsToTransact = [];

    public function testHandle(): void
    {
        $beatmap = Beatmap::factory()->ranked()->create();
        $baseParams = [
            'beatmap_id' => $beatmap->getKey(),
            'ruleset_id' => $beatmap->playmode,
        ];
        $restrictedUser = User::factory()->create();
        // score without replacement leader
        Score::factory()->create([
            'user_id' => $restrictedUser,
            'preserve' => true,
            'total_score' => 1000,
        ]);
        // score with replacement leader
        Score::factory()->create([
            ...$baseParams,
            'user_id' => $restrictedUser,
            'preserve' => true,
            'total_score' => 1000,
        ]);
        $otherScore = Score::factory()->create([
            ...$baseParams,
            'preserve' => true,
            'total_score' => 100,
        ]);

        static::reindexScores();

        $lostRankEvent = Event::generate('rankLost', [
            'beatmap' => $beatmap,
            'ruleset' => $beatmap->mode,
            'user' => $otherScore->user,
            'legacy_score_event' => false,
        ]);

        \Artisan::call('beatmap-leaders:refresh', ['--no-interaction' => true]);

        $this->assertSame([$restrictedUser->getKey()], BeatmapLeader::distinct()->pluck('user_id')->all());

        new RemoveUserFromBeatmapLeaders($restrictedUser->getKey())->handle();

        $this->assertSame($otherScore->user_id, BeatmapLeader::firstWhere($baseParams)->user_id);
        $this->assertSame(1, BeatmapLeader::count());
        $this->assertNull($lostRankEvent->fresh());
    }

    #[\Override]
    protected function setUp(): void
    {
        $this->beforeApplicationDestroyed(function () {
            static::withDbAccess(function () {
                Beatmap::truncate();
                BeatmapLeader::truncate();
                Beatmapset::truncate();
                Country::truncate();
                Event::truncate();
                Genre::truncate();
                Language::truncate();
                Score::truncate();
                User::truncate();
                UserGroup::truncate();
                new ScoreSearch()->deleteAll();
            });
        });

        parent::setUp();
    }
}
