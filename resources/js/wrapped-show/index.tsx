// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

import BeatmapsetCover from 'components/beatmapset-cover';
import ClickToCopy from 'components/click-to-copy';
import DifficultyBadge from 'components/difficulty-badge';
import FlagCountry from 'components/flag-country';
import Mod from 'components/mod';
import StringWithComponent from 'components/string-with-component';
import UserAvatar from 'components/user-avatar';
import { rulesetNames } from 'interfaces/ruleset';
import ScoreJson from 'interfaces/score-json';
import UserJson from 'interfaces/user-json';
import { route } from 'laroute';
import { debounce, intersection, upperFirst } from 'lodash';
import { action, autorun, computed, makeObservable, observable, runInAction } from 'mobx';
import { disposeOnUnmount, observer } from 'mobx-react';
import React from 'react';
import { hasGuestOwners } from 'utils/beatmap-helper';
import { getArtist, getTitle } from 'utils/beatmapset-helper';
import { classWithModifiers, Modifiers, urlPresence } from 'utils/css';
import { formatNumber, htmlElementOrNull } from 'utils/html';
import { trans, transArray } from 'utils/lang';
import { mapBy } from 'utils/map';
import { getInt } from 'utils/math';
import { calculateStatisticsFor, modDetails } from 'utils/score-helper';
import { switchNever } from 'utils/switch-never';
import WrappedData, { BeatmapForWrappedJson, FavouriteArtist, FavouriteMapper } from './data';

/* eslint-disable sort-keys */
const pageTypeMapping = {
  summary: 'summary',
  top_plays: 'beatmaps',
  daily_challenge: 'plain',
  favourite_mappers: 'mappers',
  favourite_artists: 'beatmaps',
  mapping: 'plain',
} as const;
/* eslint-enable sort-keys */

type DisplayType = 'beatmaps' | 'mappers' | 'plain' | 'summary';
type PageType = keyof typeof pageTypeMapping;
const listTypes: Set<DisplayType> = new Set(['beatmaps', 'mappers']);

const pageTitles: Record<PageType, string> = {
  daily_challenge: 'Daily challenges',
  favourite_artists: 'Favourite artists',
  favourite_mappers: 'Favourite mappers',
  mapping: 'Beatmapping',
  summary: 'Summary',
  top_plays: 'Top plays',
};

const rankColours = ['#ffe599', '#bab9b8', '#fd9a68'];

function FavouriteMapper(props: { mapper: FavouriteMapper; user?: UserJson }) {
  const value = props.mapper.scores.score_count;
  const unit = value === 1 ? 'play' : 'plays';

  return (
    <a className='wrapped__favourite-mapper' href={route('users.show', { user: props.mapper.mapper_id })}>
      <div className='wrapped__favourite-mapper-avatar'><UserAvatar modifiers='full-circle' user={props.user} /></div>
      <div className='wrapped__summary-list-item-text'>
        <div className='wrapped__summary-list-item-title'>{props.user?.username ?? trans('users.deleted')}</div>
        <div className='wrapped__summary-list-item-value'>{formatNumber(value)} {unit}</div>
      </div>
    </a>
  );
}

function Mappers(props: { beatmap: BeatmapForWrappedJson }) {
  if (props.beatmap.beatmapset == null) return null;

  const translationKey = hasGuestOwners(props.beatmap, props.beatmap.beatmapset)
    ? 'mapped_by_guest'
    : 'mapped_by';

  return (
    <StringWithComponent
      mappings={{
        mapper: (
          <span className={classWithModifiers('wrapped__text', 'difficulty')}>
            {transArray(props.beatmap.owners.map((owner) => owner.username))}
          </span>
        ),
      }}
      pattern={trans(`beatmapsets.show.details.${translationKey}`)}
    />
  );
}

function MostUsedMods({ mods }: { mods: [string, number][] }) {
  return (
    <div className='wrapped-most-mods'>
      {mods.slice(0, 4).map(([mod, count]) => {
        const scoreMod = { acronym: mod };
        const modJson = modDetails(scoreMod);

        return (
          <span
            key={mod}
            className='wrapped-most-mods__item'
            data-tooltip-position='top center'
            title={`${modJson.name} (${formatNumber(count)} times)`}
          >
            <span className='u-contents u-hover-none'>
              <Mod mod={scoreMod} />
            </span>
          </span>
        );
      })}
    </div>
  );
}

