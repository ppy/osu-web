<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

use App\Exceptions\FastImagesizeFetchException;
use App\Exceptions\HasExtraExceptionData;
use App\Exceptions\InvariantException;
use App\Http\Controllers\RankingController;
use App\Libraries\Base64Url;
use App\Libraries\LocaleMeta;
use App\Models\LoginAttempt;
use App\Models\UserSummary;
use App\Transformers\TransformerAbstract;
use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\NoRFCWarningsValidation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;
use Sentry\State\Scope;

function api_version(): int
{
    return request_attribute_remember(
        'api_version',
        fn (HttpRequest $request): int => get_int($request->header('x-api-version')) ?? 0,
    );
}

function array_reject_null(iterable $array): array
{
    $ret = [];
    foreach ($array as $item) {
        if ($item !== null) {
            $ret[] = $item;
        }
    }

    return $ret;
}

/*
 * Like array_search but returns null if not found instead of false.
 * Strict mode only.
 */
function array_search_null($value, $array)
{
    return null_if_false(array_search($value, $array, true));
}

function atom_id(string $namespace, $id = null): string
{
    return 'tag:'.request()->getHttpHost().',2019:'.$namespace.($id === null ? '' : "/{$id}");
}

function background_image($url): string
{
    return present($url)
        ? sprintf(' style="background-image:url(\'%s\');" ', e($url))
        : '';
}

function beatmap_timestamp_format($ms)
{
    $s = $ms / 1000;
    $ms = $ms % 1000;
    $m = $s / 60;
    $s = $s % 60;

    return sprintf('%02d:%02d.%03d', $m, $s, $ms);
}

/**
 * Allows using both html-safe and non-safe text inside `{{ }}` directive.
 */
function blade_safe($html): HtmlString
{
    return new HtmlString($html);
}

function cache_get_or_set(bool $checkExisting, string $key, int $seconds, callable $callback): mixed
{
    if ($checkExisting) {
        $value = \Cache::get($key);
    }

    if (!isset($value)) {
        $value = $callback();
        \Cache::put($key, $value, $seconds);
    }

    return $value;
}

/**
 * Like cache_remember_with_fallback but with a mutex that only allows a single process to run the callback.
 */
function cache_remember_mutexed(string $key, $seconds, $default, callable $callback, ?callable $exceptionHandler = null)
{
    static $oneMonthInSeconds = 30 * 24 * 60 * 60;
    $fullKey = "{$key}:with_fallback_v2";
    $data = Cache::get($fullKey);

    $now = time();
    if ($data === null || $data['expires_at'] < $now) {
        $lockKey = "{$key}:lock";
        // this is arbitrary, but you've got other problems if it takes more than 5 minutes.
        // the max is because cache()->add() doesn't work so well with funny values.
        $lockTime = min(max($seconds, 60), 300);

        // only the first caller that manages to setnx runs this.
        if (Cache::add($lockKey, 1, $lockTime)) {
            try {
                $data = [
                    'expires_at' => $now + $seconds,
                    'value' => $callback(),
                ];

                Cache::put($fullKey, $data, max($oneMonthInSeconds, $seconds * 10));
            } catch (Throwable $e) {
                $handled = $exceptionHandler !== null && $exceptionHandler($e);

                if (!$handled) {
                    // Log and continue with data from the first ::get.
                    log_error($e);
                }
            } finally {
                Cache::forget($lockKey);
            }
        }
    }

    return $data['value'] ?? $default;
}

function cache_proxy_purge(string $url): void
{
    $authKey = $GLOBALS['cfg']['osu']['cache_proxy']['purge_authorization_key'];

    if (!present($authKey)) {
        return;
    }

    try {
        (new GuzzleHttp\Client())->request('DELETE', $url, [
            'headers' => ['authorization' => $authKey],
        ])->getBody()->getContents();
    } catch (\Throwable $e) {
        log_error(new App\Exceptions\CacheProxyPurgeException(previous: $e), [
            'url' => $url,
        ]);
    }
}

/**
 * Like Cache::remember but always save for one month or 10 * $seconds (whichever is longer)
 * and return old value if failed getting the value after it expires.
 */
function cache_remember_with_fallback($key, $seconds, $callback)
{
    static $oneMonthInSeconds = 30 * 24 * 60 * 60;

    $fullKey = "{$key}:with_fallback_v2";

    $data = Cache::get($fullKey);

    $now = time();
    if ($data === null || $data['expires_at'] < $now) {
        try {
            $data = [
                'expires_at' => $now + $seconds,
                'value' => $callback(),
            ];

            Cache::put($fullKey, $data, max($oneMonthInSeconds, $seconds * 10));
        } catch (Exception $e) {
            // Log and continue with data from the first ::get.
            log_error($e);
        }
    }

    return $data['value'] ?? null;
}

/**
 * Marks the content in the key as expired but leaves the fallback set amount of time.
 * Use with cache_remember_mutexed when the previous value needs to be shown while a key is being updated.
 *
 * @param string $key The key of the item to expire.
 * @param int $duration The duration the fallback should still remain available for, in seconds. Default: 1 month.
 * @return void
 */
function cache_expire_with_fallback(string $key, int $duration = 2592000)
{
    $fullKey = "{$key}:with_fallback_v2";

    $data = Cache::get($fullKey);

    if ($data === null) {
        return;
    }

    $now = time();
    if ($data['expires_at'] < $now) {
        return;
    }

    $data['expires_at'] = $now - 3600;
    Cache::put($fullKey, $data, $duration);
}

// Just normal Cache::forget but with the suffix.
function cache_forget_with_fallback($key)
{
    return Cache::forget("{$key}:with_fallback_v2");
}

function captcha_enabled()
{
    return $GLOBALS['cfg']['turnstile']['site_key'] !== '' && $GLOBALS['cfg']['turnstile']['secret_key'] !== '';
}

function captcha_login_triggered()
{
    if (!captcha_enabled()) {
        return false;
    }

    if ($GLOBALS['cfg']['osu']['captcha']['threshold'] === 0) {
        $triggered = true;
    } else {
        $loginAttempts = LoginAttempt::find(request()->getClientIp());
        $triggered = $loginAttempts && $loginAttempts->failed_attempts >= $GLOBALS['cfg']['osu']['captcha']['threshold'];
    }

    return $triggered;
}

function class_modifiers_flat(array $modifiersArray): array
{
    $ret = [];

    foreach ($modifiersArray as $modifiers) {
        if (is_array($modifiers)) {
            // either "$modifier => boolean" or "$i => $modifier|null"
            foreach ($modifiers as $k => $v) {
                if (is_bool($v)) {
                    if ($v) {
                        $ret[] = $k;
                    }
                } elseif ($v !== null) {
                    $ret[] = $v;
                }
            }
        } elseif (is_string($modifiers)) {
            $ret[] = $modifiers;
        }
    }

    return $ret;
}

function class_with_modifiers(string $className, ...$modifiersArray): string
{
    $class = $className;

    foreach (class_modifiers_flat($modifiersArray) as $m) {
        $class .= " {$className}--{$m}";
    }

    return $class;
}

