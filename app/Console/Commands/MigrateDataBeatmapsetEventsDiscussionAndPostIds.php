<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\BeatmapsetEvent;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\Console\Helper\ProgressBar;

#[Description('Update beatmapset events to not have null post id in the comment and move discussion id to the table column')]
#[Signature('migrate-data:beatmapset-events-discussion-and-post-ids')]
class MigrateDataBeatmapsetEventsDiscussionAndPostIds extends Command
{
    private ProgressBar $bar;

    private static function migrateEvents(Collection $events): void
    {
        foreach ($events as $event) {
            $event->update(['comment' => $event->comment]);
        }
    }

    public function handle()
    {
        $max = BeatmapsetEvent::max('id') ?? 0;
        $this->bar = $this->output->createProgressBar($max);

        BeatmapsetEvent::withoutTimestamps(fn () => BeatmapsetEvent::chunkById(1000, function ($events) {
            \DB::transaction(fn () => static::migrateEvents($events));
            $this->bar->setProgress($events->last()->getKey());
        }));
        $this->bar->finish();
        $this->info(''); // newline for the bar
    }
}
