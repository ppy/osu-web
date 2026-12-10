// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

import StringWithComponent from 'components/string-with-component';
import UserVotingBannerJson from 'interfaces/user-voting-banner-json';
import { route } from 'laroute';
import * as React from 'react';
import { urlPresence } from 'utils/css';
import { trans } from 'utils/lang';

interface Props {
  banner: UserVotingBannerJson;
}

export default function ProfileVotingBanner({ banner }: Props) {
  return (
    <a
      className='profile-voting-banner'
      href={route('contests.show', { contest: banner.contest_id })}
      style={{ '--bg': urlPresence(banner.image) } as React.CSSProperties}
      title={banner.name}
    >
      <span className='profile-voting-banner__text'>
        <StringWithComponent
          mappings={{
            voted: <span className='profile-voting-banner__voted'>{trans('users.show.voting_banner.voted')}</span>,
          }}
          pattern={trans('users.show.voting_banner._')}
        />
      </span>
      <span className='profile-voting-banner__icon' />
    </a>
  );
}
