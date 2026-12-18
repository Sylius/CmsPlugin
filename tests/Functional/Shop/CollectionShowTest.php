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

namespace Tests\Sylius\CmsPlugin\Functional\Shop;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response;
use Tests\Sylius\CmsPlugin\Functional\FunctionalTestCase;

final class CollectionShowTest extends FunctionalTestCase
{
    public function setUp(): void
    {
        $this->loadFixturesFromFile('Api/CollectionTest/collection.yml');
    }

    public function test_it_renders_collection_with_plugin_collection_template(): void
    {
        $this->client->request('GET', '/en_US/collections/collection1-code', ['template' => '@SyliusCmsPlugin/shop/collection/name.html.twig']);

        $response = $this->client->getResponse();

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());
        self::assertStringContainsString('collection1-name', (string) $response->getContent());
    }

    public function test_it_renders_collection_with_configured_application_template(): void
    {
        $this->client->request('GET', '/en_US/collections/collection1-code', ['template' => 'shop/collection/custom_name.html.twig']);

        $response = $this->client->getResponse();

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());
        self::assertStringContainsString('<h2 class="custom-collection-name">collection1-name</h2>', (string) $response->getContent());
    }

    #[DataProvider('provideNotAllowedTemplates')]
    public function test_it_does_not_render_collection_with_template_that_is_not_configured(?string $template): void
    {
        $this->client->request('GET', '/en_US/collections/collection1-code', null === $template ? [] : ['template' => $template]);

        self::assertSame(Response::HTTP_NOT_FOUND, $this->client->getResponse()->getStatusCode());
    }

    public function test_it_does_not_render_collection_with_non_scalar_template(): void
    {
        $this->client->request('GET', '/en_US/collections/collection1-code', ['template' => ['@SyliusCmsPlugin/shop/collection/name.html.twig']]);

        self::assertSame(Response::HTTP_BAD_REQUEST, $this->client->getResponse()->getStatusCode());
    }

    public static function provideNotAllowedTemplates(): iterable
    {
        yield 'no template' => [null];
        yield 'shop template' => ['@SyliusShop/homepage/index.html.twig'];
        yield 'admin template' => ['@SyliusAdmin/dashboard/index.html.twig'];
        yield 'not configured plugin template' => ['@SyliusCmsPlugin/shop/collection/show.html.twig'];
        yield 'not configured application template' => ['shop/template/custom_page.html.twig'];
        yield 'path traversal' => ['@SyliusCmsPlugin/shop/collection/../../admin/collection/index.html.twig'];
        yield 'trailing newline' => ["@SyliusCmsPlugin/shop/collection/name.html.twig\n"];
    }
}