function TopPlay(props: { beatmap?: BeatmapForWrappedJson; play: ScoreJson }) {
  const beatmapset = props.beatmap?.beatmapset;
  return (
    <a className={classWithModifiers('wrapped__top-plays', 'summary-beatmap')} href={route('scores.show', { score: props.play.id })}>
      <div className={classWithModifiers('wrapped__list-item', 'summary-beatmap')}
      >
        <BeatmapsetCover
          beatmapset={beatmapset}
          modifiers='full'
          size='card'
        />
      </div>
      <div className='wrapped__summary-list-item-text'>
        <div className='wrapped__summary-list-item-title u-ellipsis-overflow'>
          {beatmapset != null ? getTitle(beatmapset) : trans('beatmapsets.cover.deleted')}
        </div>
        <div className='wrapped__summary-list-item-value'>
          <span className={`fal fa-extra-mode-${rulesetNames[props.play.ruleset_id]}`} />
          <span title={formatNumber(props.play.pp ?? 0)}>
            {formatNumber(Math.round(props.play.pp ?? 0))}pp
          </span>
        </div>
      </div>
    </a>
  );
}

interface WrappedStatProps {
  modifiers?: Modifiers;
  percent?: boolean;
  round?: boolean;
  scoreId?: number;
  skippable?: boolean;
  title: string;
  tooltip?: string;
  value: React.ReactNode;
}

function WrappedStat(props: WrappedStatProps) {
  if ((props.skippable ?? false) && props.value === 0) {
    return null;
  }

  const value = typeof props.value === 'number' && (props.round ?? false)
    ? Math.round(props.value)
    : props.value;

  const text = typeof value !== 'number'
    ? value
    : props.percent ?? false
      ? formatNumber(value, 2, { style: 'percent' })
      : formatNumber(value);

  return (
    <div className={classWithModifiers('wrapped__stat', props.modifiers)}>
      <div className={classWithModifiers('wrapped__stat-title', props.modifiers)}>{props.title}</div>
      <div className={classWithModifiers('wrapped__stat-value', props.modifiers)}>
        <span data-tooltip-position='right center' title={props.tooltip}>
          {props.scoreId == null || props.scoreId === 0
            ? text
            : <a className='wrapped__stat-value-link' href={route('scores.show', { score: props.scoreId })}>{text}</a>
          }
        </span>
      </div>
    </div>
  );
}

function WrappedStatItems(props: { children?: React.ReactNode; modifiers?: Modifiers; title: string }) {
  return (
    <div className={classWithModifiers('wrapped__stat', props.modifiers)}>
      <div className={classWithModifiers('wrapped__stat-title', props.modifiers)}>{props.title}</div>
      <div className={classWithModifiers('wrapped__stat-items', props.modifiers)}>
        {props.children}
      </div>
    </div>
  );
}

@observer
export default class WrappedShow extends React.Component<WrappedData> {
  private readonly artists = mapBy(this.props.related_artists, 'id');
  private readonly availablePages: PageType[];
  @observable private backgroundLoaded = false;
  private backgroundPrevious?: string;
  private readonly beatmaps = mapBy(this.props.related_beatmaps, 'id');
  private readonly ref = React.createRef<HTMLDivElement>();
  @observable private selectedIndex = 0;
  @observable private selectedListIndex = 0;
  private readonly setBackgroundLoadedDebounced = debounce(() => this.setBackgroundLoaded(), 100);
  private readonly user;
  private readonly users = mapBy(this.props.related_users, 'id');

  get currentList() {
    switch (this.selectedPageType) {
      case 'favourite_artists':
      case 'favourite_mappers':
      case 'top_plays':
        return this.props.summary[this.selectedPageType];
    }

    return [];
  }

  get hasList() {
    return listTypes.has(pageTypeMapping[this.selectedPageType]);
  }

  get isSummaryPage() {
    return this.selectedPageType === 'summary';
  }

