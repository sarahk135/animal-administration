<?php

return [
    'ctrl' => [
        'title' => 'Tierarten',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'searchFields' => 'title',
        'typeicon_classes' => [
            'default' => 'actions-brand-typo3',
        ],
    ],
    'columns' => [
        'title' => [
            'label' => 'Name',
            'config' => [
                'type' => 'input',
                'eval' => 'trim,required',
            ],
        ],
    ],
    'types' => [
        '1' => ['showitem' => 'title'],
    ],
];
