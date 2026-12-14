{{--
    Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
    See the LICENCE file in the repository root for full licence text.
--}}
@extends('master')

@section('content')
    <div class="js-react u-contents" data-react="notifications-index"></div>
@endsection

@section("script")
    @parent

    <script id="json-notifications" type="application/json">
        {!! json_encode_safe($bundleJson) !!}
    </script>

    @include('layout._react_js', ['src' => 'js/notifications-index.js'])
@endsection