function cleanup_cookies()
{
    $host = request()->getHost();

    // don't do anything for ip address access
    if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
        return;
    }

    $hostParts = explode('.', $host);

    // don't do anything for single word domain
    if (count($hostParts) === 1) {
        return;
    }

    $domains = [$host, ''];

    // phpcs:ignore
    while (count($hostParts) > 1) {
        array_shift($hostParts);
        $domains[] = implode('.', $hostParts);
    }

    // remove duplicates and current session domain
    $sessionDomain = presence(ltrim($GLOBALS['cfg']['session']['domain'] ?? '', '.')) ?? '';
    $domains = array_diff(array_unique($domains), [$sessionDomain]);

    foreach (['locale', 'osu_session', 'XSRF-TOKEN'] as $key) {
        foreach ($domains as $domain) {
            cookie()->queueForget($key, null, $domain);
        }
    }
}

function config_set(string $key, $value): void
{
    Config::set($key, $value);
    $GLOBALS['cfg'] = Config::all();
}

function css_group_colour($group)
{
    return '--group-colour: '.(optional($group)->colour ?? 'initial');
}

function css_var_2x(string $key, ?string $url): ?HtmlString
{
    if (!present($url)) {
        return null;
    }

    $url = e($url);
    $url2x = retinaify($url);

    return blade_safe("{$key}: url('{$url}'); {$key}-2x: url('{$url2x}');");
}

function current_locale_meta(): LocaleMeta
{
    return locale_meta(app()->getLocale());
}

function cursor_decode($cursorString): ?array
{
    if (is_string($cursorString) && present($cursorString)) {
        $cursor = json_decode(Base64Url::decode($cursorString) ?? '', true);

        if (is_array($cursor)) {
            return $cursor;
        }
    }

    return null;
}

function cursor_encode(?array $cursor): ?string
{
    return $cursor === null
        ? null
        : Base64Url::encode(json_encode_safe($cursor));
}

function cursor_for_response(?array $cursor): array
{
    return [
        'cursor' => $cursor,
        'cursor_string' => cursor_encode($cursor),
    ];
}

function cursor_from_params($params): ?array
{
    if (is_array($params)) {
        $cursor = cursor_decode($params['cursor_string'] ?? null) ?? $params['cursor'] ?? null;

        if (is_array($cursor)) {
            return $cursor;
        }
    }

    return null;
}

function datadog_increment(string $stat, array|string|null $tags = null, int $value = 1)
{
    Datadog::increment(
        stats: $GLOBALS['cfg']['datadog-helper']['prefix_web'].'.'.$stat,
        tags: $tags,
        value: $value
    );
}

function datadog_timing(callable $callable, $stat, ?array $datadogTag = null, ?array $tag = null)
{
    $sentryData = [...($datadogTag ?? []), ...($tag ?? [])];
    $startTime = microtime(true);

    $spanContext = \Sentry\Tracing\SpanContext
        ::make()
        ->setOp($stat)
        ->setData($sentryData);

    $result = \Sentry\trace($callable, $spanContext);

    $endTime = microtime(true);

    if (app('clockwork.support')->isEnabled()) {
        // spaces used so clockwork doesn't run across the whole screen.
        $description = implode(' ', [$stat, ...$sentryData]);

        $clockworkEvent = clock()->event($description);
        $clockworkEvent->start = $startTime;
        $clockworkEvent->end = $endTime;
    }

    Datadog::microtiming($stat, $endTime - $startTime, 1, $datadogTag);

    return $result;
}

function db_unsigned_increment($column, $count)
{
    if ($count >= 0) {
        $value = "`{$column}` + {$count}";
    } else {
        $change = -$count;
        $value = "IF(`{$column}` < {$change}, 0, `{$column}` - {$change})";
    }

    return DB::raw($value);
}

function default_mode(): string
{
    return Auth::user()?->playmode ?? 'osu';
}

function flag_url($countryCode)
{
    $chars = str_split($countryCode);
    $hexEmojiChars = array_map(fn ($chr) => dechex(mb_ord($chr) + 127397), $chars);
    $baseFileName = implode('-', $hexEmojiChars);

    return "/assets/images/flags/{$baseFileName}.svg";
}

function format_month_column(DateTimeInterface $date): string
{
    return $date->format('ym');
}

function format_rank(?int $rank): string
{
    return $rank !== null ? '#'.i18n_number_format($rank) : '-';
}

function get_valid_locale($requestedLocale)
{
    if (in_array($requestedLocale, $GLOBALS['cfg']['app']['available_locales'], true)) {
        return $requestedLocale;
    }
}

function hsl_to_hex($h, $s, $l)
{
    $c = (1 - abs(2 * $l - 1)) * $s;
    $x = $c * (1 - abs(fmod($h / 60, 2) - 1));
    $m = $l - ($c / 2);

    [$r, $g, $b] = match (true) {
        $h < 60  => [$c, $x, 0],
        $h < 120 => [$x, $c, 0],
        $h < 180 => [0, $c, $x],
        $h < 240 => [0, $x, $c],
        $h < 300 => [$x, 0, $c],
        default  => [$c, 0, $x]
    };

    $r = round(($r + $m) * 255);
    $g = round(($g + $m) * 255);
    $b = round(($b + $m) * 255);

    return sprintf('#%02x%02x%02x', $r, $g, $b);
}

