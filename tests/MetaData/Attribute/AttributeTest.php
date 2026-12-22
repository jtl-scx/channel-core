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
use PHPUnit\Framework\TestCase;

/**
 * Class AttributeTest
 * @package MetaData\Attribute
 */
#[CoversClass(\JTL\SCX\Lib\Channel\MetaData\Attribute\Attribute::class)]
class AttributeTest extends TestCase
{
    public function testCanGetValues(): void
    {
        $conditionalAttributeId = uniqid('caid', true);
        $conditionalAttributeValues = [uniqid('enumValues', true)];

        $conditional = new ConditionalAttribute($conditionalAttributeId, $conditionalAttributeValues);
        $id = uniqid('id', true);
        $attributeId = uniqid('attributeId', true);
        $displayName = uniqid('displayName', true);
        $description = uniqid('description', true);
        $required = (bool)random_int(0, 1);
        $type = AttributeType::DECIMAL();
        $isMultipleAllowed = (bool)random_int(0, 1);
        $attributeValueValidation = uniqid('attributeValueValidation', true);
        $conditionalMandatoryBy = ConditionalAttributeList::from($conditional);
        $conditionalOptionalBy = ConditionalAttributeList::from($conditional);
        $section = uniqid('section', true);
        $sectionPosition = random_int(1, 10000);
        $subSection = uniqid('subsection', true);
        $subSectionPosition = random_int(1, 10000);
        $isVariationDimension = (bool)random_int(0, 1);
        $isRecommended = (bool)random_int(0, 1);
        $values = new AttributeEnumValueList();
        $isRepeatableSubSection = (bool)random_int(0, 1);

        $attribute = new Attribute(
            $attributeId,
            $displayName,
            $description,
            $required,
            $type,
            $isMultipleAllowed,
            $attributeValueValidation,
            $conditionalMandatoryBy,
            $conditionalOptionalBy,
            $section,
            $sectionPosition,
            $subSection,
            $subSectionPosition,
            $isVariationDimension,
            $isRecommended,
            $values,
            $isRepeatableSubSection,
        );

        $this->assertEquals($attributeId, $attribute->getAttributeId());
        $this->assertEquals($displayName, $attribute->getDisplayName());
        $this->assertEquals($type, $attribute->getType());
        $this->assertEquals($attributeValueValidation, $attribute->getAttributeValueValidation());
        $this->assertEquals($conditionalMandatoryBy, $attribute->getConditionalMandatoryBy());
        $this->assertEquals($conditionalOptionalBy, $attribute->getConditionalOptionalBy());
        $this->assertEquals($section, $attribute->getSection());
        $this->assertEquals($sectionPosition, $attribute->getSectionPosition());
        $this->assertEquals($subSection, $attribute->getSubSection());
        $this->assertEquals($subSectionPosition, $attribute->getSubSectionPosition());
        $this->assertEquals($description, $attribute->getDescription());
        $this->assertEquals($required, $attribute->isRequired());
        $this->assertEquals($isMultipleAllowed, $attribute->isMultipleAllowed());
        $this->assertEquals($isVariationDimension, $attribute->isVariationDimension());
        $this->assertEquals($isRecommended, $attribute->isRecommended());
        $this->assertEquals($values, $attribute->getValues());
        $this->assertEquals($isRepeatableSubSection, $attribute->isRepeatableSubSection());
    }

    #[Test]
    public function it_keeps_each_of_the_six_limits_under_its_own_getter(): void
    {
        $sut = new Attribute(
            attributeId: 'a',
            displayName: 'A',
            minLength: 3,
            maxLength: 70,
            minItems: 1,
            maxItems: 5,
            minimum: 0.5,
            maximum: 99.99,
        );

        self::assertSame(3, $sut->getMinLength());
        self::assertSame(70, $sut->getMaxLength());
        self::assertSame(1, $sut->getMinItems());
        self::assertSame(5, $sut->getMaxItems());
        self::assertSame(0.5, $sut->getMinimum());
        self::assertSame(99.99, $sut->getMaximum());
    }

    #[Test]
    public function it_takes_the_limits_as_positional_arguments_after_isRepeatableSubSection(): void
    {
        $sut = new Attribute(
            'a',
            'A',
            null,
            false,
            null,
            false,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            false,
            3,
            70,
            1,
            5,
            0.5,
            99.99,
        );

        self::assertSame([3, 70, 1, 5, 0.5, 99.99], [
            $sut->getMinLength(),
            $sut->getMaxLength(),
            $sut->getMinItems(),
            $sut->getMaxItems(),
            $sut->getMinimum(),
            $sut->getMaximum(),
        ]);
    }

    #[Test]
    public function it_has_no_limits_when_none_is_given(): void
    {
        $sut = new Attribute('a', 'A');

        self::assertNull($sut->getMinLength());
        self::assertNull($sut->getMaxLength());
        self::assertNull($sut->getMinItems());
        self::assertNull($sut->getMaxItems());
        self::assertNull($sut->getMinimum());
        self::assertNull($sut->getMaximum());
    }

    #[Test]
    public function it_accepts_todays_positional_arguments_and_has_no_limits(): void
    {
        $sut = new Attribute('a', 'A', 'description', true, AttributeType::TEXT(), true, 'v', null, null, 's', 1, 'ss', 2, true, true, null, true);

        self::assertTrue($sut->isRepeatableSubSection());
        self::assertNull($sut->getMinLength());
        self::assertNull($sut->getMaxItems());
        self::assertNull($sut->getMaximum());
    }

    #[Test]
    public function it_keeps_zero_and_negative_limits_as_they_are(): void
    {
        $sut = new Attribute(
            attributeId: 'a',
            displayName: 'A',
            minLength: 0,
            maxItems: 0,
            minimum: -5.5,
            maximum: 0.0,
        );

        self::assertSame(0, $sut->getMinLength());
        self::assertSame(0, $sut->getMaxItems());
        self::assertSame(-5.5, $sut->getMinimum());
        self::assertSame(0.0, $sut->getMaximum());
        self::assertNull($sut->getMaxLength());
    }
}
