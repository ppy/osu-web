// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

import MatchmakingPoolJson from './matchmaking-pool-json';
import MatchmakingUserEloHistoryJson from './matchmaking-user-elo-history-json';
import MatchmakingUserStatsHighestJson from './matchmaking-user-stats-highest-json';

interface MatchmakingUserStatsJsonAvailableIncludes {
  highest: MatchmakingUserStatsHighestJson;
  pool: MatchmakingPoolJson;
  recent_history: MatchmakingUserEloHistoryJson[];
}

interface MatchmakingUserStatsJsonDefaultAttributes {
  first_placements: number;
  is_rating_provisional: boolean;
  plays: number;
  pool_id: number;
  rank: number;
  rank_percent: number;
  rating: number;
  total_points: number;
  user_id: number;
}

type MatchmakingUserStatsJson = MatchmakingUserStatsJsonDefaultAttributes & Partial<MatchmakingUserStatsJsonAvailableIncludes>;

export default MatchmakingUserStatsJson;