function html_entity_decode_better($string)
{
    // ENT_HTML5 to handle more named entities (&apos;, etc?).
    return html_entity_decode($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function html_excerpt($body, $limit = 300)
{
    $body = html_entity_decode_better(replace_tags_with_spaces($body));

    return e(truncate($body, $limit));
}

function img2x(array $attributes)
{
    if (!present($attributes['src'] ?? null)) {
        return;
    }

    $src2x = retinaify($attributes['src']);
    $attributes['srcset'] = "{$attributes['src']} 1x, {$src2x} 1.5x";

    return tag('img', $attributes);
}

function locale_meta(string $locale): LocaleMeta
{
    return LocaleMeta::find($locale);
}

function prefix_strings(string $prefix, array $strings): array
{
    $ret = [];
    foreach ($strings as $string) {
        $ret[] = $prefix.$string;
    }

    return $ret;
}

function qr_svg(string $text): string
{
    return new BaconQrCode\Writer(
        new BaconQrCode\Renderer\ImageRenderer(
            new BaconQrCode\Renderer\RendererStyle\RendererStyle(400),
            new BaconQrCode\Renderer\Image\SvgImageBackEnd()
        ),
    )->writeString($text);
}

function storage_disk(string $type): Illuminate\Contracts\Filesystem\Filesystem
{
    return \Storage::disk("{$GLOBALS['cfg']['filesystems']['default']}-{$type}");
}

function trim_unicode(?string $value)
{
    return preg_replace('/(^\s+|\s+$)/u', '', $value ?? '');
}

function truncate(string $text, $limit = 100, $ellipsis = '...')
{
    if (mb_strlen($text) > $limit) {
        return mb_substr($text, 0, $limit - mb_strlen($ellipsis)).$ellipsis;
    }

    return $text;
}

function truncate_inclusive(string $text, int $limit): string
{
    if (mb_strlen($text) > $limit) {
        return mb_substr($text, 0, $limit).'...';
    }

    return $text;
}

function json_date(?DateTimeInterface $date): ?string
{
    return $date === null ? null : $date->format('Y-m-d');
}

function json_time(?DateTimeInterface $time): ?string
{
    // like DateTime::ATOM but with `Z` for UTC timezone
    return $time === null ? null : $time->format('Y-m-d\TH:i:sp');
}

function log_error($exception, ?array $sentryTags = null): void
{
    Log::error($exception);
    log_error_sentry($exception, $sentryTags);
}

function log_error_sentry(Throwable $exception, ?array $tags = null): ?string
{
    if ($exception instanceof App\Exceptions\SilencedException) {
        return null;
    }
    // Fallback in case error happening before config is initialised
    if (!($GLOBALS['cfg']['sentry']['dsn'] ?? false)) {
        return null;
    }

    return Sentry\withScope(function (Scope $scope) use ($exception, $tags) {
        $currentUser = Auth::user();
        $userContext = $currentUser === null
            ? ['id' => null]
            : [
                'id' => $currentUser->getKey(),
                'username' => $currentUser->username,
            ];

        $scope->setUser($userContext);
        foreach ($tags ?? [] as $key => $value) {
            $scope->setTag($key, $value);
        }

        if ($exception instanceof HasExtraExceptionData) {
            $scope->setExtras($exception->getExtras());
            $contexts = $exception->getContexts();

            foreach ($contexts as $name => $value) {
                $scope->setContext($name, $value ?? []);
            }
        }

        return Sentry\captureException($exception);
    });
}

function logout()
{
    \Session::delete();
    Auth::logout();
    cleanup_cookies();
}

function markdown($input, $preset = 'default')
{
    static $converter;

    App\Libraries\Markdown\OsuMarkdown::PRESETS[$preset] ?? $preset = 'default';

    if (!isset($converter[$preset])) {
        $converter[$preset] = new App\Libraries\Markdown\OsuMarkdown($preset);
    }

    return $converter[$preset]->load($input)->html();
}

function markdown_plain(?string $input): string
{
    if ($input === null) {
        return '';
    }

    static $converter;

    if (!isset($converter)) {
        $converter = new League\CommonMark\CommonMarkConverter([
            'allow_unsafe_links' => false,
            'html_input' => 'escape',
        ]);
    }

    return $converter->convert($input)->getContent();
}

function max_offset($page, $limit)
{
    $offset = ($page - 1) * $limit;

    return max(0, min($offset, $GLOBALS['cfg']['osu']['pagination']['max_count'] - $limit));
}

function oauth_token(): ?App\Models\OAuth\Token
{
    return Request::instance()->attributes->get(App\Http\Middleware\AuthApi::REQUEST_OAUTH_TOKEN_KEY);
}

function osu_trans($key = null, $replace = [], $locale = null)
{
    $translator = app('translator');

    if (is_null($key)) {
        return $translator;
    }

    if (!trans_exists($key, $locale)) {
        $locale = $GLOBALS['cfg']['app']['fallback_locale'];
    }

    return $translator->get($key, $replace, $locale, false);
}

function osu_trans_choice($key, $number, array $replace = [], $locale = null)
{
    if (!trans_exists($key, $locale)) {
        $locale = $GLOBALS['cfg']['app']['fallback_locale'];
    }

    if (is_array($number) || $number instanceof Countable) {
        $number = count($number);
    }

    if (!isset($replace['count_delimited'])) {
        $replace['count_delimited'] = i18n_number_format($number, null, null, null, $locale);
    }

    return app('translator')->choice($key, $number, $replace, $locale);
}

function osu_url(string $key): ?string
{
    $url = $GLOBALS['cfg']['osu']['urls'][$key] ?? null;

    if (($url[0] ?? null) === '/') {
        $url = $GLOBALS['cfg']['osu']['urls']['base'].$url;
    }

    return $url;
}

function pack_str($str)
{
    return pack('ccH*', 0x0b, strlen($str), bin2hex($str));
}

function product_quantity_options($product, $selected = null)
{
    if ($product->stock === null) {
        $max = $product->max_quantity;
    } else {
        $max = min($product->max_quantity, $product->stock);
    }

    $opts = [];
    for ($i = 1; $i <= $max; $i++) {
        $opts[] = [
            'label' => osu_trans_choice('common.count.item', $i),
            'selected' => $i === $selected,
            'value' => $i,
        ];
    }

    // include selected value separately if it's out of range.
    if ($selected !== null && $selected > $max) {
        $opts[] = [
            'label' => osu_trans_choice('common.count.item', $selected),
            'selected' => true,
            'value' => $selected,
        ];
    }

    return $opts;
}

function read_image_properties($path)
{
    try {
        return null_if_false(getimagesize($path));
    } catch (Exception $_e) {
        return null;
    }
}

function read_image_properties_from_string($string)
{
    try {
        return null_if_false(getimagesizefromstring($string));
    } catch (Exception $_e) {
        return null;
    }
}

// use this instead of strip_tags when <br> and <p> need to be converted to space
function replace_tags_with_spaces($body)
{
    return preg_replace('#<[^>]+>#', ' ', $body);
}

function request_attribute_remember(string $key, callable $callback): mixed
{
    $request = Request::instance();
    $attributes = $request->attributes;

    $hasValue = $attributes->has($key);

    if ($hasValue) {
        $value = $attributes->get($key);
    } else {
        $value = $callback($request);
        $attributes->set($key, $value);
    }

    return $value;
}

function request_country($request = null)
{
    return $request === null
        ? Request::header('CF_IPCOUNTRY')
        : $request->header('CF_IPCOUNTRY');
}

function require_login($textKey, $linkTextKey)
{
    return osu_trans($textKey, ['link' => link_to(
        '#',
        osu_trans($linkTextKey),
        [
            'class' => 'js-user-link',
            'title' => osu_trans('users.anonymous.login_link'),
        ],
    )]);
}

function spinner(?array $modifiers = null)
{
    return tag('div', [
        'class' => class_with_modifiers('la-ball-clip-rotate', $modifiers),
    ]);
}

function strip_utf8_bom($input)
{
    if (substr($input, 0, 3) === "\xEF\xBB\xBF") {
        return substr($input, 3);
    }

    return $input;
}

function tag($element, $attributes = [], $content = null, bool $closeTag = true)
{
    $attributeString = '';

    foreach ($attributes ?? [] as $key => $value) {
        $attributeString .= ' '.$key.'="'.e($value).'"';
    }

    $content ??= '';
    $tail = $closeTag ? "</{$element}>" : '';

    return "<{$element}{$attributeString}>{$content}{$tail}";
}

// Handles case where crowdin fills in untranslated key with empty string.
function trans_exists($key, $locale)
{
    $translated = app('translator')->get($key, [], $locale, false);

    return present($translated) && $translated !== $key;
}

function obscure_email($email)
{
    $email = explode('@', $email);

    if (!present($email[0]) || !present($email[1] ?? null)) {
        return '<unknown>';
    }

    return mb_substr($email[0], 0, 1).'***'.'@'.$email[1];
}

function currency($price, $precision = 2, $zeroShowFree = true)
{
    $price = round($price, $precision);
    if ($price === 0.00 && $zeroShowFree) {
        return osu_trans('store.free');
    }

    return 'US$'.i18n_number_format($price, null, null, $precision);
}

/**
 * Compares 2 money values from payment processor in a sane manner.
 * i.e. not a float.
 *
 * @param float $a money value A
 * @param float $b money value B
 * @return int 0 if equal, 1 if $a > $b, -1 if $a < $b
 */
function compare_currency(float $a, float $b): int
{
    return (int) ($a * 100) <=> (int) ($b * 100);
}

function error_popup($message, $statusCode = 422)
{
    return response(['error' => $message], $statusCode);
}

function ext_view($view, $data = null, $type = null, $status = null)
{
    static $types = [
        'atom' => 'application/atom+xml',
        'html' => 'text/html',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'opensearch' => 'application/opensearchdescription+xml',
        'rss' => 'application/rss+xml',
    ];

    return response()->view(
        $view,
        $data ?? [],
        $status ?? 200,
        ['Content-Type' => $types[$type ?? 'html']]
    );
}

function from_app_url(?HttpRequest $request = null)
{
    $headers = ($request ?? Request::instance())->headers;
    $appUrl = $GLOBALS['cfg']['app']['url'];
    // Add trailing slash for referer check to avoid matching
    // https://osu.web.domain.com.
    // This assumes app.url doesn't contain trailing slash.
    return $headers->get('origin') === $appUrl
        || str_starts_with($headers->get('referer', ''), "{$appUrl}/");
}

function forum_user_link(int $id, string $username, string|null $colour, int|null $currentUserId): string
{
    $icon = tag('span', [
        'class' => 'forum-user-icon',
        'style' => user_color_style($colour, 'background-color'),
    ]);

    $link = link_to_user($id, blade_safe($icon.e($username)), null, []);
    if ($currentUserId === $id) {
        $link = tag('strong', null, $link);
    }

    return $link;
}

function is_api_request(): bool
{
    $url = rawurldecode(Request::getPathInfo());
    return str_starts_with($url, '/api/')
        || str_starts_with($url, '/_lio/');
}

function is_http(string $url): bool
{
    return str_starts_with($url, 'http://')
        || str_starts_with($url, 'https://');
}

function is_json_request(): bool
{
    return is_api_request() || Request::expectsJson();
}

function is_turbo_request(?HttpRequest $request = null): bool
{
    $request ??= Request::instance();

    return $request->headers->get('x-turbo-request-id') !== null;
}

function is_valid_email_format(?string $email): bool
{
    if ($email === null) {
        return false;
    }

    static $validator;
    $validator ??= new EmailValidator();
    static $lexer;
    $lexer ??= new NoRFCWarningsValidation();

    return $validator->isValid($email, $lexer);
}

function is_sql_unique_exception(\Throwable $ex): bool
{
    return $ex instanceof Illuminate\Database\UniqueConstraintViolationException;
}

function js_localtime($date)
{
    $formatted = json_time($date);

    return "<time class='js-localtime' datetime='{$formatted}'>{$formatted}</time>";
}

function page_description($extra)
{
    $parts = ['osu!', page_title()];

    if (present($extra)) {
        $parts[] = $extra;
    }

    return blade_safe(implode(' » ', array_map('e', $parts)));
}

// sync with pageTitleMap in header-v4.tsx
function page_title()
{
    $currentRoute = app('route-section')->getCurrent();
    $checkLocale = $GLOBALS['cfg']['app']['fallback_locale'];

    $actionKey = "{$currentRoute['namespace']}.{$currentRoute['controller']}.{$currentRoute['action']}";
    $actionKey = match ($actionKey) {
        'forum.topic_watches_controller.index' => 'main.home_controller.index',
        'main.account_controller.edit' => 'main.home_controller.index',
        'main.beatmapset_watches_controller.index' => 'main.home_controller.index',
        'main.follows_controller.index' => 'main.home_controller.index',
        'main.friends_controller.index' => 'main.home_controller.index',
        default => $actionKey,
    };
    $controllerKey = "{$currentRoute['namespace']}.{$currentRoute['controller']}._";
    $controllerKey = match ($controllerKey) {
        'main.artist_tracks_controller._' => 'main.artists_controller._',
        'main.store_controller._' => 'store._',
        'multiplayer.rooms_controller._' => 'main.ranking_controller._',
        'ranking.daily_challenge_controller._' => 'main.ranking_controller._',
        'ranking.matchmaking_controller._' => 'main.ranking_controller._',
        'ranking.top_plays_controller._' => 'main.ranking_controller._',
        default => $controllerKey,
    };
    $namespaceKey = "{$currentRoute['namespace']}._";
    $namespaceKey = match ($namespaceKey) {
        'admin_forum._' => 'admin._',
        'teams._' => 'main.teams_controller._',
        default => $namespaceKey,
    };
    $keys = [
        "page_title.{$actionKey}",
        "page_title.{$controllerKey}",
        "page_title.{$namespaceKey}",
    ];

    foreach ($keys as $key) {
        if (trans_exists($key, $checkLocale)) {
            return osu_trans($key);
        }
    }

    return 'unknown';
}

function ujs_redirect($url, $status = 200)
{
    $request = Request::instance();
    // This is done mainly to work around fetch ignoring/removing anchor from page redirect.
    // Reference: https://github.com/hotwired/turbo/issues/211
    if (is_turbo_request($request)) {
        if ($status === 200 && $request->getMethod() !== 'GET') {
            // Turbo doesn't like 200 response on non-GET requests.
            // Reference: https://github.com/hotwired/turbo/issues/22
            $status = 201;
        }

        return response($url, $status, ['x-turbo-action' => 'redirect']);
    } elseif ($request->ajax() && $request->getMethod() !== 'GET') {
        return ext_view('layout.ujs-redirect', compact('url'), 'js', $status);
    } else {
        // because non-3xx redirects make no sense.
        if ($status < 300 || $status > 399) {
            $status = 302;
        }

        return redirect($url, $status);
    }
}

function std_dev(array $values): array
{
    $size = count($values);
    if ($size < 1) {
        throw new InvariantException('std_dev requires sample size > 0');
    }

    $mean = array_sum($values) / $size;

    return [
        sqrt(array_sum(array_map(fn ($value) => pow($value - $mean, 2), $values)) / $size),
        $mean,
    ];
}

// strips combining characters after x levels deep
function unzalgo(?string $text, int $level = 2)
{
    return preg_replace("/(\pM{{$level}})\pM+/u", '\1', $text);
}

function route_redirect($path, $target, string $method = 'get')
{
    return Route::$method($path, '\App\Http\Controllers\RedirectController')->name("redirect:{$target}");
}

function timeago(\DateTimeInterface|string|null $date): ?string
{
    if ($date === null) {
        return null;
    }

    $formatted = is_string($date) ? $date : json_time($date);

    return "<time class='js-timeago' datetime='{$formatted}'>{$formatted}</time>";
}

function link_to(string $url, HtmlString|string $text, array $attributes = []): HtmlString
{
    return blade_safe(tag('a', [...$attributes, 'href' => $url], make_blade_safe($text)));
}

function link_to_user($id, $username = null, $color = null, $classNames = null)
{
    if ($id instanceof App\Models\User) {
        $username ?? ($username = $id->username);
        $color ?? ($color = $id->user_colour);
        $id = $id->getKey();
    }
    $id = presence(e($id));
    $username = e($username);
    $style = user_color_style($color, 'color');

    if ($classNames === null) {
        $classNames = ['user-name'];
    }

    $class = implode(' ', $classNames);

    if ($id === null) {
        return "<span class='{$class}'>{$username}</span>";
    } else {
        $class .= ' js-usercard';
        // FIXME: remove `rawurlencode` workaround when fixed upstream.
        // Reference: https://github.com/laravel/framework/issues/26715
        $url = e(route('users.show', rawurlencode($id)));

        return "<a class='{$class}' data-user-id='{$id}' href='{$url}' style='{$style}'>{$username}</a>";
    }
}

function make_blade_safe(HtmlString|string $text): HtmlString
{
    return $text instanceof HtmlString ? $text : blade_safe(e($text));
}

function issue_icon($issue)
{
    $fa = match ($issue) {
        'added' => 'fas fa-cogs',
        'archived' => 'fas fa-archive',
        'assigned' => 'fas fa-user',
        'confirmed' => 'fas fa-exclamation-triangle',
        'duplicate' => 'fas fa-copy',
        'invalid' => 'far fa-times-circle',
        'resolved' => 'far fa-check-circle',
        'technical support' => 'fas fa-tools',
        'question' => 'fas fa-question-circle',
        'other' => 'fas fa-ellipsis-h',
        default => null,
    };

    if ($fa !== null) {
        return tag('i', ['class' => $fa]);
    }

    return match ($issue) {
        'osu!lazer' => 'lzr',
        'osu!stable' => 'stb',
        'osu!web' => 'web',
    };
}

function build_url($build)
{
    return route('changelog.build', [optional($build->updateStream)->name ?? 'unknown', $build->version]);
}

function post_url($topicId, $postId, $jumpHash = true, $tail = false)
{
    if ($topicId === null) {
        return null;
    }

    $postIdParamKey = 'start';
    if ($tail === true) {
        $postIdParamKey = 'end';
    }

    return route('forum.topics.show', ['topic' => $topicId, $postIdParamKey => $postId]);
}

function wiki_image_url(string $path, bool $fullUrl = true)
{
    static $placeholder = '_WIKI_IMAGE_';

    return str_replace($placeholder, $path, route('wiki.image', ['path' => $placeholder], $fullUrl));
}

function wiki_url($path = null, $locale = null, $api = null, $fullUrl = true)
{
    $path = $path === null ? 'Main_page' : str_replace(['%2F', '%23'], ['/', '#'], rawurlencode($path));

    $params = [
        'path' => 'WIKI_PATH',
        'locale' => $locale ?? App::getLocale(),
    ];

    if ($api ?? is_api_request()) {
        $route = 'api.wiki.show';
    } else {
        if ($path === 'Sitemap') {
            return route('wiki.sitemap', $params['locale'], $fullUrl);
        }

        if (starts_with("{$path}/", 'Legal/')) {
            $path = ltrim(substr($path, strlen('Legal')), '/');
            $route = 'legal';
        } else {
            $route = 'wiki.show';
        }
    }

    return rtrim(str_replace($params['path'], $path, route($route, $params, $fullUrl)), '/');
}

function bbcode($text, $uid = null, $options = [])
{
    return (new App\Libraries\BBCodeFromDB($text, $uid, $options))->toHTML();
}

function bbcode_for_editor($text, $uid = null)
{
    return (new App\Libraries\BBCodeFromDB($text, $uid))->toEditor();
}

function concat_path($paths)
{
    return implode('/', array_filter($paths, 'present'));
}

function proxy_media(?string $rawUrl): string
{
    if (!present($rawUrl)) {
        return '';
    }

    static $baseUrls = [];
    $baseUrl = $baseUrls[$GLOBALS['cfg']['app']['url']]
        ??= new Uri\WhatWg\Url($GLOBALS['cfg']['app']['url']);

    try {
        $url = new Uri\WhatWg\Url($rawUrl, $baseUrl);
    } catch (Uri\WhatWg\InvalidUrlException) {
        return '';
    }

    if (!in_array($url->getScheme(), ['http', 'https'], true)) {
        return '';
    }

    $urlString = $url->toAsciiString();

    if ($GLOBALS['cfg']['osu']['camo']['key'] === null) {
        return $urlString;
    }

    $host = $url->getAsciiHost();

    static $camoUrls = [];
    $camoUrl = $camoUrls[$GLOBALS['cfg']['osu']['camo']['prefix']]
        ??= new Uri\WhatWg\Url($GLOBALS['cfg']['osu']['camo']['prefix']);

    $ignoredHosts = [
        ...$GLOBALS['cfg']['osu']['camo']['ignore_hosts'],
        $baseUrl->getAsciiHost(),
        $camoUrl->getAsciiHost(),
    ];
    foreach ($ignoredHosts as $ignore) {
        if (fnmatch($ignore, $host)) {
            return $urlString;
        }
    }

    $hexUrl = bin2hex($urlString);
    $secret = hash_hmac('sha1', $urlString, $GLOBALS['cfg']['osu']['camo']['key']);

    return "{$GLOBALS['cfg']['osu']['camo']['prefix']}{$secret}/{$hexUrl}";
}

function proxy_media_original_url(?string $url): ?string
{
    if ($url === null) {
        return null;
    }

    return str_starts_with($url, $GLOBALS['cfg']['osu']['camo']['prefix'])
        ? hex2bin(substr($url, strrpos($url, '/') + 1))
        : $url;
}

function lazy_load_image($url, $class = '', $alt = '')
{
    return "<img class='{$class}' src='{$url}' alt='{$alt}' loading='lazy' />";
}

function nav_links()
{
    $defaultMode = default_mode();
    $links = [];

    $links['home'] = [
        '_' => route('home'),
        'page_title.main.news_controller._' => route('news.index'),
        'layout.menu.home.team' => wiki_url('People/osu!_team'),
        'page_title.main.changelog_controller._' => route('changelog.index'),
        'page_title.main.home_controller.get_download' => route('download'),
        'page_title.main.home_controller.search' => route('search'),
    ];
    $links['beatmaps'] = [
        'page_title.main.beatmapsets_controller.index' => route('beatmapsets.index'),
        'page_title.main.artists_controller._' => route('artists.index'),
        'page_title.main.beatmap_packs_controller._' => route('packs.index'),
    ];
    foreach (RankingController::TYPES as $rankingType) {
        $links['rankings']["rankings.type.{$rankingType}"] = RankingController::url(['type' => $rankingType]);
    }
    $links['community'] = [
        'page_title.forum._' => route('forum.forums.index'),
        'page_title.main.chat_controller._' => route('chat.index'),
        'page_title.main.contests_controller._' => route('contests.index'),
        'page_title.main.tournaments_controller._' => route('tournaments.index'),
        'page_title.main.livestreams_controller._' => route('livestreams.index'),
        'layout.menu.community.dev' => osu_url('dev'),
    ];
    $links['store'] = [
        'layout.header.store.products' => route('store.products.index'),
        'layout.header.store.cart' => route('store.cart.show'),
        'layout.header.store.orders' => route('store.orders.index'),
    ];
    $links['help'] = [
        'page_title.main.wiki_controller._' => wiki_url('Main_page'),
        'layout.menu.help.getFaq' => wiki_url('FAQ'),
        'layout.menu.help.getRules' => wiki_url('Rules'),
        'layout.menu.help.getAbuse' => wiki_url('Reporting_bad_behaviour/Abuse'),
        'layout.menu.help.getSupport' => wiki_url('Help_centre'),
    ];

    return $links;
}

function footer_landing_links()
{
    return [
        'general' => [
            'home' => route('home'),
            'changelog-index' => route('changelog.index'),
            'beatmaps' => action('BeatmapsetsController@index'),
            'download' => route('download'),
        ],
        'help' => [
            'faq' => wiki_url('FAQ'),
            'forum' => route('forum.forums.index'),
            'livestreams' => route('livestreams.index'),
            'wiki' => wiki_url('Main_page'),
        ],
        'legal' => footer_legal_links(),
    ];
}

function footer_legal_links(): array
{
    $locale = app()->getLocale();

    $ret = [];
    $ret['rules'] = wiki_url('Rules');
    $ret['terms'] = route('legal', ['locale' => $locale, 'path' => 'Terms']);
    if ($locale === 'ja') {
        $ret['jp_sctl'] = route('legal', ['locale' => $locale, 'path' => 'SCTL']);
    }
    $ret['privacy'] = route('legal', ['locale' => $locale, 'path' => 'Privacy']);
    $ret['copyright'] = route('legal', ['locale' => $locale, 'path' => 'Copyright']);
    $ret['server_status'] = osu_url('server_status');
    $ret['source_code'] = osu_url('source_code');

    return $ret;
}

function presence($string, $valueIfBlank = null)
{
    return present($string) ? $string : $valueIfBlank;
}

function present($string)
{
    return $string !== null && $string !== '';
}

function user_color_style($color, $style)
{
    if (!present($color)) {
        return '';
    }

    return sprintf('%s: %s', $style, e($color));
}

function display_regdate($user)
{
    if ($user->user_regdate === null) {
        return;
    }

    $tooltipDate = i18n_date($user->user_regdate);

    $formattedDate = i18n_date($user->user_regdate, transPattern: 'year_month');

    if ($user->user_regdate < Carbon\Carbon::createFromDate(2008, 1, 1)) {
        return '<div title="'.$tooltipDate.'">'.osu_trans('users.show.first_members').'</div>';
    }

    return osu_trans('users.show.joined_at', [
        'date' => "<strong title='{$tooltipDate}'>{$formattedDate}</strong>",
    ]);
}

function i18n_date(
    DateTimeInterface $datetime,
    int $format = IntlDateFormatter::LONG,
    ?string $transPattern = null,
    ?string $pattern = null,
) {
    $formatter = IntlDateFormatter::create(
        App::getLocale(),
        $format,
        IntlDateFormatter::NONE
    );

    if ($transPattern !== null) {
        $formatter->setPattern(osu_trans("common.datetime.{$transPattern}.php"));
    } elseif ($pattern !== null) {
        $formatter->setPattern($pattern);
    }

    return $formatter->format($datetime);
}

function i18n_date_auto(DateTimeInterface $date, string $skeleton): string
{
    $locale = App::getLocale();
    $generator = new IntlDatePatternGenerator($locale);
    $pattern = $generator->getBestPattern($skeleton);

    return IntlDateFormatter::formatObject($date, $pattern, $locale);
}

function i18n_number_format($number, $style = null, $pattern = null, $precision = null, $locale = null)
{
    if ($number === null) {
        return null;
    }

    if ($style === null && $pattern === null && $precision === null) {
        static $formatters = [];
        $locale ??= App::getLocale();
        $formatter = $formatters[$locale] ??= new NumberFormatter($locale, NumberFormatter::DEFAULT_STYLE);
    } else {
        $formatter = new NumberFormatter(
            $locale ?? App::getLocale(),
            $style ?? NumberFormatter::DEFAULT_STYLE,
            $pattern
        );

        if ($precision !== null) {
            $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $precision);
        }
    }

    return $formatter->format($number);
}

function open_image($path, $dimensions = null)
{
    if ($dimensions === null) {
        $dimensions = read_image_properties($path);
    }

    if (!isset($dimensions[2]) || !is_int($dimensions[2])) {
        return;
    }

    try {
        $image = null;

        switch ($dimensions[2]) {
            case IMAGETYPE_GIF:
                $image = imagecreatefromgif($path);
                break;
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($path);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($path);
                break;
        }

        return null_if_false($image);
    } catch (ErrorException $_e) {
        // do nothing
    }
}

function json_collection($model, TransformerAbstract|callable $transformer, array|string|null $includes = null)
{
    $manager = new League\Fractal\Manager(new App\Libraries\Transformers\ScopeFactory());
    if ($includes !== null) {
        $manager->parseIncludes($includes);
    }
    $manager->setSerializer(new App\Serializers\ApiSerializer());

    // we're using collection instead of item here, so we can peek at the items beforehand
    $collection = new League\Fractal\Resource\Collection($model, $transformer);

    return $manager->createData($collection)->toArray();
}

function json_encode_safe($object, int $flags = 0): string|false
{
    return json_encode($object, $flags | JSON_HEX_TAG);
}

function json_item($model, TransformerAbstract|callable $transformer, array|string|null $includes = null)
{
    return json_collection([$model], $transformer, $includes)[0] ?? null;
}

function json_options(mixed $current, iterable $items, ?callable $transformer = null): array
{
    $transformer ??= new App\Transformers\SelectOptionTransformer();

    return [
        'currentItem' => $current === null ? null : json_item($current, $transformer),
        'items' => json_collection($items, $transformer),
    ];
}

function fast_imagesize(string $url, ?string $logErrorId = null): ?array
{
    $cached = fast_imagesize_cache_get($url);

    return $cached[0]
        ? $cached[1]
        : fast_imagesize_cache_put($url, $logErrorId);
}

function fast_imagesize_cache_get(string $url): array
{
    $value = Cache::get("imageSize:{$url}");

    $isCached = $value !== null;

    return [$isCached, null_if_false($value)];
}

function fast_imagesize_cache_put(string $url, ?string $logErrorId = null): ?array
{
    static $oneMonthInSeconds = 30 * 24 * 60 * 60;

    $value = imagesize($url, $logErrorId) ?? false;

    Cache::put("imageSize:{$url}", $value, $oneMonthInSeconds);

    return null_if_false($value);
}

function imagesize(string $url, ?string $logErrorId = null): ?array
{
    return datadog_timing(
        fn () => imagesize_exec($url, $logErrorId),
        'imagesize',
        [],
        ['url' => $url, 'log_error_id' => $logErrorId],
    );
}

function imagesize_exec(string $url, ?string $logErrorId = null): ?array
{
    try {
        $data = (new GuzzleHttp\Client())->request('GET', $url, [
            'headers' => ['range' => 'bytes=0-32768'],
            'timeout' => 10,
        ])->getBody()->getContents();

        $ret = read_image_properties_from_string($data);
    } catch (\Throwable $e) {
        // ignore (or log) error and continue
    }

    if (isset($ret)) {
        return $ret;
    }

    if ($logErrorId !== null) {
        log_error(new FastImagesizeFetchException(previous: $e ?? null), [
            'error_id' => $logErrorId,
            'url' => $url,
        ]);
    }

    return null;
}

function get_arr($input, $callback = null)
{
    if (is_array($input)) {
        if ($callback === null) {
            return $input;
        }

        $result = [];
        foreach ($input as $value) {
            $casted = call_user_func($callback, $value);

            if ($casted !== null) {
                $result[] = $casted;
            }
        }

        return $result;
    }
}

function get_bool($string)
{
    if (is_bool($string)) {
        return $string;
    } elseif ($string === 1 || $string === '1' || $string === 'on' || $string === 'true') {
        return true;
    } elseif ($string === 0 || $string === '0' || $string === 'false') {
        return false;
    }
}

/*
 * Parses a string. If it's not an empty string or null,
 * return parsed float value of it, otherwise return null.
 */
function get_float($string)
{
    if (present($string) && is_scalar($string)) {
        return (float) $string;
    }
}

/*
 * Parses a string. If it's not an empty string or null,
 * return parsed integer value of it, otherwise return null.
 */
function get_int($string)
{
    if (present($string) && is_scalar($string)) {
        return (int) $string;
    }
}

function get_length_seconds($string): ?array
{
    static $scales = [
        'ms' => 0.001,
        's' => 1,
        'm' => 60,
        'h' => 3600,
    ];

    static $patterns = [
        '/^((?<hours>\d+):)?(?<minutes>\d+):(?<seconds>\d+)$/',
        '/^((?<hours>\d+(\.\d+)?)h)?((?<minutes>\d+(\.\d+)?)m)?((?<seconds>\d+(\.\d+)?)s)?((?<milliseconds>\d+(\.\d+)?)ms)?$/',
        '/^(?<seconds>\d+(\.\d+)?)$/',
    ];

    $string = get_string($string);

    if ($string === null) {
        return null;
    }

    $time = null;
    $minScale = 3600000;

    foreach ($patterns as $pattern) {
        $match = preg_match($pattern, $string, $matches);
        if ($match !== 1) {
            continue;
        }

        $time ??= 0;

        if (isset($matches['milliseconds'])) {
            $scale = $scales['ms'];
            $minScale = min($minScale, $scale);
            $time += get_float($matches['milliseconds']) * $scale;
        }

        if (isset($matches['seconds'])) {
            $scale = $scales['s'];
            $minScale = min($minScale, $scale);
            $time += get_float($matches['seconds']) * $scale;
        }

        if (isset($matches['minutes'])) {
            $scale = $scales['m'];
            $minScale = min($minScale, $scale);
            $time += get_float($matches['minutes']) * $scale;
        }

        if (isset($matches['hours'])) {
            $scale = $scales['h'];
            $minScale = min($minScale, $scale);
            $time += get_float($matches['hours']) * $scale;
        }

        break;
    }

    return ['value' => $time, 'min_scale' => $minScale];
}

function get_file($input)
{
    if ($input instanceof Symfony\Component\HttpFoundation\File\UploadedFile) {
        return $input->getRealPath();
    }
}

function get_string($input)
{
    if (is_scalar($input)) {
        return (string) $input;
    }
}

function get_string_split($input)
{
    return get_arr(
        explode("\n", strtr(get_string($input), ["\r\n" => "\n", "\r" => "\n"])),
        fn ($item) => presence(trim_unicode($item)),
    );
}

function get_class_basename($className)
{
    return substr($className, strrpos($className, '\\') + 1);
}

function get_class_namespace($className)
{
    return substr($className, 0, strrpos($className, '\\'));
}

function sanitize_filename($file)
{
    $file = mb_ereg_replace('[^\w\s\d\-_~,;\[\]\(\).]', '', $file);
    $file = mb_ereg_replace('[\.]{2,}', '.', $file);

    return $file;
}

function deltree($dir)
{
    $files = array_diff(scandir($dir), ['.', '..']);
    foreach ($files as $file) {
        is_dir("$dir/$file") ? deltree("$dir/$file") : unlink("$dir/$file");
    }

    return rmdir($dir);
}

function get_param_value($input, $type)
{
    switch ($type) {
        case 'any':
            return $input;
        case 'array':
            return get_arr($input);
        case 'bool':
        case 'boolean':
            return get_bool($input);
        case 'int':
            return get_int($input);
        case 'file':
            return get_file($input);
        case 'number':
        case 'float':
            return get_float($input);
        case 'length':
            return get_length_seconds($input);
        case 'string':
            return get_string($input);
        case 'string_split':
            return get_string_split($input);
        case 'string[]':
            return get_arr($input, 'get_string');
        case 'int[]':
            return get_arr($input, 'get_int');
        case 'time':
            return parse_time_to_carbon($input);
        case 'timestamp':
            return parse_time_to_timestamp($input);
        default:
            return presence(get_string($input));
    }
}

function get_params($input, $namespace, $keys, $options = [])
{
    if ($namespace !== null) {
        $input = array_get($input, $namespace);
    }

    $params = [];

    $options['null_missing'] ??= false;

    if (!Arr::accessible($input) && $options['null_missing']) {
        $input = [];
    }

    if (Arr::accessible($input)) {
        foreach ($keys as $keyAndType) {
            $keyAndType = explode(':', $keyAndType);

            $key = $keyAndType[0];
            $type = $keyAndType[1] ?? null;

            if (array_has($input, $key)) {
                $value = get_param_value(array_get($input, $key), $type);
                array_set($params, $key, $value);
            } else {
                if ($options['null_missing']) {
                    array_set($params, $key, null);
                }
            }
        }
    }

    return $params;
}

/**
 * @template T
 * @param T[]|Illuminate\Support\Collection<T> $array
 * @return T|null
 */
function array_rand_val($array)
{
    if ($array instanceof Illuminate\Support\Collection) {
        $array = $array->all();
    }

    if (count($array) === 0) {
        return null;
    }

    return $array[array_rand($array)];
}

/**
 * Just like original builder's "pluck" but with actual casting.
 * I mean "lists" in 5.1 which then replaced by replaced "pluck"
 * function. I mean, they deprecated the "pluck" function in 5.1
 * and then goes on changing what the function does.
 *
 * If need to pluck for all rows, just call `select()` on the class.
 */
function model_pluck($builder, $key, $class = null)
{
    if ($class) {
        $selectKey = (new $class())->qualifyColumn($key);
    }

    $result = [];

    foreach ($builder->select($selectKey ?? $key)->get() as $el) {
        $result[] = $el->$key;
    }

    return $result;
}

function null_if_false($value)
{
    return $value === false ? null : $value;
}

// TODO: more specific argument type
// This sometimes receives Carbon\Carbon instance instead of string
function parse_db_time(mixed $value): ?Carbon\Carbon
{
    return $value === null
        ? null
        : Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $value);
}

