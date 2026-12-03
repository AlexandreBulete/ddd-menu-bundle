<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Infrastructure\Symfony\Controller;

use AlexandreBulete\DddFoundation\Application\Command\CommandBusInterface;
use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;
use AlexandreBulete\DddMenuBundle\Application\Command\TranslateMenu\TranslateMenuCommand;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\MenuId;
use AlexandreBulete\DddSyliusBundle\Translation\TranslationStarter;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Starts the version of a menu in another language, from the edit screen,
 * then opens it, to rewrite.
 */
final readonly class TranslateMenuAction
{
    public const string ROUTE = 'menu_admin_menu_translate';
    public const string CSRF_ID = 'menu_menu_translate';

    public function __construct(
        private CommandBusInterface $commandBus,
        private TranslationStarter $starter,
    ) {}

    #[Route(path: '/admin/menus/{id}/translate/{locale}', name: self::ROUTE, methods: ['POST'])]
    public function __invoke(Request $request, string $id, string $locale): RedirectResponse
    {
        return $this->starter->start($request, self::CSRF_ID, 'menu_admin_menu_update', $id, $locale, function () use ($id, $locale): string {
            /** @var Menu $translation */
            $translation = $this->commandBus->dispatch(new TranslateMenuCommand(MenuId::fromString($id), LocaleVO::fromString($locale)));

            return (string) $translation->id;
        });
    }
}