  get pageTitle() {
    return pageTitles[this.selectedPageType];
  }

  get selectedFavouriteArtist() {
    return this.props.summary.favourite_artists[this.selectedListIndex];
  }

  get selectedFavouriteMapper() {
    return this.props.summary.favourite_mappers[this.selectedListIndex];
  }

  get selectedTopPlay() {
    return this.props.summary.top_plays[this.selectedListIndex];
  }

  get selectedPageType() {
    return this.availablePages[this.selectedIndex];
  }

  @computed
  get userUrl() {
    return route('users.show', { user: this.user.id });
  }

  constructor(props: WrappedData) {
    super(props);

    const user = this.users.get(props.user_id);
    if (user == null) {
      throw new Error('missing user');
    }

    this.user = user;

    const keys = new Set(Object.keys(props.summary));
    // remove some pages if all 0.
    if (Object.values(props.summary.mapping).every((value) => value === 0)) {
      keys.delete('mapping');
    }
    if (Object.values(props.summary.daily_challenge).every((value) => value === 0)) {
      keys.delete('daily_challenge');
    }
    if (props.summary.favourite_artists.length === 0) {
      keys.delete('favourite_artists');
    }
    if (props.summary.favourite_mappers.length === 0) {
      keys.delete('favourite_mappers');
    }
    if (props.summary.top_plays.length === 0) {
      keys.delete('top_plays');
    }


    this.availablePages = [
      'summary',
      ...intersection(Object.keys(pageTypeMapping), [...keys.values()]) as PageType[],
    ];

    document.addEventListener('keydown', this.handleKeyDown);

    makeObservable(this);

    disposeOnUnmount(
      this,
      autorun(() => this.setBackgroundLoading(this.backgroundForPage(this.selectedPageType).replace('/covers/cover', '/covers/fullsize'))),
    );
  }

  componentWillUnmount() {
    document.removeEventListener('keydown', this.handleKeyDown);
  }

  render() {
    const url= this.backgroundForPage(this.selectedPageType);

    return (
      <div className={classWithModifiers('wrapped', this.selectedPageType)}>
        <div
          ref={this.ref}
          className='wrapped__container'
        >
          {/* gradient separated from content background so it's not effected by the padding, etc */}
          <div className={classWithModifiers('wrapped__background')} />
          <img
            className={classWithModifiers('wrapped__background', { loaded: this.backgroundLoaded })}
            onLoad={this.handleBackgroundLoad}
            // quick and dirty replace, 2x also ended up being necessary
            src={url.replace('/covers/cover', '/covers/fullsize')}
          />
          <div className='wrapped__background wrapped__background--gradient' />
          {this.renderHeader()}
          {this.renderHeaderSummaryMobile()}

          <div className={classWithModifiers('wrapped__page-mark', { summary: this.isSummaryPage })}>
            <span className='wrapped__page-number'>{this.selectedIndex}</span>
            <span className='wrapped__page-title'>{this.pageTitle}</span>
          </div>

          <div className={classWithModifiers('wrapped__content', pageTypeMapping[this.selectedPageType])}>
            {this.renderPage()}
          </div>
        </div>
        <div className='wrapped__switcher'>
          {this.availablePages.map((page, index) => this.renderSwitcher(page, index))}

          <ClickToCopy
            className={classWithModifiers('wrapped__switcher-item', 'share-link')}
            label={<><span className="fas fa-link" /><span className='wrapped__share-label'> Share</span></>}
            tooltipPosition='top center'
            value={this.props.share_link}
          />
        </div>
      </div>
    );
  }