function parse_time_to_carbon($value)
{
    if (!present($value)) {
        return;
    }

    if (is_numeric($value)) {
        try {
            return Carbon\Carbon::createFromTimestamp($value);
        } catch (Carbon\Exceptions\InvalidFormatException $_e) {
            return;
        }
    }

    if (is_string($value)) {
        try {
            return Carbon\Carbon::parse($value);
        } catch (Exception $_e) {
            return;
        }
    }

    if ($value instanceof Carbon\Carbon) {
        return $value;
    }

    if ($value instanceof DateTimeInterface) {
        return Carbon\Carbon::instance($value);
    }

    if ($value instanceof Carbon\CarbonImmutable) {
        return $value->toMutable();
    }
}

function parse_time_to_timestamp(mixed $value): ?int
{
    return parse_time_to_carbon($value)?->timestamp;
}

function format_duration_for_display(int $seconds)
{
    return floor($seconds / 60).':'.str_pad((string) ($seconds % 60), 2, '0', STR_PAD_LEFT);
}

// Converts a standard image url to a retina one
// e.g. https://local.host/test.jpg -> https://local.host/test@2x.jpg
function retinaify($url)
{
    return preg_replace('/(\.[^.]+)$/', '@2x\1', $url);
}

function priv_check($ability, $object = null)
{
    return priv_check_user(Auth::user(), $ability, $object);
}

