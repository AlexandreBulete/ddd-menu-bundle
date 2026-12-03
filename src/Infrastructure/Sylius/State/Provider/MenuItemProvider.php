<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Infrastructure\Sylius\State\Provider;

use AlexandreBulete\DddFoundation\Application\Locale\LocalesInterface;
use AlexandreBulete\DddFoundation\Application\Query\QueryBusInterface;
use AlexandreBulete\DddMenuBundle\Application\Query\FindMenuVersions\FindMenuVersionsQuery;
use AlexandreBulete\DddSyliusBundle\Translation\TranslationVersion;
use AlexandreBulete\DddMenuBundle\Application\Query\FindMenu\FindMenuQuery;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\MenuId;
use AlexandreBulete\DddMenuBundle\Infrastructure\Sylius\Resource\MenuResource;
use Sylius\Resource\Context\Context;
use Sylius\Resource\Context\Option\RequestOption;
use Sylius\Resource\Metadata\Operation;
use Sylius\Resource\State\ProviderInterface;

final readonly class MenuItemProvider implements ProviderInterface
{
    public function __construct(
        private QueryBusInterface $queryBus,
        private LocalesInterface $locales,
    ) {}

    public function provide(Operation $operation, Context $context): ?MenuResource
    {
        $id = $context->get(RequestOption::class)?->request()->attributes->getString('id');
        if ($id === null || $id === '') {
            return null;
        }

        /** @var Menu $menu */
        $menu = $this->queryBus->ask(new FindMenuQuery(MenuId::fromString($id)));

        $resource = MenuResource::fromModel($menu);
        if ($this->locales->isMultilingual()) {
            /** @var list<Menu> $versions */
            $versions = $this->queryBus->ask(new FindMenuVersionsQuery($menu->id));
            $present = [];
            foreach ($versions as $version) {
                $present[] = $version->locale->value();
                // A menu has no status: online as soon as it exists.
                $resource->versions[] = new TranslationVersion((string) $version->id, $version->locale->value(), self::name($version), true, $version->id->equals($menu->id));
            }
            foreach ($this->locales->enabled() as $locale) {
                if (!in_array($locale->value(), $present, true)) {
                    $resource->missingLocales[] = $locale->value();
                }
            }
        }

        return $resource;
    }

    /**
     * A main menu has no title: its zone names it.
     */
    private static function name(Menu $menu): string
    {
        return $menu->title !== '' ? $menu->title : $menu->zone->value();
    }
}
