{{--
    Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
    See the LICENCE file in the repository root for full licence text.
--}}

Hi {{ $donor->username }},

Thanks a lot for choosing to {{ $continued ? 'continue to ': '' }}support osu!.

{{ $isGift ? 'Your giftee(s)' : 'You' }} will now have access to osu!direct and many other supporter benefits{{ !$isGift ? ' for '.\App\Models\SupporterTag::getDurationText($duration, 'en') : '' }}. Your support keeps osu! running for around {{ $minutes }} minutes! It may not seem like much, but every minute adds up!

We survived 2026 together. Who knows what 2027 has in store for us...

What I can guarantee is that with your support, myself and the rest of the osu! team will continue to run this game as you've expect us to. I've never been one to jump onto hype trains or follow "industry trends". In previous times, my approach to running this project used to see osu! moving faster than everything else. I may not be the best when it comes to attention to detail, but I know good UX and I have pride in my efficiency.

Well that's no longer the case. Thanks in part to our decision to open source the game, anyone can spin up a fully working clone and interate new features faster than we could dream of. Some will criticise us for not jumping onto the train and moving the game faster. But here's my take: what's the point? Make everything happen overnight to reach some "endgame" product?

Part of this whole thing is the progression of the game and community. Driving things faster is not one of my goals. We'll continue to listen to feedback, and work at our own human speed for human users. Some may disagree and even move to new clone services as they appear, but that's fine. osu! will remain true to its user base. I will continue to focus on the connections the game builds. I will continue to listen to you and the rest of the commmunity for as long as I hold out.

We can only continue do this with your support.

2027 is going to be osu!'s 20th anniversary. We hope to make it a year of celebrations and special events. It'll be great to have you along for the ride.

This email itself is automatically sent, but if you have any questions or feedback, don't hesitate to send a reply. I read and (within limits) reply to anything you have to share.

Thanks ❤️
Dean Herbert (peppy)
@if (app()->getLocale() !== 'en'
    && trans_exists('mail.donation_thanks.keep_free', app()->getLocale())
    && trans_exists('mail.donation_thanks.support.first', app()->getLocale())
)

{!! osu_trans('mail.donation_thanks.translation') !!}

==============================

{!! osu_trans('mail.common.hello', ['user' => $donor->username]) !!}

{!! osu_trans('mail.donation_thanks.support._', [
    'support' => osu_trans('mail.donation_thanks.support.'.($continued ? 'repeat' : 'first')),
]) !!}
{!! osu_trans('mail.donation_thanks.keep_free') !!}
{!! osu_trans('mail.donation_thanks.benefit.'.($isGift ? 'gift' : 'self'), [
    'duration' => \App\Models\SupporterTag::getDurationText($duration),
]) !!}
{!! osu_trans('mail.donation_thanks.benefit_more') !!}

{!! osu_trans('mail.donation_thanks.keep_running', [
    'minutes' => osu_trans_choice('common.count.minutes', $minutes),
]) !!}

{!! osu_trans('mail.donation_thanks.feedback') !!}

{!! osu_trans('mail.common.closing') !!}
Dean Herbert (peppy)
@endif
