<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Infrastructure\Twig;

use AlexandreBulete\DddFoundation\Application\Query\QueryBusInterface;
use AlexandreBulete\DddMenuBundle\Application\Query\FindZoneMenus\FindZoneMenusQuery;
use AlexandreBulete\DddMenuBundle\Domain\Model\Menu;
use AlexandreBulete\DddMenuBundle\Domain\ValueObject\Zone;
use AlexandreBulete\DddMenuBundle\Infrastructure\Link\LinkResolver;
use AlexandreBulete\DddMenuBundle\Infrastructure\Link\ResolvedLink;
use AlexandreBulete\DddFoundation\Application\Locale\LocalesInterface;
use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Service\ResetInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * `menus('footer')` lists a zone's menus ({title, links}), for columns;
 * `menu_links('main')` gives the links of a zone's menus in one list, for a
 * bar. A link whose destination is gone or not public is left out. The menus
 * are those of the request's language. Each zone is asked once per request.
 */
final class MenuExtension extends AbstractExtension implements ResetInterface
{
    /** @var array<string, list<array{title: string, links: list<ResolvedLink>}>> by zone and language */
    private array $zones = [];

    public function __construct(
        private readonly QueryBusInterface $queryBus,
        private readonly LinkResolver $links,
        private readonly LocalesInterface $locales,
        private readonly RequestStack $requests,
    ) {}

    public function getFunctions(): array
    {
        return [
            new TwigFunction('menus', $this->menus(...)),
            new TwigFunction('menu_links', $this->menuLinks(...)),
        ];
    }

    /**
     * @return list<array{title: string, links: list<ResolvedLink>}>
     */
    public function menus(string $zone): array
    {
        $locale = $this->locale();
        $key = $zone . '|' . $locale->value();
        if (!isset($this->zones[$key])) {
            /** @var list<Menu> $menus */
            $menus = $this->queryBus->ask(new FindZoneMenusQuery(Zone::fromString($zone), $locale));
            $this->zones[$key] = [];
            foreach ($menus as $menu) {
                $links = [];
                foreach ($menu->items as $item) {
                    $link = $this->links->resolve($item, $locale);
                    if ($link !== null) {
                        $links[] = $link;
                    }
                }
                // Every link gone (pages offline or deleted): nothing to show, not even the title.
                if ($links !== []) {
                    $this->zones[$key][] = ['title' => $menu->title, 'links' => $links];
                }
            }
        }

        return $this->zones[$key];
    }

    /**
     * The request's language when the site is written in it, its default
     * language otherwise (a console command, an unknown language).
     */
    private function locale(): LocaleVO
    {
        $asked = $this->requests->getCurrentRequest()?->getLocale();
        if ($asked !== null) {
            try {
                $locale = LocaleVO::fromString($asked);
                if ($this->locales->isEnabled($locale)) {
                    return $locale;
                }
            } catch (\InvalidArgumentException) {
            }
        }

        return $this->locales->default();
    }

    /**
     * @return list<ResolvedLink>
     */
    public function menuLinks(string $zone): array
    {
        return array_merge([], ...array_column($this->menus($zone), 'links'));
    }

    public function reset(): void
    {
        $this->zones = [];
    }
}
