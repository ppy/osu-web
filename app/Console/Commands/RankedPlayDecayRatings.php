<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RankedPlayDecayRatings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ranked-play:decay-ratings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Applies rating decay to all users in active pools.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::statement('UPDATE matchmaking_user_stats SET elo_data = JSON_SET(elo_data, \'$.approximate_posterior.sig\', LEAST(150, elo_data->\'$.approximate_posterior.sig\' + 1)) WHERE pool_id IN (SELECT id FROM matchmaking_pools WHERE active = 1);');
        DB::statement('UPDATE matchmaking_user_stats mus
                             INNER JOIN matchmaking_pools mp ON mus.pool_id = mp.id
                             SET mus.placement_matches_remaining = mp.placement_matches, mus.placements_started_at = NOW()
                             WHERE mp.active = 1 AND mp.placement_matches > 0 AND mus.placement_matches_remaining = 0 AND mus.placements_started_at IS NULL AND mus.updated_at < CURRENT_DATE() - INTERVAL mp.inactivity_days DAY');
    }
}
