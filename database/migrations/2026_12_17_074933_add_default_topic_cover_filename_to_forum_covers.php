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
        Schema::table('forum_forum_covers', function (Blueprint $table) {
            $table->string('default_topic_cover_filename')->nullable()->after('hash');
        });
    }

    public function down(): void
    {
        Schema::table('forum_forum_covers', function (Blueprint $table) {
            $table->dropColumn('default_topic_cover_filename');
        });
    }
};
