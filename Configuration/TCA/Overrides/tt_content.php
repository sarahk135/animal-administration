<?php

declare(strict_types=1);
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
ExtensionUtility::registerPlugin(
    'AnimalAdministration',
    'AnimalList',
    'Animal List',
    'ext-animal-administration-plugin',
    'plugins',
    'Shows all animals (filtert by status and animal type)',
    'FILE:EXT:animal_administration/Configuration/FlexForms/AnimalAdministrationFlexform.xml',
);

ExtensionUtility::registerPlugin(
    'AnimalAdministration',
    'AnimalDetailview',
    'Animal Detailview',
    'ext-animal-administration-plugin',
    'plugins',
    'Shows details of a specific animal',

);
