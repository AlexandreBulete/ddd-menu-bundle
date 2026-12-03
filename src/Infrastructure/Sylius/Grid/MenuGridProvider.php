<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Infrastructure\Sylius\Grid;

use AlexandreBulete\DddFoundation\Application\Locale\LocalesInterface;
use AlexandreBulete\DddFoundation\Application\Query\QueryBusInterface;
use AlexandreBulete\DddMenuBundle\Application\Query\FindMenus\FindMenusQuery;
use AlexandreBulete\DddMenuBundle\Application\Query\FindVersionsOfMenus\FindVersionsOfMenusQuery;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\Repository\MenuRepositoryInterface;
use AlexandreBulete\DddMenuBundle\Infrastructure\Config\ConfiguredZoneCatalog;
use AlexandreBulete\DddMenuBundle\Infrastructure\Sylius\Resource\MenuResource;
use AlexandreBulete\DddSyliusBundle\Grid\GridPageResolver;
use AlexandreBulete\DddSyliusBundle\Grid\LocaleFilter;
use AlexandreBulete\DddSyliusBundle\Translation\TranslationCoverage;
use AlexandreBulete\DddSyliusBundle\Translation\TranslationVersion;
use Pagerfanta\Adapter\FixedAdapter;
use Pagerfanta\Pagerfanta;
use Pagerfanta\PagerfantaInterface;
use Sylius\Component\Grid\Data\DataProviderInterface;
use Sylius\Component\Grid\Definition\Grid;
use Sylius\Component\Grid\Parameters;

final readonly class MenuGridProvider implements DataProviderInterface
{
    public function __construct(
        private QueryBusInterface $queryBus,
        private ConfiguredZoneCatalog $zones,
        private LocalesInterface $locales,
    ) {}

    /**
     * @return PagerfantaInterface<MenuResource>
     */
    public function getData(Grid $grid, Parameters $parameters): PagerfantaInterface
    {
        /** @var array<string, mixed> $criteria */
        $criteria = $parameters->get('criteria', []);
        /** @var array<string, string> $sorting */
        $sorting = $parameters->get('sorting', $grid->getSorting());

        /** @var MenuRepositoryInterface $models */
        $models = $this->queryBus->ask(new FindMenusQuery(
            page: GridPageResolver::getCurrentPage($grid, $parameters),
            itemsPerPage: GridPageResolver::getItemsPerPage($grid, $parameters),
            criteria: LocaleFilter::criteria($criteria, $this->locales),
            withSorting: $sorting,
        ));

        /** @var list<Menu> $menus */
        $menus = iterator_to_array($models, false);
        $families = $this->families($menus);
        $locales = array_map(static fn ($locale): string => $locale->value(), $this->locales->enabled());

        $data = [];
        foreach ($menus as $menu) {
            $resource = MenuResource::fromModel($menu, $this->zones->label($menu->zone->value()));
            if ($families !== null) {
                $resource->translations = TranslationCoverage::badges((string) $menu->id, $families[(string) $menu->originalId()] ?? [], $locales);
            }
            $data[] = $resource;
        }

        return new Pagerfanta(new FixedAdapter($models->count(), $data));
    }

    /**
     * The versions of the listed menus, in one query; null on a site in one
     * language, where there is nothing to show.
     *
     * @param list<Menu> $menus
     *
     * @return array<string, list<TranslationVersion>>|null
     */
    private function families(array $menus): ?array
    {
        if (!$this->locales->isMultilingual() || $menus === []) {
            return null;
        }

        $originals = [];
        foreach ($menus as $menu) {
            $originals[(string) $menu->originalId()] = $menu->originalId();
        }
        /** @var array<string, list<Menu>> $versions */
        $versions = $this->queryBus->ask(new FindVersionsOfMenusQuery(array_values($originals)));

        // A menu has no status: online as soon as it exists. Its title tells
        // whether it was rewritten.
        return array_map(
            static fn (array $family): array => array_map(
                static fn (Menu $version): TranslationVersion => new TranslationVersion((string) $version->id, $version->locale->value(), $version->title, true, false),
                $family,
            ),
            $versions,
        );
    }
}
