<?php

/**
 * Checks which booking links the extension accepts. Run: php tests/helper.php
 *
 * @copyright   (C) 2026 Rathly LLC <https://www.smarfle.com>
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

\define('_JEXEC', 1);
require __DIR__ . '/../src/mod_smarflebooking/src/Helper/SmarflebookingHelper.php';

use Smarfle\Module\Smarflebooking\Site\Helper\SmarflebookingHelper;

$form  = 'https://www.smarfle.com/embed/book/my-shop?utm_source=joomla&utm_medium=extension';
$cases = [
    ['https://www.smarfle.com/p/my-shop/book', $form],
    ['  https://smarfle.com/p/My-Shop/book?x=1 ', $form],
    ['www.smarfle.com/w/my-shop', $form],
    ['https://www.smarfle.com/embed/book/my-shop#top', $form],
    ['', ''],
    ['my-shop', ''],
    ['https://www.smarfle.com/pricing', ''],
    ['https://evil.example/smarfle.com/p/my-shop/book', ''],
    ['https://smarfle.com.evil.example/p/my-shop/book', ''],
    ['javascript:alert(1)//smarfle.com/p/x', ''],
    ['https://www.smarfle.com/p/my-shop"onload="x', ''],
];
$failed = 0;

foreach ($cases as [$link, $expected]) {
    $got = SmarflebookingHelper::formUrl($link);

    if ($got !== $expected) {
        $failed++;
        echo "FAILED: {$link}\n  expected {$expected}\n  got      {$got}\n";
    }
}

echo $failed ? "{$failed} failed\n" : \count($cases) . " link checks passed\n";
exit($failed ? 1 : 0);
