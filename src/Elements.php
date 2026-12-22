<?php

namespace Plandalf\Statamic;

final class Elements
{
    public function __construct(private array $settings = []) {}

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function render(string $type, array $params): string
    {
        $params = array_filter($params, 'is_string');
        $slug = trim($params['slug'] ?? '');
        if ($slug === '') {
            return '';
        }

        $mode = $params['mode'] ?? '';
        if (! in_array($mode, ['live', 'test'], true)) {
            $mode = ($this->settings['mode'] ?? '') === 'test' ? 'test' : 'live';
        }

        $frame = $params['frame'] ?? '';
        $attrs = match ($type) {
            'checkout' => [
                'present' => $slug, 'mode' => $mode,
                'frame' => in_array($frame, ['modal', 'slideout', 'bottom', 'fullscreen'], true) ? $frame : 'modal',
                'size' => $params['size'] ?? '',
                'apply-promo' => $params['timer'] ?? '',
            ],
            'embed' => ['mount' => $slug, 'mode' => $mode],
            'timer' => [
                'promo' => $slug,
                'frame' => in_array($frame, ['inline', 'bar', 'banner'], true) ? $frame : 'inline',
            ],
        };

        $html = '';
        foreach ($attrs as $key => $value) {
            if ($value !== '') {
                $html .= ' data-plandalf-'.$key.'="'.self::escape($value).'"';
            }
        }

        if ($type === 'checkout') {
            $class = trim($params['class'] ?? 'button');
            $class = $class !== '' ? ' class="'.self::escape($class).'"' : '';

            return '<button type="button"'.$class.$html.'>'.self::escape($params['label'] ?? 'Buy now').'</button>';
        }

        return '<div'.$html.'></div>';
    }

    public function inject(string $html, ?string $nonce = null): string
    {
        $host = $this->settings['host'] ?? 'admin.plandalf.dev';
        if (! is_string($host) || strlen($host) > 253 || ! preg_match('/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+plandalf\.dev\z/i', $host)) {
            return $html;
        }

        if (($this->settings['sitewide'] ?? false) !== true && ! preg_match('/<(?:button|div)\b[^>]*\sdata-plandalf-(?:present|mount|promo)=/i', $html)) {
            return $html;
        }

        if (preg_match('~<script\b[^>]*\bsrc\s*=\s*["\']https://[\w.-]+\.plandalf\.dev/js/plandalf-sdk\.js\b~i', $html)) {
            return $html;
        }

        $nonceAttr = $nonce ? ' nonce="'.self::escape($nonce).'"' : '';
        $script = '<script async'.$nonceAttr.' src="https://'.self::escape($host).'/js/plandalf-sdk.js"></script>';
        $end = strripos($html, '</body>');

        return substr_replace($html, $script, $end === false ? strlen($html) : $end, 0);
    }
}
