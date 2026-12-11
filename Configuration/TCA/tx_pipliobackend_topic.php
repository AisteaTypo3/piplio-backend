<?php
return [
    'ctrl' => [
        'title'            => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.title',
        'label'            => 'title',
        'label_alt'        => 'topic_id',
        'label_alt_force'  => true,
        'tstamp'           => 'tstamp',
        'crdate'           => 'crdate',
        'delete'           => 'deleted',
        'enablecolumns'    => ['disabled' => 'hidden'],
        'security'         => [
            'ignorePageTypeRestriction' => true,
        ],
        'searchFields'     => 'topic_id,title,subtitle',
        'iconfile'         => 'EXT:piplio_backend/Resources/Public/Icons/Extension.svg',
        'default_sortby'   => 'sort_order ASC',
    ],

    'columns' => [
        'hidden' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.hidden',
            'config' => ['type' => 'check', 'renderType' => 'checkboxToggle'],
        ],

        'topic_id' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.topicId',
            'config' => [
                'type'     => 'input',
                'size'     => 30,
                'required' => true,
                'eval'     => 'trim,unique',
            ],
        ],

        'title' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.topicTitle',
            'config' => [
                'type'     => 'input',
                'size'     => 40,
                'required' => true,
                'eval'     => 'trim',
            ],
        ],

        'subtitle' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.subtitle',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'eval' => 'trim',
            ],
        ],

        'color_key' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.colorKey',
            'config' => [
                'type'       => 'select',
                'renderType' => 'selectSingle',
                'items'      => [
                    ['label' => 'numbers20', 'value' => 'numbers20'],
                    ['label' => 'addition20', 'value' => 'addition20'],
                    ['label' => 'subtraction20', 'value' => 'subtraction20'],
                    ['label' => 'numbers100', 'value' => 'numbers100'],
                    ['label' => 'addition100', 'value' => 'addition100'],
                    ['label' => 'subtraction100', 'value' => 'subtraction100'],
                    ['label' => 'make100', 'value' => 'make100'],
                    ['label' => 'bridge100', 'value' => 'bridge100'],
                    ['label' => 'times2_5_10', 'value' => 'times2_5_10'],
                    ['label' => 'times3_4', 'value' => 'times3_4'],
                    ['label' => 'times6_7_8_9', 'value' => 'times6_7_8_9'],
                    ['label' => 'times_mixed', 'value' => 'times_mixed'],
                    ['label' => 'division_intro', 'value' => 'division_intro'],
                    ['label' => 'wall_math', 'value' => 'wall_math'],
                    ['label' => 'clock', 'value' => 'clock'],
                    ['label' => 'money', 'value' => 'money'],
                    ['label' => 'laengen', 'value' => 'laengen'],
                    ['label' => 'umrechnen_laenge', 'value' => 'umrechnen_laenge'],
                    ['label' => 'umrechnen_gewicht', 'value' => 'umrechnen_gewicht'],
                    ['label' => 'umrechnen_volumen', 'value' => 'umrechnen_volumen'],
                    ['label' => 'numbers1000', 'value' => 'numbers1000'],
                    ['label' => 'addition1000', 'value' => 'addition1000'],
                    ['label' => 'subtraction1000', 'value' => 'subtraction1000'],
                    ['label' => 'runden', 'value' => 'runden'],
                    ['label' => 'write_digits', 'value' => 'write_digits'],
                    ['label' => 'write_uppercase', 'value' => 'write_uppercase'],
                    ['label' => 'deutsch_artikel', 'value' => 'deutsch_artikel'],
                    ['label' => 'deutsch_reime', 'value' => 'deutsch_reime'],
                    ['label' => 'deutsch_gross_klein', 'value' => 'deutsch_gross_klein'],
                    ['label' => 'deutsch_wortarten', 'value' => 'deutsch_wortarten'],
                    ['label' => 'deutsch_plural', 'value' => 'deutsch_plural'],
                    ['label' => 'deutsch_zeitformen', 'value' => 'deutsch_zeitformen'],
                    ['label' => 'deutsch_rechtschreibung', 'value' => 'deutsch_rechtschreibung'],
                    ['label' => 'deutsch_silben', 'value' => 'deutsch_silben'],
                    ['label' => 'deutsch_satzzeichen', 'value' => 'deutsch_satzzeichen'],
                    ['label' => 'minus_zehner', 'value' => 'minus_zehner'],
                    ['label' => 'deutsch_verlaengern', 'value' => 'deutsch_verlaengern'],
                    ['label' => 'deutsch_lesen', 'value' => 'deutsch_lesen'],
                ],
                'required' => true,
            ],
        ],

        'sort_order' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.sortOrder',
            'config' => [
                'type'    => 'number',
                'format'  => 'integer',
                'default' => 0,
            ],
        ],

        'min_app_version' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.minAppVersion',
            'config' => [
                'type' => 'input',
                'size' => 10,
                'max'  => 16,
                'eval' => 'trim',
            ],
        ],

        'format' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.format',
            'onChange' => 'reload',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.format.builtin', 'value' => ''],
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.format.choice', 'value' => 'choice'],
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.format.extension', 'value' => 'extension'],
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.format.minus', 'value' => 'minus'],
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.format.picture', 'value' => 'picture'],
                ],
                'default' => '',
            ],
        ],

        'subject' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.subject',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.subject.auto', 'value' => ''],
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.subject.mathe', 'value' => 'mathe'],
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.subject.deutsch', 'value' => 'deutsch'],
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.subject.schreiben', 'value' => 'schreiben'],
                    ['label' => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.subject.alltag', 'value' => 'alltag'],
                ],
                'default' => '',
            ],
        ],

        'task_instruction' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.taskInstruction',
            'displayCond' => 'FIELD:format:IN:choice,extension,picture',
            'config' => ['type' => 'input', 'size' => 60, 'eval' => 'trim'],
        ],

        'task_hint' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.taskHint',
            'displayCond' => 'FIELD:format:IN:choice,extension,picture',
            'config' => ['type' => 'input', 'size' => 60, 'eval' => 'trim'],
        ],

        'task_explanation' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.taskExplanation',
            'displayCond' => 'FIELD:format:IN:choice,extension,picture',
            'config' => ['type' => 'text', 'rows' => 3, 'cols' => 60, 'eval' => 'trim'],
        ],

        'number_min' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.numberMin',
            'displayCond' => 'FIELD:format:IN:minus',
            'config' => ['type' => 'number', 'default' => 11, 'range' => ['lower' => 11, 'upper' => 99]],
        ],

        'number_max' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.numberMax',
            'displayCond' => 'FIELD:format:IN:minus',
            'config' => ['type' => 'number', 'default' => 99, 'range' => ['lower' => 11, 'upper' => 99]],
        ],

        'help_share' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.helpShare',
            'displayCond' => 'FIELD:format:IN:minus',
            'config' => ['type' => 'number', 'default' => 50, 'range' => ['lower' => 0, 'upper' => 100]],
        ],

        'package' => [
            'label'  => 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.topic.package',
            'config' => [
                'type'                => 'select',
                'renderType'          => 'selectSingle',
                'foreign_table'       => 'tx_pipliobackend_package',
                'foreign_table_where' => 'AND tx_pipliobackend_package.pid=###CURRENT_PID### ORDER BY tx_pipliobackend_package.title ASC',
                'required'            => true,
                'size'                => 1,
                'minitems'            => 1,
                'maxitems'            => 1,
            ],
        ],
    ],

    'types' => [
        '0' => [
            'showitem' => 'hidden, topic_id, title, subtitle, color_key, sort_order, package, subject, min_app_version, format, task_instruction, task_hint, task_explanation, number_min, number_max, help_share',
        ],
    ],
];