function priv_check_user($user, $ability, $object = null)
{
    return app()->make('OsuAuthorize')->doCheckUser($user, $ability, $object);
}

// Used to generate x,y pairs for fancy-chart.coffee
function array_to_graph_json(array $array, string $fieldName): array
{
    $ret = [];

    foreach ($array as $index => $item) {
        $ret[] = [
            'x' => $index,
            'y' => $item[$fieldName],
        ];
    }

    return $ret;
}

// Fisher-Yates
function seeded_shuffle(array|Collection &$items, int $seed = 0)
{
    mt_srand($seed);
    for ($i = count($items) - 1; $i > 0; $i--) {
        $j = mt_rand(0, $i);
        $tmp = $items[$i];
        $items[$i] = $items[$j];
        $items[$j] = $tmp;
    }
    mt_srand();
}

function set_opengraph($model, ...$options)
{
    $className = str_replace('App\Models', 'App\Libraries\Opengraph', $model::class).'Opengraph';

    Request::instance()->attributes->set('opengraph', (new $className($model, ...$options))->get());
}

function first_paragraph($html, $split_on = "\n")
{
    $text = strip_tags($html);
    $match_pos = strpos($text, $split_on);

    return $match_pos === false ? $text : substr($text, 0, $match_pos);
}

// e.g. 100634983048665 -> 100.63 trillion
function suffixed_number_format(float|int $number, ?string $locale = null): string
{
    $locale ??= App::getLocale();

    static $formatters = [];

    if (!isset($formatters[$locale])) {
        $formatters[$locale] = new NumberFormatter($locale, NumberFormatter::PADDING_POSITION);
        $formatters[$locale]->setAttribute(NumberFormatter::FRACTION_DIGITS, 2);
        $formatters[$locale]->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, 0);
    }

    return $formatters[$locale]->format($number);
}

