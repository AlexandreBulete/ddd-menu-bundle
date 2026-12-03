<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Domain\Repository;

use AlexandreBulete\DddFoundation\Domain\Repository\RepositoryInterface;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\MenuId;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\Zone;
use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;

/**
 * @extends RepositoryInterface<Menu>
 */
interface MenuRepositoryInterface extends RepositoryInterface
{
    public function save(Menu $menu): void;

    public function remove(Menu $menu): void;

    /**
     * The menus of a zone in a language, by position, then title.
     *
     * @return list<Menu>
     */
    public function inZone(Zone $zone, LocaleVO $locale): array;

    /**
     * The original first, then its translations by language.
     *
     * @return list<Menu>
     */
    public function versionsOf(MenuId $original): array;

    /**
     * The versions of several menus at once, by original (as a string), each
     * ordered as versionsOf() orders them; an original that does not exist
     * is left out.
     *
     * @param list<MenuId> $originals
     *
     * @return array<string, list<Menu>>
     */
    public function versionsOfEach(array $originals): array;
}
