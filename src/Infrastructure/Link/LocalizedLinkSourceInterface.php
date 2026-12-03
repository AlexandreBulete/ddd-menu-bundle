<?php

declare(strict_types=1);

namespace AlexandreBulete\DddMenuBundle\Infrastructure\Link;

use AlexandreBulete\DddFoundation\Domain\ValueObject\LocaleVO;

/**
 * A source whose destinations exist in several languages: a menu in English
 * links to the English version of a page, and leaves the link out when there
 * is none online. Addresses are generated for the request being served, which
 * is in the menu's language.
 */
interface LocalizedLinkSourceInterface extends LinkSourceInterface
{
    public function resolveIn(string $reference, LocaleVO $locale): ?ResolvedLink;
}
