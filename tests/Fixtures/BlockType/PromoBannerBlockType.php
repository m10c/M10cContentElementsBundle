<?php

declare(strict_types=1);

namespace M10c\ContentElements\Tests\Fixtures\BlockType;

use M10c\ContentElements\Block\BlockTypeInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\Constraints as Assert;

final class PromoBannerBlockType implements BlockTypeInterface
{
    public function getKey(): string
    {
        return 'promo.Top_banner';
    }

    public function getDataConstraints(): Constraint
    {
        return new Assert\Collection(
            fields: [
                'title' => [new Assert\NotBlank(), new Assert\Type('string'), new Assert\Length(max: 255)],
            ],
            allowExtraFields: false,
            allowMissingFields: false,
        );
    }

    public function getDefaultData(): array
    {
        return ['title' => ''];
    }

    public function getSchema(): array
    {
        return [
            'label' => 'Promo banner',
            'fields' => [
                'title' => ['kind' => 'text', 'label' => 'Title', 'maxLength' => 255],
            ],
        ];
    }
}
