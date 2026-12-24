<?php

/**
 * YandexGarland — SMF integration and settings
 *
 * @package YandexGarland
 * @version 1.3.5
 * @copyright mamavrn.ru
 * @link https://github.com/realdigger/SMF-Yandex-Garland
 * @license https://creativecommons.org/licenses/by-sa/3.0/ CC BY-SA 3.0
 */

if (!defined('SMF')) {
    die('Hacking attempt...');
}

function load_garland_hooks()
{
    add_integration_function('integrate_load_theme', 'garland_load_theme', false);
    add_integration_function('integrate_general_mod_settings', 'garland_settings', false);
}

function garland_load_theme()
{
    global $context, $modSettings, $settings, $smcFunc;

    // Simple SMF responses do not render the full HTML theme.
    if (empty($context['template_layers']) || ($html_layer = array_search('html', $context['template_layers'], true)) === false) {
        return;
    }

    // SMF 2.1 lists installed mods itself. SMF 2.0 prepares Credits after loading the theme.
    $legacy_credits = !defined('SMF_FULL_VERSION') && $context['current_action'] === 'credits';
    $mobile = isset($_SERVER['HTTP_USER_AGENT']) && preg_match('~Android|iPhone|iPod|iPad|IEMobile|Windows Phone|BlackBerry|Opera Mini~i', $_SERVER['HTTP_USER_AGENT']);
    $enabled = !empty($modSettings['yandexgarland_modenable']) && (!empty($modSettings['yandexgarland_mobileenable']) || !$mobile);

    if (!$enabled && !$legacy_credits) {
        return;
    }

    loadTemplate('YandexGarland');
    if ($legacy_credits && !in_array('yandex_garland_credits', $context['template_layers'], true)) {
        array_splice($context['template_layers'], $html_layer + 1, 0, 'yandex_garland_credits');
    }

    if (!$enabled || in_array('yandex_garland', $context['template_layers'], true)) {
        return;
    }

    array_splice($context['template_layers'], $html_layer + 1, 0, 'yandex_garland');
    $theme_url = $smcFunc['htmlspecialchars'](rtrim($settings['default_theme_url'], '/'), ENT_QUOTES);
    $script_url = $theme_url . '/scripts/yandexgarland/balls/';
    $context['html_headers'] .= '
        <link rel="stylesheet" type="text/css" href="' . $theme_url . '/css/yandexgarland/garland.css?v=1.3.5" />
        <script type="text/javascript" defer="defer" src="' . $script_url . 'newyear.js"></script>';

    $context['yandex_garland'] = array(
        'audio_url' => $script_url . 'audio/',
        'sound' => (int) !empty($modSettings['yandexgarland_allsoundenable']),
        'keyboard' => (int) !empty($modSettings['yandexgarland_soundenable']),
    );
}

function garland_settings(&$config_vars)
{
    loadLanguage('YandexGarland/YandexGarland');
    $config_vars[] = array('title', 'yandexgarland_name');
    $config_vars[] = array('check', 'yandexgarland_modenable');
    $config_vars[] = array('check', 'yandexgarland_mobileenable');
    $config_vars[] = array('check', 'yandexgarland_allsoundenable');
    $config_vars[] = array('check', 'yandexgarland_soundenable');
}