  private backgroundForPage(page: PageType, index?: number) {
    switch (page) {
      case 'daily_challenge':
        return this.fallbackBackground(1);
      case 'mapping':
        return this.fallbackBackground(2);
      case 'favourite_artists': {
        const item = index == null
          ? this.selectedFavouriteArtist
          : this.props.summary.favourite_artists[index];

        let ret: string | undefined;

        if (item != null) {
          const artist = item.artist.id == null
            ? undefined
            : this.artists.get(item.artist.id);

          ret = artist?.header_url
            ?? this.beatmaps.get(item.scores.score_best_beatmap_id)?.beatmapset?.covers.cover;
        }
        return ret ?? this.fallbackBackground(3);
      }
      case 'favourite_mappers': {
        const user = index == null
          ? this.users.get(this.selectedFavouriteMapper.mapper_id)
          : this.users.get(this.props.summary.favourite_mappers[index]?.mapper_id);
        return user?.cover?.url ?? this.fallbackBackground(4);
      }
      case 'summary':
        return this.user.cover?.url ?? this.fallbackBackground(5);
      case 'top_plays': {
        const beatmap = index == null
          ? this.beatmaps.get(this.selectedTopPlay.beatmap_id)
          : this.beatmaps.get(this.props.summary.top_plays[index]?.beatmap_id);
        return beatmap?.beatmapset?.covers.cover ?? this.fallbackBackground(0);
      }
    }

    return this.fallbackBackground();
  }

  private backgroundForSwitcher(page: PageType, index?: number) {
    switch (page) {
      case 'favourite_mappers': {
        const user = index == null
          ? this.users.get(this.selectedFavouriteMapper.mapper_id)
          : this.users.get(this.props.summary.favourite_mappers[index]?.mapper_id);
        return user?.avatar_url ?? '/images/layout/avatar-guest@2x.png';
      }
      case 'summary':
        return this.user.avatar_url;
      default:
        return this.backgroundForPage(page, index);
    }
  }

  private fallbackBackground(offset?: number) {
    return `/images/backgrounds/placeholders/${(this.user.id + (offset ?? 0)) % 6}.jpg`;
  }

  private getPlaysOnValue() {
    const lazer = this.props.summary.scores.plays_lazer ?? 0;
    const legacy = this.props.summary.scores.plays_legacy ?? 0;

    if (lazer === legacy) {
      return 'lazer and stable';
    }

    const total = Math.max(lazer + legacy, 1);
    const [client, count] = lazer > legacy
      ? ['lazer', lazer]
      : ['stable', legacy];

    return (
      <span title={formatNumber(count / total, 2, { style: 'percent' })}>
        {client}
      </span>
    );
  }

  @action
  private readonly handleBackgroundLoad = (e: React.SyntheticEvent<HTMLImageElement>) => {
    this.backgroundPrevious = e.currentTarget.src;
    this.setBackgroundLoadedDebounced();
  };

  // @action doesn't work for some reason?
  private readonly handleKeyDown = (e: KeyboardEvent) => runInAction(() => {
    switch (e.key) {
      case 'ArrowDown':
      case 'ArrowRight':
        if (this.hasList && this.currentList.length > 0) {
          if (this.selectedListIndex < this.currentList.length - 1) {
            e.preventDefault();
            this.selectedListIndex++;
            this.scrollSelectedListElementIntoView();
            return;
          }
        }

        if (this.selectedIndex < this.availablePages.length - 1) {
          e.preventDefault();
          this.selectedIndex++;
          this.selectedListIndex = 0;
          window.scrollTo(0, 0);
        }
        return;
      case 'ArrowLeft':
      case 'ArrowUp':
        if (this.hasList && this.currentList.length > 0) {
          if (this.selectedListIndex > 0) {
            e.preventDefault();
            this.selectedListIndex--;
            this.scrollSelectedListElementIntoView();
            return;
          }
        }

        if (this.selectedIndex > 0) {
          e.preventDefault();
          this.selectedIndex--;
          this.selectedListIndex = this.currentList.length - 1;
          window.scrollTo(0, 0);
        }
        return;
    }
  });

  @action
  private readonly handleSelectListItem = (e: React.MouseEvent<HTMLElement>) => {
    const element = htmlElementOrNull(e.currentTarget);
    if (element == null) return;

    const index = getInt(element.dataset.index);
    if (index == null) return;

    if (index >= 0 && index < this.currentList.length) {
      e.preventDefault();
      this.selectedListIndex = index;
      this.scrollSelectedListElementIntoView(element);
    }
  };