function suffixed_number_format_tag($number)
{
    return "<span title='".i18n_number_format($number)."'>".suffixed_number_format($number).'</span>';
}

// formats a number as a percentage with a fixed number of precision
// e.g.: 0.983 -> 98.30%
function format_percentage($number, $precision = 2)
{
    // the formatter assumes decimal number while the function receives percentage number.
    return i18n_number_format($number, NumberFormatter::PERCENT, null, $precision);
}

// shorthand to return the filename of an open stream/handle
function get_stream_filename($handle)
{
    $meta = stream_get_meta_data($handle);

    return $meta['uri'];
}

// Performs a HEAD request to the given url and checks the http status code.
// Returns true on status 200, otherwise false (note: doesn't support redirects/etc)
function check_url(string $url): bool
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_HEADER => true,
        CURLOPT_NOBODY => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    curl_exec($ch);

    return curl_errno($ch) === 0 && curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200;
}

function mini_asset(string $url): string
{
    $baseUrl = $GLOBALS['cfg']['filesystems']['disks']['s3']['base_url'];
    $miniUrl = $GLOBALS['cfg']['filesystems']['disks']['s3']['mini_url'];

    return isset($baseUrl, $miniUrl)
        ? preg_replace('#^'.preg_quote($baseUrl, '#').'#', $miniUrl, $url)
        : $url;
}

