<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Application\Command\TranslateMenu;

use AlexandreBulete\DddFoundation\Application\Command\CommandInterface;
use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\MenuId;

/**
 * Starts the version of a menu in another language: same zone, rank, title
 * and links, to rewrite.
 *
 * @implements CommandInterface<Menu>
 */
final readonly class TranslateMenuCommand implements CommandInterface
{
    public function __construct(
        public MenuId $id,
        public LocaleVO $locale,
    ) {}
}
