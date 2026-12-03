<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Application\Query\FindVersionsOfMenus;

use AlexandreBulete\DddFoundation\Application\Query\QueryInterface;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\MenuId;

/**
 * The versions of several menus at once, by original: what the list of the
 * back office shows of each menu's other languages.
 *
 * @implements QueryInterface<array<string, list<Menu>>>
 */
final readonly class FindVersionsOfMenusQuery implements QueryInterface
{
    /**
     * @param list<MenuId> $originals
     */
    public function __construct(
        public array $originals,
    ) {}
}
