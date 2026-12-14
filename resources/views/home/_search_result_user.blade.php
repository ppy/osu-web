{{--
    Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
    See the LICENCE file in the repository root for full licence text.
--}}
@php
    use App\Transformers\UserCompactTransformer;
@endphp
<div class="js-react"
    data-modifiers="search"
    data-react="user-cards"
    data-users="{{ json_encode_safe(json_collection(
        $search->data(),
        new UserCompactTransformer(),
        UserCompactTransformer::CARD_INCLUDES,
    )) }}"
></div>