  @action
  private readonly handleSwitcherOnClick = (e: React.MouseEvent<HTMLElement> | React.TouchEvent<HTMLElement>) => {
    const element = htmlElementOrNull(e.currentTarget);
    if (element == null) return;

    const index = getInt(element.dataset.index);
    if (index == null) return;

    if (index >= 0 && index < this.availablePages.length) {
      this.selectedIndex = index;
      this.selectedListIndex = 0;
      window.scrollTo(0, 0);
    }
  };

  private renderDailyChallenge() {
    return (
      <div className='wrapped__stats'>
        <WrappedStat modifiers='fancy' title='Cleared' value={this.props.summary.daily_challenge.cleared} />
        <WrappedStat modifiers='fancy' title='Top 10% Placements' value={this.props.summary.daily_challenge.top_10p} />
        <WrappedStat modifiers='fancy' title='Top 50% Placements' value={this.props.summary.daily_challenge.top_50p} />
        <WrappedStat modifiers='fancy' title='Longest Streak' value={this.props.summary.daily_challenge.highest_streak} />
      </div>
    );
  }

  private readonly renderFavouriteArtistListItem = (item: FavouriteArtist, index: number) => {
    const artist = item.artist.id == null
      ? undefined
      : this.artists.get(item.artist.id);

    return (
      <div
        key={index}
        className={classWithModifiers(
          'wrapped__list-item',
          ['beatmap', 'link'],
          { selected: this.selectedListIndex === index },
        )}
        data-index={index}
        onClick={this.handleSelectListItem}
      >
        {artist == null
          ? <BeatmapsetCover
            beatmapset={this.beatmaps.get(item.scores.score_best_beatmap_id)?.beatmapset}
            modifiers='full'
            size='card'
          />
          : <UserAvatar modifiers='wrapped' user={{ avatar_url: artist.cover_url }} />
        }
      </div>
    );
  };

  private renderFavouriteArtists() {
    const selectedItem = this.selectedFavouriteArtist;
    const selectedBeatmap = this.beatmaps.get(selectedItem.scores.score_best_beatmap_id);
    const selectedArtist = selectedItem.artist.id == null
      ? undefined
      : this.artists.get(selectedItem.artist.id);

    const selectedLink = selectedArtist == null
      ? route('beatmaps.show', { beatmap: selectedItem.scores.score_best_beatmap_id })
      : route('artists.show', { artist: selectedArtist.id });

    return (
      <>
        <div className='wrapped__list-container'>
          <div className={classWithModifiers('wrapped__list', 'beatmap')}>
            {this.props.summary.favourite_artists.map(this.renderFavouriteArtistListItem)}
          </div>
        </div>
        {selectedBeatmap != null && (
          <div className='wrapped__list-details'>
            {this.renderListDetailsTitle(
              <a className={classWithModifiers('wrapped__text', 'container')} href={selectedLink}>
                <div className={classWithModifiers('wrapped__text')}>
                  {selectedItem.artist.name}
                  {selectedArtist != null && (
                    <span className='beatmapset-badge beatmapset-badge--featured_artist'>
                      {trans('beatmapsets.featured_artist_badge.label')}
                    </span>
                  )}
                </div>
              </a>,
              'centred',
            )}
            <div className='wrapped__stats wrapped__stats--dense'>
              <WrappedStat title='Plays' value={selectedItem.scores.score_count} />
              <WrappedStat
                round
                scoreId={selectedItem.scores.pp_best_score_id}
                title='Best pp'
                tooltip={formatNumber(selectedItem.scores.pp_best)}
                value={selectedItem.scores.pp_best}
              />
              <WrappedStat
                scoreId={selectedItem.scores.score_best_score_id}
                title='Best score'
                value={selectedItem.scores.score_best}
              />
              <WrappedStat
                round
                title='Average pp'
                tooltip={formatNumber(selectedItem.scores.pp_avg)}
                value={selectedItem.scores.pp_avg}
              />
              <WrappedStat round title='Average score' value={selectedItem.scores.score_avg} />
            </div>
          </div>
        )}
      </>
    );
  }

