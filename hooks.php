<?php

/**
 * YandexGarland — Register and remove the integration hooks in Package Manager
 *
 * @package YandexGarland
 * @version 1.3.4
 * @copyright mamavrn.ru
 * @link https://github.com/realdigger/SMF-Yandex-Garland
 * @license https://creativecommons.org/licenses/by-sa/3.0/ CC BY-SA 3.0
 */

if (!defined('SMF')) {
    die('Hacking attempt...');
}

global $context;

$hooks = array(
    'integrate_pre_include' => '$sourcedir/Subs-YandexGarland.php',
    'integrate_pre_load' => 'load_garland_hooks'
);

if (!empty($context['uninstalling'])) {
    $call = 'remove_integration_function';
} else {
    $call = 'add_integration_function';
}

foreach ($hooks as $hook => $function) {
    $call($hook, $function);
}
