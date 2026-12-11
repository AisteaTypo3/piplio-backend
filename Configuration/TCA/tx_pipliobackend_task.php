<?php
$ll = 'LLL:EXT:piplio_backend/Resources/Private/Language/locallang.xlf:tca.task.';
$input = static fn(string $key, int $size = 40): array => [
    'label' => $ll . $key,
    'config' => ['type' => 'input', 'size' => $size, 'eval' => 'trim'],
];
$text = static fn(string $key, int $rows = 2): array => [
    'label' => $ll . $key,
    'config' => ['type' => 'text', 'rows' => $rows, 'cols' => 60, 'eval' => 'trim'],
];
$images = static fn(string $key, int $max): array => [
    'label' => $ll . $key,
    'config' => ['type' => 'file', // The app cannot display SVG.
        'allowed' => 'jpg,jpeg,png,webp', 'maxitems' => $max],
];
$items = static fn(string ...$values): array => array_map(
    static fn(string $value): array => ['label' => $value, 'value' => $value],
    $values,
);

return [
    'ctrl' => [
        'title'           => $ll . 'title',
        'label'           => 'question',
        'label_alt'       => 'singular',
        'label_alt_force' => true,
        'tstamp'          => 'tstamp',
        'crdate'          => 'crdate',
        'delete'          => 'deleted',
        'type'            => 'type',
        'enablecolumns'   => ['disabled' => 'hidden'],
        'security'        => ['ignorePageTypeRestriction' => true],
        'searchFields'    => 'question,answer,singular,plural',
        'iconfile'        => 'EXT:piplio_backend/Resources/Public/Icons/Extension.svg',
    ],

    'columns' => [
        'hidden' => [
            'label' => $ll . 'hidden',
            'config' => ['type' => 'check', 'renderType' => 'checkboxToggle'],
        ],
        'type' => [
            'label' => $ll . 'type',
            'onChange' => 'reload',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $ll . 'type.choice', 'value' => 'choice'],
                    ['label' => $ll . 'type.extension', 'value' => 'extension'],
                    ['label' => $ll . 'type.picture', 'value' => 'picture'],
                ],
                'default' => 'choice',
            ],
        ],
        'topic' => [
            'label' => $ll . 'topic',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                // Only topics of the matching format can be chosen.
                'foreign_table' => 'tx_pipliobackend_topic',
                'foreign_table_where' => 'AND tx_pipliobackend_topic.format=\'###REC_FIELD_type###\' ORDER BY tx_pipliobackend_topic.title',
                'required' => true,
                'minitems' => 1,
            ],
        ],
        'difficulty' => [
            'label' => $ll . 'difficulty',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => $items('all', 'easy', 'medium', 'hard'),
                'default' => 'all',
            ],
        ],
        'question' => $text('question'),
        'answer' => $input('answer'),
        'wrong_answers' => $text('wrongAnswers', 4),
        'solved_text' => $text('solvedText'),
        'hint' => $input('hint', 60),
        'explanation' => $text('explanation'),
        'article' => [
            'label' => $ll . 'article',
            'config' => ['type' => 'select', 'renderType' => 'selectSingle', 'items' => $items('ein', 'eine'), 'default' => 'ein'],
        ],
        'singular' => $input('singular'),
        'plural' => $input('plural'),
        'letter' => [
            'label' => $ll . 'letter',
            'config' => ['type' => 'select', 'renderType' => 'selectSingle', 'items' => $items('d', 't'), 'default' => 'd'],
        ],
        'image' => $images('image', 1),
        'wrong_images' => $images('wrongImages', 3),
    ],

    'types' => [
        'choice' => ['showitem' => 'hidden, type, topic, difficulty, question, answer, wrong_answers, solved_text, hint, explanation'],
        'extension' => ['showitem' => 'hidden, type, topic, article, singular, plural, letter'],
        'picture' => ['showitem' => 'hidden, type, topic, difficulty, question, image, wrong_images, hint, explanation'],
    ],
];
