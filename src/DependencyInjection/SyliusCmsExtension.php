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

namespace Sylius\CmsPlugin\DependencyInjection;

use Sylius\Bundle\CoreBundle\DependencyInjection\PrependDoctrineMigrationsTrait;
use Sylius\Bundle\ResourceBundle\DependencyInjection\Extension\AbstractResourceExtension;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class SyliusCmsExtension extends AbstractResourceExtension implements PrependExtensionInterface
{
    use PrependDoctrineMigrationsTrait;

    private const DEFAULT_COLLECTION_SHOW_TEMPLATE = '@SyliusCmsPlugin/shop/collection/name.html.twig';

    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('sylius_cms.templates.pages', $config['templates']['pages']);
        $container->setParameter('sylius_cms.templates.blocks', $config['templates']['blocks']);
        $container->setParameter(
            'sylius_cms.templates.collection_show',
            array_values(array_unique([self::DEFAULT_COLLECTION_SHOW_TEMPLATE, ...$config['templates']['collection_show']])),
        );

        $container->setParameter('sylius_cms.wysiwyg_editor', $config['wysiwyg_editor']);

        $loader = new PhpFileLoader($container, new FileLocator(__DIR__ . '/../../config'));

        $loader->load('services.php');
    }

    public function prepend(ContainerBuilder $container): void
    {
        $config = $this->getCurrentConfiguration($container);
        $container->setParameter('sylius_cms.fixtures_dir', __DIR__ . '/../../config/fixtures');

        $this->registerResources('sylius_cms', 'doctrine/orm', $config['resources'], $container);

        $this->prependDoctrineMigrations($container);
    }

    protected function getMigrationsNamespace(): string
    {
        return 'Sylius\CmsPlugin\Migrations';
    }

    protected function getMigrationsDirectory(): string
    {
        return '@SyliusCmsPlugin/src/Migrations';
    }

    /** @return string[] */
    protected function getNamespacesOfMigrationsExecutedBefore(): array
    {
        return ['Sylius\Bundle\CoreBundle\Migrations'];
    }

    /** @return array<array-key, mixed> */
    private function getCurrentConfiguration(ContainerBuilder $container): array
    {
        $configuration = $this->getConfiguration([], $container);
        $configs = $container->getExtensionConfig($this->getAlias());

        return $this->processConfiguration($configuration, $configs);
    }
}
