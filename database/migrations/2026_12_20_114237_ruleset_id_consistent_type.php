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
            $table->unsignedSmallInteger('ruleset_id')->change();
        });
        Schema::table('solo_score_tokens', function (Blueprint $table) {
            $table->unsignedSmallInteger('ruleset_id')->change();
        });
        Schema::table('teams', function (Blueprint $table) {
            $table->unsignedSmallInteger('default_ruleset_id')->change();
        });
    }

    public function down(): void
    {
        Schema::table('matchmaking_pools', function (Blueprint $table) {
            $table->smallInteger('ruleset_id')->change();
        });
        Schema::table('solo_score_tokens', function (Blueprint $table) {
            $table->smallInteger('ruleset_id')->change();
        });
        Schema::table('teams', function (Blueprint $table) {
            $table->smallInteger('default_ruleset_id')->change();
        });

    }
};