function section_to_hue_map($section): int
{
    static $colourToHue = [
        'blue' => 200,
        'darkorange' => 20,
        'green' => 115,
        'orange' => 45,
        'pink' => 333,
        'purple' => 255,
        'red' => 0,
    ];

    static $sectionMapping = [
        'admin' => 'red',
        'beatmaps' => 'blue',
        'community' => 'pink',
        'error' => 'pink',
        'help' => 'orange',
        'home' => 'purple',
        'multiplayer' => 'pink',
        'rankings' => 'green',
        'store' => 'darkorange',
        'user' => 'pink',
    ];

    return $colourToHue[$sectionMapping[$section] ?? 'pink'];
}

function search_error_message(?\Throwable $e): ?string
{
    if ($e === null) {
        return null;
    }

    $basename = snake_case(get_class_basename(get_class($e)));
    $key = "errors.search.{$basename}";
    $text = osu_trans($key);

    return $text === $key ? osu_trans('errors.search.default') : $text;
}

/**
 * Gets the path to a versioned resource.
 *
 * @throws Exception
 */
function unmix(string $resource): HtmlString
{
    return app('assets-manifest')->src($resource);
}

/**
 * Get an instance of the named migration.
 */
function migration(string $name): Migration
{
    return require database_path("migrations/{$name}.php");
}

function has_viewed_wrapped(): bool
{
    return request_attribute_remember('wrapped', function () {
        $user = Auth::user();

        return $user->user_regdate->year <= $GLOBALS['cfg']['osu']['user']['wrapped_year'] && UserSummary::hasViewed($user->getKey());
    });
}
