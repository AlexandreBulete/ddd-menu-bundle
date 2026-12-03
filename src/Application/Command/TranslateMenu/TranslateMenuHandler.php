<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Application\Command\TranslateMenu;

use AlexandreBulete\DddFoundation\Application\Command\AsCommandHandler;
use AlexandreBulete\DddFoundation\Application\Locale\LocalesInterface;
use AlexandreBulete\DddFoundation\Domain\Exception\EntityNotFoundException;
use AlexandreBulete\DddFoundation\Domain\Exception\Translation\TranslationExistsException;
use AlexandreBulete\DddFoundation\Domain\Exception\Translation\UnknownLocaleException;
use AlexandreBulete\DddMenuBundle\Application\Service\ZoneGuard;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\Repository\MenuRepositoryInterface;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\MenuId;
use Psr\Clock\ClockInterface;

#[AsCommandHandler]
final readonly class TranslateMenuHandler
{
    public function __construct(
        private MenuRepositoryInterface $menus,
        private ZoneGuard $zones,
        private LocalesInterface $locales,
        private ClockInterface $clock,
    ) {}

    public function __invoke(TranslateMenuCommand $command): Menu
    {
        $menu = $this->menus->findById($command->id)
            ?? throw new EntityNotFoundException(Menu::class, $command->id);
        if (!$this->locales->isEnabled($command->locale)) {
            throw new UnknownLocaleException($command->locale);
        }
        foreach ($this->menus->versionsOf($menu->originalId()) as $version) {
            if ($version->locale->equals($command->locale)) {
                throw new TranslationExistsException($command->locale, $version->title !== '' ? $version->title : $version->zone->value());
            }
        }
        $this->zones->assertCanHold($menu->zone, $command->locale);

        $translation = $menu->translateInto(MenuId::generate(), $command->locale, $this->clock->now());
        $this->menus->save($translation);

        return $translation;
    }
}
