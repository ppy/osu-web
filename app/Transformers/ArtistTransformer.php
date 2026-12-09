<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

namespace App\Transformers;

use App\Models\Artist;

class ArtistTransformer extends TransformerAbstract
{
    public function transform(Artist $artist)
    {
        return [
            'cover_url' => $artist->cover_url,
            'header_url' => $artist->header_url,
            'id' => $artist->getKey(),
            'name' => $artist->name,
        ];
    }
}