  private renderFavouriteMappers() {
    const selectedItem = this.selectedFavouriteMapper;
    const mapper = this.users.get(selectedItem.mapper_id);

    return (
      <>
        <div className='wrapped__list-container'>
          <div className='wrapped__list'>
            {this.props.summary.favourite_mappers.map((item, index) => (
              <div
                key={item.mapper_id}
                className={classWithModifiers('wrapped__list-item', 'link', { selected: this.selectedListIndex === index })}
                data-index={index}
                onClick={this.handleSelectListItem}
              >
                <UserAvatar modifiers='wrapped' user={this.users.get(item.mapper_id)} />
              </div>
            ))}
          </div>
        </div>
        <div className='wrapped__list-details'>
          {this.renderListDetailsTitle(
            <a className={classWithModifiers('wrapped__text', 'container')} href={route('users.show', { user: mapper?.id })}>
              <div className={classWithModifiers('wrapped__text')}>{mapper?.username}</div>
            </a>,
            'centred',
          )}
          <div className='wrapped__stats wrapped__stats--dense'>
            <WrappedStat title='Plays' value={selectedItem.scores.score_count} />
            <WrappedStat
              round
              scoreId={selectedItem.scores.pp_best_score_id}
              title='Best pp'
              tooltip={formatNumber(selectedItem.scores.pp_best)}
              value={selectedItem.scores.pp_best}
            />
            <WrappedStat
              scoreId={selectedItem.scores.score_best_score_id}
              title='Best score'
              value={selectedItem.scores.score_best}
            />
            <WrappedStat
              round
              title='Average pp'
              tooltip={formatNumber(selectedItem.scores.pp_avg)}
              value={selectedItem.scores.pp_avg}
            />
            <WrappedStat round title='Average score' value={selectedItem.scores.score_avg} />
          </div>
        </div>
      </>
    );
  }

  private renderHeader() {
    const summary = this.selectedPageType === 'summary';
    return (
      <div className={classWithModifiers('wrapped__header', { summary })}>
        <div className='wrapped__user'>
          <a
            className='wrapped__header-logo'
            href={route('home')}
          />
          <a
            className='wrapped__user-avatar'
            href={this.userUrl}
            style={{ backgroundImage: urlPresence(this.user.avatar_url) }}
          />
          {this.isSummaryPage && (
            <span className='wrapped__user-flag'>
              <FlagCountry country={this.user.country} modifiers='flat large' />
            </span>
          )}
          <a
            className={classWithModifiers('wrapped__username', { summary })}
            href={this.userUrl}
          >
            {this.user.username}
          </a>
        </div>
        <img className='wrapped__logo' src='/images/wrapped/logo.svg' />
      </div>
    );
  }

  // version of the header just for mobile because it just has to be different
  private renderHeaderSummaryMobile() {
    if (this.selectedPageType !== 'summary') return null;

    return (
      <>
        <div className={classWithModifiers('wrapped__header', 'summary-mobile')}>
          <div className={classWithModifiers('wrapped__user', 'summary-mobile')}>
            <a
              className='wrapped__header-logo'
              href={route('home')}
            />
            <a
              className='wrapped__user-avatar'
              href={this.userUrl}
              style={{ backgroundImage: urlPresence(this.user.avatar_url) }}
            />
            <a
              className={classWithModifiers('wrapped__username', 'summary-mobile')}
              href={this.userUrl}
            >
              {this.user.username}
            </a>
          </div>
          <img className='wrapped__summary-logo' src='/images/wrapped/wrapped-summary-logo.svg' />
        </div>
      </>
    );
  }

  private renderListDetailsTitle(content: React.ReactNode, modifiers?: Modifiers) {
    return (
      <div className={classWithModifiers('wrapped__list-details-title', modifiers)}>
        <div
          className='wrapped__rank'
          style={{ '--rank-colour': rankColours[this.selectedListIndex] ?? '' } as React.CSSProperties}
        >
          {`#${this.selectedListIndex + 1}`}
        </div>
        {content}
      </div>
    );
  }

