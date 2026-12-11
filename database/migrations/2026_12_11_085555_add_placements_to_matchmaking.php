<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matchmaking_pools', function (Blueprint $table) {
            $table->unsignedTinyInteger('placement_matches')->nullable(false)->default(0);
            $table->unsignedSmallInteger('inactivity_days')->nullable();
        });

        Schema::table('matchmaking_user_stats', function (Blueprint $table) {
            $table->unsignedTinyInteger('placement_matches_remaining')->nullable(false)->default(0);
            $table->timestamp('placements_started_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('matchmaking_pools', function (Blueprint $table) {
            $table->dropColumn('placement_matches');
            $table->dropColumn('inactivity_days');
        });

        Schema::table('matchmaking_user_stats', function (Blueprint $table) {
            $table->dropColumn('placement_matches_remaining');
            $table->dropColumn('placements_started_at');
        });
    }
};
