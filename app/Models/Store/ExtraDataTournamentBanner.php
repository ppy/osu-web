<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Models\Store;

use App\Models\Country;
use JsonSerializable;

class ExtraDataTournamentBanner extends ExtraDataBase implements JsonSerializable
{
    const TYPE = 'tournament-banner';

    public string $countryAcronym;
    public int $tournamentId;

    public static function fromOrderItemParams(array $orderItemParams, Product $product)
    {
        $params = get_params($orderItemParams, 'extra_data', [
            'tournament_id:int',
        ]);

        // much dodgy. wow.
        $matches = [];
        preg_match('/.+\((?<country>.+)\)$/', $product->name, $matches);
        $params['cc'] = Country::where('name', $matches['country'])->first()->acronym;

        return new static($params);
    }

    public function __construct(array $data)
    {
        $this->tournamentId = get_int($data['tournament_id']);
        $this->countryAcronym = $data['cc'];
    }

    public function jsonSerialize(): array
    {
        return array_merge(parent::jsonSerialize(), [
            'cc' => $this->countryAcronym,
            'tournament_id' => $this->tournamentId,
        ]);
    }
}
