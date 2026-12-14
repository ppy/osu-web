{{--
    Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
    See the LICENCE file in the repository root for full licence text.
--}}
@extends('master', [
    'blank' => 'true',
    'bodyAdditionalClasses' => 'osu-layout--wrapped',
    'currentHue' => $summary->user->user_style,
    'titleOverride' => "osu!wrapped {$GLOBALS['cfg']['osu']['user']['wrapped_year']}: {$summary->user->username}",
])

@section('content')
    <script id="json-wrapped-show" type="application/json">
        {!! json_encode_safe($json) !!}
    </script>
    <div class="js-react u-contents" data-react="wrapped-show"></div>

    @include('layout._react_js', ['src' => 'js/wrapped-show.js'])
@endsection
