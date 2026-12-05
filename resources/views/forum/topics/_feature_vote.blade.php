{{--
    Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
    See the LICENCE file in the repository root for full licence text.
--}}
@php
    $currentUser = Auth::user();
    $forumNameKey = snake_case($topic->forum->forum_name);
    $featureVariationPrefix = trans_exists("forum.topics.show.feature_vote.variations.{$forumNameKey}", App::getLocale())
        ? "forum.topics.show.feature_vote.variations.{$forumNameKey}"
        : 'forum.topics.show.feature_vote.variations.feature_requests';
@endphp
<div class="forum-topic-feature-vote">
    <div class="forum-topic-feature-vote__info">
        {!! osu_trans('forum.topics.show.feature_vote.info_generic._', [
            'info_name' => osu_trans("{$featureVariationPrefix}.info_name"),
            'info_type' => tag('strong', [], osu_trans("{$featureVariationPrefix}.info_type")),
            'supporters' => link_to(
                route('support-the-game'),
                osu_trans('forum.topics.show.feature_vote.info_generic.supporters'),
            ),
        ]) !!}
    </div>

    <div
        class="
            forum-topic-feature-vote__votes
            {{ $topic->osu_starpriority > $GLOBALS['cfg']['osu']['forum']['feature_topic_small_star_min'] ? 'forum-topic-feature-vote__votes--small' : '' }}
        "
    >
        @foreach ($featureVotes as $username => $votes)
            <span class="forum-topic-feature-vote__vote" title="{{ $username }} (+{{ $votes }})">
                @for ($i = 0; $i < $votes; $i++)
                    <span class="forum-topic-feature-vote__star fas fa-star"></span>
                @endfor
            </span>
        @endforeach
    </div>

    <div>
        {{ osu_trans('forum.topics.show.feature_vote.current', [
            'count' => i18n_number_format($topic->osu_starpriority),
        ]) }}
    </div>

    @if ($currentUser !== null)
        <div class="forum-topic-feature-vote__button">
            <button
                class="btn-osu-big btn-osu-big--forum-primary"
                data-confirm="{{ osu_trans('common.confirmation') }}"
                data-url="{{ route('forum.topics.vote-feature', $topic->getKey()) }}"
                data-method="POST"
                data-remote=1
                data-disable-with="{{ osu_trans('common.buttons.saving') }}"
                @if ($currentUser->osu_featurevotes < App\Models\Forum\FeatureVote::COST)
                    disabled
                @endif
            >
                {{ osu_trans('forum.topics.show.feature_vote.do_generic', [
                    'feature' => osu_trans("{$featureVariationPrefix}.button"),
                ]) }}
            </button>
        </div>

        <div class="forum-topic-feature-vote__remaining">
            {!! osu_trans('forum.topics.show.feature_vote.user.current', [
                'votes' => '<strong>'.osu_trans_choice('forum.topics.show.feature_vote.user.count', $currentUser->osu_featurevotes).'</strong>',
            ]) !!}
        </div>
    @endif
</div>
