<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Domain\Event;

use AlexandreBulete\DddFoundation\Domain\Event\DomainEvent;

/**
 * A menu was created as the translation of another.
 */
final readonly class MenuTranslated implements DomainEvent
{
    public function __construct(
        public string $menuId,
        public string $originalId,
        public string $locale,
    ) {}
}
