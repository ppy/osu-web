// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

import MatchmakingTierBadge from 'components/matchmaking-tier-badge';
import ValueDisplay from 'components/value-display';
import { rulesetIds, rulesetVariantIdToName } from 'interfaces/ruleset';
import { route } from 'laroute';
import { times } from 'lodash';
import { action, computed, makeObservable } from 'mobx';
import { observer } from 'mobx-react';
import moment from 'moment';
import Controller from 'profile-page/controller';
import { ProfilePageMatchmakingStatsJson } from 'profile-page/extra-page-props';
import { getHighestRankStats, tier } from 'profile-page/matchmaking';
import * as React from 'react';
import { classWithModifiers, mergeModifiers } from 'utils/css';
import { fail } from 'utils/fail';
import { formatNumber, formatRank, htmlElementOrNull } from 'utils/html';
import { trans } from 'utils/lang';
import { getInt } from 'utils/math';
import MatchmakingChart from './matchmaking-chart';

interface Props {
  controller: Controller;
}

@observer
export default class Matchmaking extends React.PureComponent<Props> {
  private get allStats() {
    return this.props.controller.state.user.matchmaking_stats;
  }

  private get blankStats(): ProfilePageMatchmakingStatsJson {
    return {
      first_placements: 0,
      is_rating_provisional: true,
      placement_matches_remaining: 0,
      placements_started_at: null,
      plays: 0,
      pool: {
        active: true,
        id: 0,
        inactivity_days: null,
        name: '',
        placement_matches: 0,
        ruleset_id: rulesetIds[this.props.controller.currentMode],
        variant_id: 0,
      },
      pool_id: 0,
      rank: -1,
      rank_percent: 1,
      rating: 0,
      recent_history: [],
      total_points: 0,
      user_id: this.props.controller.state.user.id,
    };
  }

  @computed
  private get stats() {
    const currentPoolId = this.props.controller.state.matchmakingPoolId;
    if (currentPoolId == null) {
      const highestRankStats = getHighestRankStats(this.allStats)
        ?? this.blankStats;

      this.props.controller.state.matchmakingPoolId = highestRankStats.pool_id;

      return highestRankStats;
    } else {
      return this.allStats.find((s) => s.pool_id === currentPoolId)
        ?? this.blankStats;
    }
  }

  constructor(props: Props) {
    super(props);
    makeObservable(this);
  }

  render() {
    const stats = this.stats;

    const provisional = stats.is_rating_provisional;
    const [displayRank, tierData] = provisional
      ? [null, null]
      : [stats.rank, tier(stats)];
    const rankValueStyle = tierData == null
      ? undefined
      : {
        '--colour': `var(--level-tier-${tierData.colour})`,
      } as React.CSSProperties;

    return (
      <div className='profile-detail-stats-card profile-detail-stats-card--matchmaking'>
        <div className='profile-detail-stats-card__top'>
          <div className='profile-detail-stats-card__matchmaking-tier-badge'>
            {tierData == null
              ? provisional && (
                <div className='matchmaking-tier-badge matchmaking-tier-badge--Placeholder' />
              ) : (
                <MatchmakingTierBadge
                  rank={stats.rank}
                  rulesetId={stats.pool.ruleset_id}
                  tier={tierData.title}
                />
              )
            }
          </div>
          <div className='profile-detail-stats-card__title'>
            <div className='profile-detail-stats-card__title-icon'>
              <span className='svg-icon svg-icon--multi' />
            </div>
            <div className='u-relative'>
              {trans('users.show.matchmaking.title')}
              {this.renderVariantSelector()}
            </div>
          </div>
          <div className='profile-detail-stats-card__values profile-detail-stats-card__values--matchmaking-rating'>
            <ValueDisplay
              label={trans('users.show.matchmaking.rank')}
              modifiers='rank'
              value={
                <div
                  className={classWithModifiers('rank-value', tierData?.colour ?? 'base')}
                  style={rankValueStyle}
                >
                  {formatRank(displayRank)}
                </div>
              }
            />
            <div />
            <ValueDisplay
              label={trans('users.show.matchmaking.rating')}
              modifiers={mergeModifiers('rank rank-small', { provisional })}
              value={provisional
                ? <span title={trans('rankings.matchmaking.provisional')}>{formatNumber(stats.rating)}*</span>
                : formatNumber(stats.rating)
              }
            />
            <ValueDisplay
              label={trans('users.show.matchmaking.tier')}
              modifiers='rank rank-small'
              value={tierData?.title ?? '-'}
            />
          </div>
          <div className='profile-detail-stats-card__values profile-detail-stats-card__values--matchmaking-matches'>
            <ValueDisplay
              label={trans('users.show.matchmaking.plays')}
              modifiers='plain'
              value={formatNumber(stats.plays)}
            />
            <ValueDisplay
              label={trans('users.show.matchmaking.wins')}
              modifiers='plain'
              value={formatNumber(stats.first_placements)}
            />
            <ValueDisplay
              label={trans('users.show.matchmaking.losses')}
              modifiers='plain'
              value={formatNumber(stats.plays - stats.first_placements)}
            />
          </div>
        </div>

        <div className='profile-detail-stats-card__middle profile-detail-stats-card__middle--matchmaking-play'>
          {this.renderRecentHistory()}
        </div>

        <div className='profile-detail-stats-card__bottom'>
          {this.renderChart()}
        </div>
      </div>
    );
  }

