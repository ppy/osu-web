{{--
    Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
    See the LICENCE file in the repository root for full licence text.
--}}
@extends('master', ['titlePrepend' => osu_trans('follows.mapping.page_title')])

@section('content')
    <div class="js-react u-contents" data-react="follows-mapping"></div>

    <script id="json-follows-mapping" type="application/json">
        {!! json_encode_safe($followsJson) !!}
    </script>

    @include('layout._react_js', ['src' => 'js/follows-mapping.js'])
@endsection
