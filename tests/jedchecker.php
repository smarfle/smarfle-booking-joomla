<?php

/**
 * Runs Joomla's own JED Checker on the zip file. Needs a Joomla site with the checker installed:
 * php jedchecker.php /var/www/html /path/to/mod_smarflebooking_v1.0.0.zip
 *
 * @copyright   (C) 2026 Rathly LLC <https://www.smarfle.com>
 * @license     GNU General Public License version 2 or later; see LICENSE
 */

use Joomla\CMS\Factory;
use Joomla\Component\Jedchecker\Administrator\Api\CheckerApi;

const _JEXEC = 1;
[, $site, $zip] = $argv;
$_SERVER['HTTP_HOST'] = 'localhost';
\define('JPATH_BASE', $site);
require_once JPATH_BASE . '/includes/defines.php';
require_once JPATH_BASE . '/includes/framework.php';

$container = Factory::getContainer();
$container->alias('session', 'session.cli')
    ->alias('JSession', 'session.cli')
    ->alias(\Joomla\CMS\Session\Session::class, 'session.cli')
    ->alias(\Joomla\Session\Session::class, 'session.cli')
    ->alias(\Joomla\Session\SessionInterface::class, 'session.cli');
Factory::$application = $container->get(\Joomla\Console\Application::class);
require_once JPATH_LIBRARIES . '/namespacemap.php';
(new JNamespacePsr4Map())->load();
Factory::getApplication()->getLanguage()->load('com_jedchecker', JPATH_ADMINISTRATOR);

$result = CheckerApi::check($zip, '/tmp');

if (!$result['success']) {
    exit('The checker could not run: ' . $result['error'] . "\n");
}

$bad = 0;

foreach ($result['rules'] as $rule) {
    $count = $rule['data']['count'];

    // The one expected remark: the page part holds a frame, which is the booking form itself.
    if ($rule['id'] === 'Jamss' && $count['warning'] === 1 && str_contains(json_encode($rule['data']['issues']), 'IFRAME element')) {
        $count['warning'] = 0;
        echo "expected remark: the booking form is a frame\n";
    }

    $bad += $count['error'] + $count['warning'] + $count['compatibility'] + ($rule['error'] !== '' ? 1 : 0);
    echo "{$rule['id']}: {$count['error']} errors, {$count['warning']} warnings, {$count['compatibility']} compatibility, {$count['notice']} notices {$rule['error']}\n";

    foreach ($rule['data']['issues'] as $issue) {
        $line = strip_tags(json_encode($issue, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        if (!preg_match('/"(info|passed)"/i', $line)) {
            echo "   {$line}\n";
        }
    }
}

echo $result['rules'] && !$bad ? "JED Checker: clean\n" : "JED Checker: {$bad} problems\n";
exit($result['rules'] && !$bad ? 0 : 1);
