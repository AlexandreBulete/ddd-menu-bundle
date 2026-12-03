<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Application\Command\DeleteMenu;

use AlexandreBulete\DddFoundation\Application\Command\AsCommandHandler;
use AlexandreBulete\DddFoundation\Domain\Exception\EntityNotFoundException;
use AlexandreBulete\DddFoundation\Domain\Exception\Translation\HasTranslationsException;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\Repository\MenuRepositoryInterface;

#[AsCommandHandler]
final readonly class DeleteMenuHandler
{
    public function __construct(
        private MenuRepositoryInterface $menus,
    ) {}

    public function __invoke(DeleteMenuCommand $command): void
    {
        $menu = $this->menus->findById($command->id)
            ?? throw new EntityNotFoundException(Menu::class, $command->id);
        if (!$menu->isTranslation()) {
            $translations = array_values(array_filter(
                $this->menus->versionsOf($menu->id),
                static fn (Menu $version): bool => $version->isTranslation(),
            ));
            if ($translations !== []) {
                throw new HasTranslationsException(array_map(static fn (Menu $version): string => $version->locale->value(), $translations));
            }
        }
        $menu->delete();
        $this->menus->remove($menu);
    }
}
