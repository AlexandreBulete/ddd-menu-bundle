<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Application\Command\CreateMenu;

use AlexandreBulete\DddFoundation\Application\Command\AsCommandHandler;
use AlexandreBulete\DddMenuBundle\Application\Service\ZoneGuard;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\Repository\MenuRepositoryInterface;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\MenuId;
use AlexandreBulete\DddFoundation\Application\Locale\LocalesInterface;
use AlexandreBulete\DddFoundation\Domain\Exception\Translation\UnknownLocaleException;
use Psr\Clock\ClockInterface;

#[AsCommandHandler]
final readonly class CreateMenuHandler
{
    public function __construct(
        private MenuRepositoryInterface $menus,
        private ZoneGuard $zones,
        private ClockInterface $clock,
        private LocalesInterface $locales,
    ) {}

    public function __invoke(CreateMenuCommand $command): Menu
    {
        $locale = $command->locale ?? $this->locales->default();
        if (!$this->locales->isEnabled($locale)) {
            throw new UnknownLocaleException($locale);
        }
        $this->zones->assertCanHold($command->zone, $locale);

        $now = $this->clock->now();
        $menu = Menu::create(MenuId::generate(), $command->zone, $command->title, $command->position, $now, $locale);
        $menu->changeItems($command->items, $now);
        $this->menus->save($menu);

        return $menu;
    }
}
