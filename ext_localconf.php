<?php

declare(strict_types=1);
use Sarahk135\AnimalAdministration\Controller\AnimalController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
ExtensionUtility::configurePlugin(
    'AnimalAdministration',
    'AnimalList',
    [
        AnimalController::class => 'list',
    ],
    [
        AnimalController::class => '',
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);

ExtensionUtility::configurePlugin(
    'AnimalAdministration',
    'AnimalDetailview',
    [
        AnimalController::class => 'show',
    ],
    [
        AnimalController::class => '',
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);

