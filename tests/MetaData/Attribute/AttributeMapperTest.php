<?php

declare(strict_types=1);
/**
 * This File is part of JTL-Software
 *
 * User: mbrandt
 * Date: 11/12/19
 */

namespace JTL\SCX\Lib\Channel\MetaData\Attribute;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use JTL\SCX\Lib\Channel\Client\Model\Attribute as ClientAttribute;
use PHPUnit\Framework\TestCase;

/**
 * Class AttributeMapperTest
 * @package MetaData\Attribute
 */
#[CoversClass(\JTL\SCX\Lib\Channel\MetaData\Attribute\AttributeMapper::class)]
class AttributeMapperTest extends TestCase
{
    public function testCanMap(): void
    {
        $mapper = new AttributeMapper();

        $attributeId = uniqid('attributeId', true);
        $name = uniqid('name', true);
        $title = uniqid('title', true);
        $required = (bool)random_int(0, 1);

        $attribute = new Attribute(
            $attributeId,
            $name,
            $title,
            $required,
            AttributeType::TEXT()
        );

        $attributeList = AttributeList::from($attribute);

        $result = $mapper->map($attributeList);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertInstanceOf(ClientAttribute::class, $result[0]);
    }

    public function testEnumAttributeSerializesViaValuesOnly(): void
    {
        $sut = new AttributeMapper();
        $values = AttributeEnumValueList::fromArray([['value' => '1', 'display' => 'One']]);
        $attribute = new Attribute(
            attributeId: 'color',
            displayName: 'Color',
            type: AttributeType::ENUM(),
            values: $values,
        );

        $result = $sut->map(AttributeList::from($attribute));

        $json = json_decode(json_encode($result[0]), true);
        self::assertArrayHasKey('values', $json);
        self::assertArrayNotHasKey('enumValues', $json);
        self::assertSame('1', $json['values'][0]['value']);
    }

    #[Test]
    public function it_passes_the_six_limits_to_the_api_model(): void
    {
        $sut = new AttributeMapper();
        $attribute = new Attribute(
            attributeId: 'a',
            displayName: 'A',
            minLength: 3,
            maxLength: 70,
            minItems: 1,
            maxItems: 5,
            minimum: 0.5,
            maximum: 99.99,
        );

        $model = $sut->map(AttributeList::from($attribute))[0];

        self::assertSame(3, $model->getMinLength());
        self::assertSame(70, $model->getMaxLength());
        self::assertSame(1, $model->getMinItems());
        self::assertSame(5, $model->getMaxItems());
        self::assertSame(0.5, $model->getMinimum());
        self::assertSame(99.99, $model->getMaximum());
    }

    #[Test]
    public function it_sends_null_for_all_six_limits_of_an_attribute_without_limits(): void
    {
        $sut = new AttributeMapper();

        $model = $sut->map(AttributeList::from(new Attribute('a', 'A')))[0];

        self::assertNull($model->getMinLength());
        self::assertNull($model->getMaxLength());
        self::assertNull($model->getMinItems());
        self::assertNull($model->getMaxItems());
        self::assertNull($model->getMinimum());
        self::assertNull($model->getMaximum());
    }

    #[Test]
    public function it_keeps_the_limits_with_the_attribute_they_belong_to(): void
    {
        $sut = new AttributeMapper();
        $list = AttributeList::from(
            new Attribute(attributeId: 'a', displayName: 'A', maxLength: 70),
            new Attribute(attributeId: 'b', displayName: 'B'),
            new Attribute(attributeId: 'c', displayName: 'C', maxItems: 5, minimum: 0.5),
        );

        $result = $sut->map($list);

        self::assertSame(70, $result[0]->getMaxLength());
        self::assertNull($result[1]->getMaxLength());
        self::assertNull($result[1]->getMaxItems());
        self::assertNull($result[2]->getMaxLength());
        self::assertSame(5, $result[2]->getMaxItems());
        self::assertSame(0.5, $result[2]->getMinimum());
    }

    #[Test]
    public function it_keeps_a_limit_of_zero_as_zero(): void
    {
        $sut = new AttributeMapper();
        $attribute = new Attribute(attributeId: 'a', displayName: 'A', minLength: 0, minimum: 0.0);

        $model = $sut->map(AttributeList::from($attribute))[0];

        self::assertSame(0, $model->getMinLength());
        self::assertSame(0.0, $model->getMinimum());
        self::assertNull($model->getMaxLength());
    }

    #[Test]
    public function it_keeps_all_six_limits_when_each_is_zero(): void
    {
        $sut = new AttributeMapper();
        $attribute = new Attribute(
            attributeId: 'a',
            displayName: 'A',
            minLength: 0,
            maxLength: 0,
            minItems: 0,
            maxItems: 0,
            minimum: 0.0,
            maximum: 0.0,
        );

        $model = $sut->map(AttributeList::from($attribute))[0];

        self::assertSame([0, 0, 0, 0, 0.0, 0.0], [
            $model->getMinLength(),
            $model->getMaxLength(),
            $model->getMinItems(),
            $model->getMaxItems(),
            $model->getMinimum(),
            $model->getMaximum(),
        ]);
    }
}
