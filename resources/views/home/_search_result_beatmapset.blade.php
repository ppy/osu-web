{{--
    Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
    See the LICENCE file in the repository root for full licence text.
--}}
@foreach ($search->data() as $entry)
    <div
        class="js-react u-contents"
        data-beatmapset-panel="{{ json_encode_safe(['beatmapset' => json_item($entry, new App\Transformers\BeatmapsetTransformer(), ['beatmaps'])]) }}"
        data-react="beatmapset-panel"
    ></div>
@endforeach
