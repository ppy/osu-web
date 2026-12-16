<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

namespace App\Models;

class DeletedBeatmapset extends Beatmapset
{
    public $title = '[deleted beatmapset]';

    public function trashed()
    {
        return true;
    }
}
