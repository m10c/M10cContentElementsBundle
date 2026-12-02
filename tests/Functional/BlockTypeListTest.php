<?php

declare(strict_types=1);

namespace M10c\ContentElements\Tests\Functional;

final class BlockTypeListTest extends ContentElementsTestCase
{
    public function testListsRegisteredBlockTypesWithSchemas(): void
    {
        self::request('GET', '/block-types');

        self::assertResponseIsSuccessful();
        self::assertJsonContains([
            'totalItems' => 3,
            'member' => [
                [
                    'key' => 'hero',
                    'label' => 'Hero',
                    'fields' => [
                        'headline' => ['kind' => 'text', 'label' => 'Headline', 'maxLength' => 255],
                        'subhead' => ['kind' => 'textarea', 'label' => 'Subhead', 'maxLength' => 500],
                    ],
                ],
                [
                    '@id' => '/block_types/promo.Top_banner',
                    'key' => 'promo.Top_banner',
                    'label' => 'Promo banner',
                    'fields' => [
                        'title' => ['kind' => 'text', 'label' => 'Title', 'maxLength' => 255],
                    ],
                ],
                [
                    'key' => 'rich-text',
                    'label' => 'Rich text',
                    'fields' => [
                        'body' => [
                            'kind' => 'markdown',
                            'label' => 'Body',
                            'features' => ['bold', 'italic', 'lists', 'links'],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
