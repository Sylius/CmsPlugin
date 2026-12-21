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

namespace Tests\Sylius\CmsPlugin\Unit\Validator;

use Doctrine\Common\Collections\ArrayCollection;
use Sylius\CmsPlugin\Entity\CollectibleInterface;
use Sylius\CmsPlugin\Entity\CollectionInterface;
use Sylius\CmsPlugin\Form\Type\CollectionType;
use Sylius\CmsPlugin\Validator\CollectionMatchesTypeValidator;
use Sylius\CmsPlugin\Validator\Constraint\CollectionMatchesType;
use Symfony\Component\Validator\ConstraintValidatorInterface;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

final class CollectionMatchesTypeValidatorTest extends ConstraintValidatorTestCase
{
    public function testNoViolationWhenCollectionsMatchType(): void
    {
        $constraint = new CollectionMatchesType(type: CollectionType::PAGE);

        $collection = $this->createMock(CollectionInterface::class);
        $collection->method('getType')->willReturn(CollectionType::PAGE);

        $collectible = $this->createMock(CollectibleInterface::class);
        $collectible->method('getCollections')->willReturn(new ArrayCollection([$collection]));

        $this->validator->validate($collectible, $constraint);

        $this->assertNoViolation();
    }

    public function testViolationWhenCollectionTypeDoesNotMatch(): void
    {
        $constraint = new CollectionMatchesType(type: CollectionType::PAGE);

        $collection = $this->createMock(CollectionInterface::class);
        $collection->method('getType')->willReturn(CollectionType::BLOCK);
        $collection->method('getName')->willReturn('My Block Collection');

        $collectible = $this->createMock(CollectibleInterface::class);
        $collectible->method('getCollections')->willReturn(new ArrayCollection([$collection]));

        $this->validator->validate($collectible, $constraint);

        $this->buildViolation($constraint->message)
            ->atPath('property.path.collections')
            ->setParameter('{{ collection }}', 'My Block Collection')
            ->setParameter('{{ type }}', CollectionType::PAGE)
            ->assertRaised()
        ;
    }

    public function testNoViolationWhenCollectionsAreEmpty(): void
    {
        $constraint = new CollectionMatchesType(type: CollectionType::PAGE);

        $collectible = $this->createMock(CollectibleInterface::class);
        $collectible->method('getCollections')->willReturn(new ArrayCollection());

        $this->validator->validate($collectible, $constraint);

        $this->assertNoViolation();
    }

    public function testViolationForEachInvalidCollection(): void
    {
        $constraint = new CollectionMatchesType(type: CollectionType::MEDIA);

        $validCollection = $this->createMock(CollectionInterface::class);
        $validCollection->method('getType')->willReturn(CollectionType::MEDIA);

        $invalidCollection1 = $this->createMock(CollectionInterface::class);
        $invalidCollection1->method('getType')->willReturn(CollectionType::PAGE);
        $invalidCollection1->method('getName')->willReturn('Page Collection');

        $invalidCollection2 = $this->createMock(CollectionInterface::class);
        $invalidCollection2->method('getType')->willReturn(CollectionType::BLOCK);
        $invalidCollection2->method('getName')->willReturn('Block Collection');

        $collectible = $this->createMock(CollectibleInterface::class);
        $collectible->method('getCollections')->willReturn(
            new ArrayCollection([$validCollection, $invalidCollection1, $invalidCollection2]),
        );

        $this->validator->validate($collectible, $constraint);

        $this->buildViolation($constraint->message)
            ->atPath('property.path.collections')
            ->setParameter('{{ collection }}', 'Page Collection')
            ->setParameter('{{ type }}', CollectionType::MEDIA)
            ->buildNextViolation($constraint->message)
            ->atPath('property.path.collections')
            ->setParameter('{{ collection }}', 'Block Collection')
            ->setParameter('{{ type }}', CollectionType::MEDIA)
            ->assertRaised()
        ;
    }

    protected function createValidator(): ConstraintValidatorInterface
    {
        return new CollectionMatchesTypeValidator();
    }
}
