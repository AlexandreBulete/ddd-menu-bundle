<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Application\Query\FindMenuVersions;

use AlexandreBulete\DddFoundation\Application\Query\AsQueryHandler;
use AlexandreBulete\DddFoundation\Domain\Exception\EntityNotFoundException;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\Repository\MenuRepositoryInterface;

#[AsQueryHandler]
final readonly class FindMenuVersionsHandler
{
    public function __construct(
        private MenuRepositoryInterface $menus,
    ) {}

    /**
     * @return list<Menu>
     */
    public function __invoke(FindMenuVersionsQuery $query): array
    {
        $menu = $this->menus->findById($query->id)
            ?? throw new EntityNotFoundException(Menu::class, $query->id);

        return $this->menus->versionsOf($menu->originalId());
    }
}
