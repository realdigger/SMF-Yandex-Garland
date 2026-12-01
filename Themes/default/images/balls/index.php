<?php

/**
 * YandexGarland - Redirect requests for the image directory.
 *
 * @package YandexGarland
 * @version 1.3.4
 * @copyright mamavrn.ru
 * @link https://github.com/realdigger/SMF-Yandex-Garland
 * @license https://creativecommons.org/licenses/by-sa/3.0/ CC BY-SA 3.0
 */

// Try to handle it with the upper level index.php. (it should know what to do.)
if (file_exists(dirname(dirname(__FILE__)) . '/index.php'))
	include (dirname(dirname(__FILE__)) . '/index.php');
else
	exit;

?>