  private renderMapping() {
    const mapping = this.props.summary.mapping;

    return (
      <div className='wrapped__stats'>
        <WrappedStat modifiers='fancy' skippable title='Ranked' value={mapping.ranked} />
        <WrappedStat modifiers='fancy' skippable title='Nominated' value={mapping.nominations} />
        <WrappedStat modifiers='fancy' skippable title='Loved' value={mapping.loved} />
        <WrappedStat modifiers='fancy' skippable title='Created' value={mapping.created} />
        <WrappedStat modifiers='fancy' skippable title='Guest difficulties' value={mapping.guest} />
        <WrappedStat modifiers='fancy' skippable title='Kudosu received' value={mapping.kudosu} />
        <WrappedStat modifiers='fancy' skippable title='Discussions' value={mapping.discussions} />
      </div>
    );
  }

  private renderPage() {
    switch (this.selectedPageType) {
      case 'daily_challenge':
        return this.renderDailyChallenge();
      case 'favourite_artists':
        return this.renderFavouriteArtists();
      case 'favourite_mappers':
        return this.renderFavouriteMappers();
      case 'mapping':
        return this.renderMapping();
      case 'summary':
        return this.renderSummary();
      case 'top_plays':
        return this.renderTopPlays();
      default:
        switchNever(this.selectedPageType);
        return <></>;
    }
  }

  private renderSummary() {
    const summary = this.props.summary;
    const playcountPercentile = summary.scores.playcount.top_percent;
    const playcountPercentilePrecision = playcountPercentile < 0.01 ? 2 : 0;

    return (
      <>
        <div className='wrapped__top-stats'>
          <WrappedStat
            modifiers='fancy'
            title='Dedication level'
            tooltip='This is the percentile of how much you played relative to all other active users'
            value={`top ${formatNumber(playcountPercentile, playcountPercentilePrecision, { style: 'percent' })}`}
          />
          <WrappedStat modifiers='fancy' title='Total playcount' value={summary.scores.playcount.playcount} />
          <WrappedStat modifiers='fancy' percent title='Average accuracy' value={summary.scores.acc} />
          <WrappedStat
            modifiers='fancy'
            scoreId={summary.scores.score_score_id}
            title='Highest score'
            value={summary.scores.score}
          />
          <WrappedStat
            modifiers='fancy'
            scoreId={summary.scores.combo_score_id}
            title='Highest combo'
            value={summary.scores.combo}
          />
          <WrappedStat
            modifiers='fancy'
            round
            scoreId={summary.scores.pp_score_id}
            title='Highest pp'
            tooltip={formatNumber(summary.scores.pp)}
            value={summary.scores.pp}
          />
          <WrappedStat modifiers='fancy' title='Medals collected' value={summary.medals} />
          <WrappedStat modifiers='fancy' skippable title='Replays watched by others' value={summary.replays} />
          <WrappedStat modifiers='fancy' skippable title='Daily challenge streak' value={summary.daily_challenge.highest_streak} />
          {(this.props.summary.scores.plays_lazer > 0 || this.props.summary.scores.plays_legacy > 0) &&
            <WrappedStat
              modifiers='fancy'
              title='Plays mostly on'
              value={this.getPlaysOnValue()}
            />
          }
          {this.props.summary.scores.mods.length > 0 &&
            <WrappedStat
              modifiers='fancy'
              title='Most used mods'
              value={<MostUsedMods mods={this.props.summary.scores.mods} />}
            />
          }
        </div>
        <div className='wrapped__bottom-stats'>
          <WrappedStatItems modifiers='fancy summary' title='Your favourite mappers'>
            {summary.favourite_mappers.map((value) =>
              <FavouriteMapper key={value.mapper_id} mapper={value} user={this.users.get(value.mapper_id)} />,
            )}
          </WrappedStatItems>
          <WrappedStatItems modifiers='fancy summary' title='Your top plays'>
            {summary.top_plays.map((value) => <TopPlay key={value.id} beatmap={this.beatmaps.get(value.beatmap_id)} play={value} />)}
          </WrappedStatItems>
        </div>
      </>
    );
  }

  private renderSwitcher(page: PageType, index: number) {
    return (
      <div
        key={index}
        className={classWithModifiers('wrapped__switcher-item', { active: index === this.selectedIndex })}
        data-index={index}
        onClick={this.handleSwitcherOnClick}
        onTouchEnd={this.handleSwitcherOnClick}
        style={{
          '--bg': urlPresence(this.backgroundForSwitcher(page, 0)),
        } as React.CSSProperties}
        title={pageTitles[page]}
      />
    );
  }

