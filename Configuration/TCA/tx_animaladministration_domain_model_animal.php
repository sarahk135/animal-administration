<?php

return [
    'ctrl' => [
        'title' => 'Animals',
        'label' => 'name',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'versioningWS' => true,
        'origUid' => 't3_origuid',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'typeicon_classes' => [
            'default' => 'actions-brand-typo3',
        ],
    ],
    'types' => [
        [
            'showitem' => '
                --div--;core.form.tabs:general,
                    name,
                    slug,
                    type,
                    breed,
                    birthday,
                    status,
                    arrivaldate,
                    gender,
                    neutered,
                    description,
                    warning,
                    notice,
                    image,
                --div--;core.form.tabs:language,
                    --palette--;;language,
                --div--;core.form.tabs:access,
                    hidden,--palette--;;access,
                --div--;core.form.tabs:extended,
            ',
        ],
    ],
    'palettes' => [
        'access' => [
            'showitem' => 'starttime;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:starttime_formlabel,endtime;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:endtime_formlabel',
        ],
        'language' => [
            'showitem' => 'sys_language_uid, l10n_parent',
        ],
    ],
    'columns' => [
        'name' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:name',
            'config' => [
                'type' => 'input',
            ],
        ],
        'type' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:type',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_animaladministration_domain_model_animaltype',
                'minitems' => 0,
                'maxitems' => 1,
            ],
        ],
        'breed' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:breed',
            'config' => [
                'type' => 'input',
            ],
        ],
        'birthday' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:birthday',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'default' => 0,
            ],
        ],
        'gender' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:gender',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:unknown',
                        'value' => 0,
                    ],
                    [
                        'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:male',
                        'value' => 1,
                    ],
                    [
                        'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:female',
                        'value' => 2,
                    ],
                ],
            ],
        ],
        'status' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:status',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:status_available', 'available'],
                    ['LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:status_on_hold', 'on_hold'],
                    ['LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:status_missing', 'missing'],
                    ['LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:status_found', 'found'],
                    ['LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:status_adopted', 'adopted'],
                    ['LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:status_deceased', 'deceased']
                ],
                'default' => 'available',
            ],
        ],
        'description' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:description',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 7,
                'enableRichtext' => true,
            ],
        ],
        'warning' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:warning',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 7,
            ],
        ],
        'notice' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:notice',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 7,
            ],
        ],
        'neutered' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:neutered',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:unknown',
                        'value' => 0,
                    ],
                    [
                        'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:yes',
                        'value' => 1,
                    ],
                    [
                        'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:no',
                        'value' => 2,
                    ],
                ],
            ],
        ],
        'arrivaldate' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:arrivalDate',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'default' => 0,
            ],
        ],
        'image' => [
            'exclude' => true,
            'label' => 'LLL:EXT:animal_administration/Resources/Private/Language/locallang.xlf:image',
            'config' => [
                'type' => 'file',
                'maxitems' => 4,
                'appearance' => [
                    'collapseAll' => true,
                    'useSortable' => true,
                    'createNewRelationLinkTitle' => 'Bilder hinzufügen',
                    'enabledControls' => [
                        'hide' => true,
                    ],
                ],
                'allowed' => 'common-image-types',

            ],
        ],
        'slug' => [
            'label' => 'Slug',
            'config' => [
                'type' => 'slug',
                'generatorOptions' => [
                    'fields' => ['name'],
                    'fieldSeparator' => '-',
                    'prefixParentPageSlug' => false,
                    'replacements' => [
                        '/' => '-',
                    ],
                ],
                'fallbackCharacter' => '-',
                'eval' => 'uniqueInSite',
                'default' => '',
            ],
        ],
    ],
];
