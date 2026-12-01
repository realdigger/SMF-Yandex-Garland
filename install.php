<?php

/**
 * YandexGarland — Initialize missing settings during package installation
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

global $modSettings;

$yandex_garland_defaults = array(
    'yandexgarland_modenable' => '1',
    'yandexgarland_allsoundenable' => '1',
    'yandexgarland_soundenable' => '1',
    'yandexgarland_mobileenable' => '1',
);
$yandex_garland_missing = array_diff_key($yandex_garland_defaults, $modSettings);
if (!empty($yandex_garland_missing)) {
    updateSettings($yandex_garland_missing);
}
