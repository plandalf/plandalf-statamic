<?php

use Plandalf\Statamic\Elements;

require __DIR__.'/../src/Elements.php';

$count = 0;
function check(bool $condition, string $case): void
{
    global $count;
    if (! $condition) {
        throw new RuntimeException($case);
    }
    $count++;
}

$renderer = new Elements;
foreach (['checkout', 'embed', 'timer'] as $type) {
    check($renderer->render($type, ['slug' => '  ']) === '', "empty $type");
    $markup = $renderer->render($type, ['slug' => '"><b>', 'label' => '<b>', 'class' => '"', 'size' => '<b>', 'timer' => '<b>']);
    check(! str_contains($markup, '<b>') && str_contains($markup, '&quot;&gt;'), "escape $type");
    check(substr_count($renderer->inject($markup), 'plandalf-sdk.js') === 1, "load $type");
}
foreach (['checkout' => ['modal', 'slideout', 'bottom', 'fullscreen'], 'timer' => ['inline', 'bar', 'banner']] as $type => $frames) {
    foreach ([...$frames, 'invalid'] as $frame) {
        $expected = $frame === 'invalid' ? $frames[0] : $frame;
        check(str_contains($renderer->render($type, compact('frame') + ['slug' => 'item']), 'data-plandalf-frame="'.$expected.'"'), "$type $frame");
    }
}
check(str_contains($renderer->render('checkout', ['slug' => 'a']), ' class="button"'), 'default class');
check(! str_contains($renderer->render('checkout', ['slug' => 'a', 'class' => '  ']), ' class='), 'empty class');
check(str_contains($renderer->render('checkout', ['slug' => 'a', 'class' => 'buy now"']), ' class="buy now&quot;"'), 'custom class');
$test = new Elements(['mode' => 'test', 'sitewide' => true, 'host' => 'shop.plandalf.dev']);
check(str_contains($test->render('embed', ['slug' => 'a', 'mode' => 'invalid']), 'mode="test"'), 'default');
check(str_contains($test->render('checkout', ['slug' => 'a', 'mode' => 'live']), 'mode="live"'), 'override');
foreach (['plandalf.dev', 'bad.plandalf.dev.evil', 'https://shop.plandalf.dev', '-x.plandalf.dev', 'shop.plandalf.dev/', 'a..plandalf.dev', 'x".plandalf.dev', "a.plandalf.dev\n"] as $host) {
    check((new Elements(['host' => $host, 'sitewide' => true]))->inject('abc') === 'abc', 'invalid host');
}
check($renderer->inject('abc') === 'abc', 'opt in');
$page = $test->inject('<body></body>', 'a"b');
check($page === '<body><script async nonce="a&quot;b" src="https://shop.plandalf.dev/js/plandalf-sdk.js"></script></body>', 'sitewide CSP');
check($test->inject($page) === $page, 'idempotent');

if (getenv('CHECK_SANDBOX')) {
    foreach ([(int) (getenv('PD_PORT_6') ?: 8766), (int) (getenv('PD_PORT_5') ?: 18765)] as $port) {
        foreach (['/', '/bard', '/demo', '/demo-blade', '/plain'] as $route) {
            $body = file_get_contents("http://127.0.0.1:$port$route");
            check($body !== false && substr_count($body, '<script async src="https://admin.plandalf.dev/js/plandalf-sdk.js"></script>') === ($route === '/plain' ? 0 : 1), "$port $route script");
            if ($route === '/plain') {
                continue;
            }
            if (str_starts_with($route, '/bard') || $route === '/') {
                check(str_contains($body, $route === '/' ? '<!-- Replicator -->' : '<!-- Bard -->'), 'fieldset');
            }
            foreach (['<button type="button" class="button" data-plandalf-present="course" data-plandalf-mode="test" data-plandalf-frame="slideout" data-plandalf-size="large" data-plandalf-apply-promo="summer">Buy course</button>', '<div data-plandalf-mount="course" data-plandalf-mode="test"></div>', '<div data-plandalf-promo="summer" data-plandalf-frame="bar"></div>'] as $expected) {
                check(substr_count($body, $expected) === 1, "$port $route $expected");
            }
        }
    }
}
echo "$count checks passed\n";
