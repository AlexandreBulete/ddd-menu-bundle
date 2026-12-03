<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Application\Query\FindMenuVersions;

use AlexandreBulete\DddFoundation\Application\Query\QueryInterface;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\MenuId;

/**
 * Every version of a menu: the original first, then its translations. For
 * the back office.
 *
 * @implements QueryInterface<list<Menu>>
 */
final readonly class FindMenuVersionsQuery implements QueryInterface
{
    public function __construct(
        public MenuId $id,
    ) {}
}
