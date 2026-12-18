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

namespace Tests\Sylius\CmsPlugin\Unit\Routing;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Sylius\CmsPlugin\Routing\CollectionShowTemplateChecker;

final class CollectionShowTemplateCheckerTest extends TestCase
{
    private CollectionShowTemplateChecker $checker;

    protected function setUp(): void
    {
        $this->checker = new CollectionShowTemplateChecker([
            '@SyliusCmsPlugin/shop/collection/name.html.twig',
            'shop/collection/custom_name.html.twig',
        ]);
    }

    public function testItAllowsConfiguredTemplates(): void
    {
        self::assertTrue($this->checker->isAllowed('@SyliusCmsPlugin/shop/collection/name.html.twig'));
        self::assertTrue($this->checker->isAllowed('shop/collection/custom_name.html.twig'));
    }

    #[DataProvider('provideNotAllowedTemplates')]
    public function testItDoesNotAllowTemplatesThatAreNotConfigured(string $template): void
    {
        self::assertFalse($this->checker->isAllowed($template));
    }

    public static function provideNotAllowedTemplates(): iterable
    {
        yield 'empty' => [''];
        yield 'other template' => ['@SyliusAdmin/dashboard/index.html.twig'];
        yield 'different case' => ['@SyliusCmsPlugin/shop/collection/Name.html.twig'];
        yield 'path traversal' => ['@SyliusCmsPlugin/shop/collection/../collection/name.html.twig'];
        yield 'trailing newline' => ["shop/collection/custom_name.html.twig\n"];
        yield 'leading slash' => ['/shop/collection/custom_name.html.twig'];
    }
}
