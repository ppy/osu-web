// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

import ValueDisplay from 'components/value-display';
import MatchmakingUserStatsJson from 'interfaces/matchmaking-user-stats-json';
import moment from 'moment';
import * as React from 'react';
import { mergeModifiers } from 'utils/css';
import { formatNumber } from 'utils/html';
import { trans } from 'utils/lang';

interface Props {
  stats: MatchmakingUserStatsJson;
}

export default function Rating({ stats }: Props) {
  const provisional = stats.is_rating_provisional;
  const tooltip: string[] = [];

  if (provisional) {
    tooltip.push(`<div>${trans('rankings.matchmaking.provisional')}</div>`);
  }

  if (stats.highest != null) {
    const text = trans('users.show.matchmaking.rating_highest', {
      date: moment(stats.highest?.updated_at).format('ll'),
      rating: stats.highest?.rating,
    });

    tooltip.push(`<div>${text}</div>`);
  }

  return (
    <ValueDisplay
      label={trans('users.show.matchmaking.rating')}
      modifiers={mergeModifiers('rank rank-small', { provisional })}
      value={
        <div
          data-html-title={tooltip.join('<br>')}
          data-tooltip-position='bottom left'
          title=''
        >
          {formatNumber(stats.rating)}
          {provisional ? '*' : ''}
        </div>
      }
    />
  );
}
