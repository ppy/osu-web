// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

import ArtistJson from 'interfaces/artist-json';
import BeatmapJson from 'interfaces/beatmap-json';
import ScoreJson from 'interfaces/score-json';
import UserJson from 'interfaces/user-json';
import WithBeatmapOwners from 'interfaces/with-beatmap-owners';

export type BeatmapForWrappedJson = WithBeatmapOwners<BeatmapJson> & Required<Pick<BeatmapJson, 'beatmapset'>>;

export default interface WrappedData {
  related_artists: ArtistJson[];
  related_beatmaps: BeatmapForWrappedJson[];
  related_users: UserJson[];
  share_link: string;
  summary: Summary;
  user_id: number;
}

export interface DailyChallenge {
  cleared: number;
  highest_streak: number;
  top_10p: number;
  top_50p: number;
}

interface HighScoresSummary {
  pp_avg: number;
  pp_best: number;
  pp_best_score_id: number;
  score_avg: number;
  score_best: number;
  score_best_beatmap_id: number;
  score_best_score_id: number;
  score_count: number;
}

export interface FavouriteArtist {
  artist: {
    id: null | number;
    name: string;
  };
  scores: HighScoresSummary;
}

export interface FavouriteMapper {
  mapper_id: number;
  scores: HighScoresSummary;
}

export interface Mapping {
  created: number;
  discussions: number;
  guest: number;
  kudosu: number;
  loved: number;
  nominations: number;
  ranked: number;
}

export interface Scores {
  acc: number;
  combo: number;
  combo_score_id: number;
  mods?: [string, number][]; // 2026
  playcount: {
    playcount: number;
    pos: number;
    top_percent: number;
  };
  plays_lazer?: number; // 2026
  plays_legacy?: number; // 2026
  pp: number;
  pp_score_id: number;
  score: number;
  score_score_id: number;
}

interface Summary {
  daily_challenge: DailyChallenge;
  favourite_artists: FavouriteArtist[];
  favourite_mappers: FavouriteMapper[];
  mapping: Mapping;
  medals: number;
  replays: number;
  scores: Scores;
  top_plays: ScoreJson[];
}
