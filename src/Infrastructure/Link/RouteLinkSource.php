<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Infrastructure\Link;

use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;
use Symfony\Component\Routing\Exception\ExceptionInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * The site's own pages, declared under `menu.routes` (route => label):
 * routes without parameters. In a menu of another language, the label goes
 * through the translator (`messages` domain), and the address is the one of
 * the request's language, as a localized route gives it.
 */
final readonly class RouteLinkSource implements LocalizedLinkSourceInterface
{
    public const string KIND = 'route';

    /**
     * @param array<string, string> $routes
     */
    public function __construct(
        private UrlGeneratorInterface $urls,
        private array $routes = [],
        private ?TranslatorInterface $translator = null,
    ) {}

    public function kind(): string
    {
        return self::KIND;
    }

    public function label(): string
    {
        return 'menu.link.routes';
    }

    public function choices(): array
    {
        return array_flip($this->routes);
    }

    public function resolve(string $reference): ?ResolvedLink
    {
        if (!isset($this->routes[$reference])) {
            return null;
        }

        try {
            return new ResolvedLink($this->routes[$reference], $this->urls->generate($reference));
        } catch (ExceptionInterface) {
            return null;
        }
    }

    public function resolveIn(string $reference, LocaleVO $locale): ?ResolvedLink
    {
        $link = $this->resolve($reference);
        if ($link === null || $this->translator === null) {
            return $link;
        }

        return new ResolvedLink($this->translator->trans($link->label, [], 'messages', $locale->value()), $link->url, $link->external);
    }
}