  private renderTopPlays() {
    const selectedItem = this.selectedTopPlay;
    const selectedBeatmap = this.beatmaps.get(selectedItem.beatmap_id);
    const artist = selectedBeatmap?.beatmapset != null ? getArtist(selectedBeatmap.beatmapset) : '';
    const title = selectedBeatmap?.beatmapset != null ? getTitle(selectedBeatmap.beatmapset) : trans('beatmapsets.cover.deleted');

    return (
      <>
        <div className='wrapped__list-container'>
          <div className={classWithModifiers('wrapped__list', 'beatmap')}>
            {this.props.summary.top_plays.map((play, index) => (
              <div
                key={play.id}
                className={classWithModifiers(
                  'wrapped__list-item',
                  ['beatmap', 'link'],
                  { selected: this.selectedListIndex === index },
                )}
                data-index={index}
                onClick={this.handleSelectListItem}
              >
                <BeatmapsetCover
                  beatmapset={this.beatmaps.get(play.beatmap_id)?.beatmapset}
                  modifiers='full'
                  size='card'
                />
              </div>
            ))}
          </div>
        </div>
        {selectedBeatmap != null && (
          <div className='wrapped__list-details'>
            {this.renderListDetailsTitle(
              <a className={classWithModifiers('wrapped__text', 'container')} href={route('scores.show', { score: selectedItem.id })}>
                <div className={classWithModifiers('wrapped__text', 'top')}>
                  {title}
                  <span className={classWithModifiers('wrapped__text', 'artist')}>
                    {` ${trans('beatmapsets.show.details.by_artist', { artist })}`}
                  </span>
                </div>
                <div className={classWithModifiers('wrapped__text', ['beatmap-line', 'bottom'])}>
                  <span className={`fal fa-extra-mode-${rulesetNames[selectedItem.ruleset_id]}`} />
                  <span className='wrapped__difficulty-badge'>
                    <DifficultyBadge rating={selectedBeatmap.difficulty_rating} />
                  </span>
                  <span>
                    <span className={classWithModifiers('wrapped__text', 'difficulty')}>{selectedBeatmap.version}</span>
                    {' '}
                    <Mappers beatmap={selectedBeatmap} />
                  </span>
                </div>
              </a>,
            )}
            <div className='wrapped__stats wrapped__stats--dense'>
              <WrappedStat round title='pp' tooltip={formatNumber(selectedItem.pp ?? 0)} value={selectedItem.pp} />
              <WrappedStat
                title='Rank'
                value={
                  <div className='wrapped__stat-value-icon'>
                    <div className={classWithModifiers('score-rank', selectedItem.rank)} />
                  </div>
                }
              />
              <WrappedStat title='Score' value={selectedItem.total_score} />
              <WrappedStat percent title='Accuracy' value={selectedItem.accuracy} />
              <WrappedStat title='Max Combo' value={selectedItem.max_combo} />
              {calculateStatisticsFor(selectedItem, 'leaderboard').map((attr) => (
                <WrappedStat
                  key={attr.label.short}
                  title={upperFirst(attr.label.short)}
                  value={attr.value}
                />
              ))}
              <WrappedStat
                title='Mods'
                value={
                  <div className='wrapped__stat-value-icon'>
                    {selectedItem.mods.map((mod) => <Mod key={mod.acronym} mod={mod} />)}
                  </div>
                }
              />
            </div>
          </div>
        )}
      </>
    );
  }

  // boxing the primitive for observe is annoying so just use querySelector.
  private scrollSelectedListElementIntoView(element?: HTMLElement) {
    (element ?? document.querySelector('.wrapped__list-item--selected'))?.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
  }

  @action
  private setBackgroundLoaded() {
    this.backgroundLoaded = true;
  }

  @action
  private setBackgroundLoading(url: string) {
    if (url === this.backgroundPrevious) return;

    this.backgroundLoaded = false;
  }
}
