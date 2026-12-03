<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Application\Query\FindVersionsOfMenus;

use AlexandreBulete\DddFoundation\Application\Query\AsQueryHandler;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\Repository\MenuRepositoryInterface;

#[AsQueryHandler]
final readonly class FindVersionsOfMenusHandler
{
    public function __construct(
        private MenuRepositoryInterface $menus,
    ) {}

    /**
     * @return array<string, list<Menu>>
     */
    public function __invoke(FindVersionsOfMenusQuery $query): array
    {
        return $this->menus->versionsOfEach($query->originals);
    }
}
