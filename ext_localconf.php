<?php

declare(strict_types=1);

defined('TYPO3') or die();

use Aistea\PiplioBackend\Controller\Frontend\InterestWidgetController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

ExtensionUtility::configurePlugin(
    'PiplioBackend',
    'InterestWidget',
    [
        InterestWidgetController::class => 'show,submit',
    ],
    [
        InterestWidgetController::class => 'submit',
    ]
);

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['processDatamapClass'][] = \Aistea\PiplioBackend\Hooks\TaskSaveHook::class;
