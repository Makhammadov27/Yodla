<?php

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\Url;

function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/', array $query = []): string
{
    $link = Url::base() . '/' . ltrim($path, '/');
    if ($query) {
        $link .= '?' . http_build_query($query);
    }
    return $link === '' ? '/' : $link;
}

function asset(string $path): string
{
    $file = BASE_PATH . '/public/assets/' . $path;
    $version = is_file($file) ? filemtime($file) : 1;
    return url('assets/' . $path) . '?v=' . $version;
}

function redirect(string $path, array $query = []): never
{
    header('Location: ' . url($path, $query), true, 303);
    exit;
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

function user(): ?array
{
    return Auth::user();
}

function flash(string $type, string $text): void
{
    Session::flash($type, $text);
}

function qs(array $changes = []): string
{
    $params = array_merge($_GET, $changes);
    $params = array_filter($params, fn ($v) => $v !== null && $v !== '');
    return $params ? '?' . http_build_query($params) : '';
}

function sort_link(string $column, string $label, string $current, string $dir): string
{
    $nextDir = ($current === $column && $dir === 'asc') ? 'desc' : 'asc';
    $arrow = '';
    if ($current === $column) {
        $arrow = $dir === 'asc' ? ' ↑' : ' ↓';
    }
    return '<a href="' . e(qs(['sort' => $column, 'dir' => $nextDir, 'page' => null])) . '">' . e($label) . $arrow . '</a>';
}

function fmt_date(?string $value, bool $withTime = false): string
{
    if (!$value) {
        return '—';
    }
    $ts = strtotime($value);
    return $ts ? date($withTime ? 'd.m.Y H:i' : 'd.m.Y', $ts) : '—';
}

function fmt_size(int $bytes): string
{
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . ' MB';
    }
    return max(1, (int) round($bytes / 1024)) . ' KB';
}

function days_label(int $days): string
{
    if ($days === 0) {
        return 'bugun';
    }
    if ($days < 0) {
        return abs($days) . ' kun kechikkan';
    }
    return $days === 1 ? 'ertaga' : $days . ' kundan keyin';
}

function icon(string $name): string
{
    return '<svg class="icon" aria-hidden="true" focusable="false"><use href="' . asset('img/icons.svg') . '#' . e($name) . '"></use></svg>';
}

/** To‘plam rasmi: tanlangani yoki tilga mos shahar surati. $sizes — rasmning ekrandagi kengligi. */
function cover(array $deck, string $sizes, bool $lazy = true): string
{
    $name = $deck['cover'] ?? '';
    if (!isset(App\Models\Deck::COVERS[$name])) {
        $name = isset(App\Models\Deck::LANGUAGES[$deck['language']]) ? $deck['language'] : 'en';
    }
    $small = e(asset("img/rasm/$name-640.webp"));
    $large = e(asset("img/rasm/$name.webp"));
    return '<img src="' . $small . '" srcset="' . $small . ' 640w, ' . $large . ' 1280w" sizes="' . e($sizes)
        . '" width="1280" height="720" alt=""' . ($lazy ? ' loading="lazy"' : '') . '>';
}

function fmt_day(string $date): string
{
    $months = ['yanvar', 'fevral', 'mart', 'aprel', 'may', 'iyun', 'iyul', 'avgust', 'sentabr', 'oktabr', 'noyabr', 'dekabr'];
    $ts = strtotime($date);
    return date('j', $ts) . '-' . $months[(int) date('n', $ts) - 1];
}

function percent(int|string|null $part, int|string|null $total): int
{
    return (int) $total > 0 ? (int) round((int) $part / (int) $total * 100) : 0;
}

function csrf_button(string $action, string $label, string $class = 'btn btn-quiet', ?string $confirm = null): string
{
    return '<form method="post" action="' . e(url($action)) . '"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>'
        . csrf_field() . '<button class="' . e($class) . '">' . $label . '</button></form>';
}

function field_error(array $errors, string $field): string
{
    return isset($errors[$field])
        ? '<p class="field-error" id="' . e($field) . '-error">' . e($errors[$field]) . '</p>'
        : '';
}

function field_attrs(array $errors, string $field): string
{
    return ' id="' . e($field) . '" name="' . e($field) . '"'
        . (isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="' . e($field) . '-error"' : '');
}

function options(array $items, mixed $selected, ?string $empty = null): string
{
    $html = $empty !== null ? '<option value="">' . e($empty) . '</option>' : '';
    foreach ($items as $value => $label) {
        $html .= '<option value="' . e($value) . '"' . ((string) $value === (string) $selected ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    return $html;
}
