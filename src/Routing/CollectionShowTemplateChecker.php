<?php

/*
 * This file is part of the Sylius CMS Plugin package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\CmsPlugin\Routing;

final class CollectionShowTemplateChecker implements CollectionShowTemplateCheckerInterface
{
    /** @param list<string> $allowedTemplates */
    public function __construct(private array $allowedTemplates)
    {
    }

    public function isAllowed(string $template): bool
    {
        return in_array($template, $this->allowedTemplates, true);
    }
}