  @action
  private readonly handleVariantSelectorClick = (e: React.MouseEvent) => {
    const poolId = getInt(htmlElementOrNull(e.currentTarget)?.dataset.poolId ?? '')
      ?? fail('element missing data-pool-id');

    this.props.controller.state.matchmakingPoolId = poolId;
  };

  private renderChart() {
    if (this.stats.recent_history.length === 0) {
      return (
        <div className='profile-detail-stats-card__empty-chart'>
          {trans('users.show.extra.unranked')}
        </div>
      );
    }

    return this.stats.is_rating_provisional
      ? (
        <div className='profile-detail-stats-card__empty-chart'>
          <strong>-</strong>
        </div>
      ) : (
        <div key={this.stats.pool_id} className='profile-detail-stats-card__chart'>
          <MatchmakingChart controller={this.props.controller} poolId={this.stats.pool_id} />
        </div>
      );
  }

  private renderPlacementMatches() {
    const matches = this.stats.recent_history.filter(
      (m) => moment(m.created_at).isSameOrAfter(this.stats.placements_started_at),
    ).reverse();

    return (
      <div className='matchmaking-result'>
        <div className='matchmaking-result__title'>
          {trans('users.show.matchmaking.recent_history_placements', {
            current: this.stats.pool.placement_matches - this.stats.placement_matches_remaining,
            total: this.stats.pool.placement_matches })}
        </div>
        <div className='matchmaking-result__icons'>
          {matches.map((entry) => (
            <a
              key={entry.id}
              className={`js-tooltip-time ${classWithModifiers('matchmaking-result-icon', `result-${entry.result}`)}`}
              href={route('multiplayer.rooms.show', { room: entry.room_id })}
              title={entry.created_at}
            />
          ))}
          {times(this.stats.placement_matches_remaining).map((i) => <div key={i} className='matchmaking-result-icon matchmaking-result-icon--placement' />)}
        </div>
      </div>
    );
  }

  private renderRecentHistory() {
    if (this.stats.is_rating_provisional) {
      if (this.stats.placement_matches_remaining > 0 && this.stats.pool.placement_matches > 0 && this.stats.placements_started_at !== null) {
        return this.renderPlacementMatches();
      }

      return (
        <div className='matchmaking-result matchmaking-result--provisional'>
          <span className='matchmaking-result__provisional-icon'>
            <span className='fas fa-ghost' />
          </span>
          <span>
            {this.stats.plays === 0
              ? trans('users.show.matchmaking.recent_history_empty')
              : trans('users.show.matchmaking.recent_history_provisional')
            }
          </span>
        </div>
      );
    }

    return (
      <div className='matchmaking-result'>
        <div className='matchmaking-result__title'>{trans('users.show.matchmaking.recent_history')}</div>
        <div className='matchmaking-result__icons'>
          {this.stats.recent_history.map((entry) => (
            <a
              key={entry.id}
              className={`js-tooltip-time ${classWithModifiers('matchmaking-result-icon', `result-${entry.result}`)}`}
              href={route('multiplayer.rooms.show', { room: entry.room_id })}
              title={entry.created_at}
            />
          ))}
        </div>
      </div>
    );
  }

  private renderVariantSelector() {
    if (this.stats.pool.ruleset_id !== rulesetIds.mania) return null;

    if (this.allStats.length < 2) return null;

    const availableStats = this.allStats.slice();
    availableStats.sort((a, b) => a.pool.variant_id - b.pool.variant_id);

    return (
      <small className='profile-detail-stats-card__variants'>
        {availableStats.map((s) => (
          <button
            key={s.pool_id}
            className={classWithModifiers(
              'profile-detail-stats-card__variant',
              { active: s.pool_id === this.props.controller.state.matchmakingPoolId },
            )}
            data-pool-id={s.pool_id}
            onClick={this.handleVariantSelectorClick}
            type='button'
          >
            {rulesetVariantIdToName[s.pool.variant_id]}
          </button>
        ))}
      </small>
    );
  }
}
