{{--
    Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
    See the LICENCE file in the repository root for full licence text.
--}}
@extends('master', [
    'titlePrepend' => "{$build->updateStream->pretty_name} {$build->version}",
])

@section('content')
    <div class="js-react u-contents" data-react="changelog-build"></div>

    <script id="json-build" type="application/json">
        {!! json_encode_safe($buildJson) !!}
    </script>

    <script id="json-update-streams" type="application/json">
        {!! json_encode_safe($updateStreams) !!}
    </script>

    <script id="json-chart-config" type="application/json">
        {!! json_encode_safe($chartConfig) !!}
    </script>

    <script id="json-comments" type="application/json">
        {!! json_encode_safe($commentBundle->toArray()) !!}
    </script>

    @include('layout._react_js', ['src' => 'js/changelog-build.js'])
@endsection
