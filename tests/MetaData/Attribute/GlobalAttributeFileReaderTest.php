<?php

namespace JTL\SCX\Lib\Channel\MetaData\Attribute;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use InvalidArgumentException;
use JsonException;
use JTL\SCX\Lib\Channel\Helper\FileHandler;
use PHPUnit\Framework\TestCase;

#[CoversClass(\JTL\SCX\Lib\Channel\MetaData\Attribute\GlobalAttributeFileReader::class)]
class GlobalAttributeFileReaderTest extends TestCase
{
    #[Test]
    public function it_can_load_attributes_from_file(): void
    {
        $random = static fn () => random_int(0, 1) === 0 ? 'false' : 'true';
        $isRequired = $isMultipleAllowed = $isVariationDimension = $isRecommended = $isRepeatableSubSection = $random();
        $sut = $this->setupGlobalAttributeFileReader(
            <<<JSON
[
    {
        "attributeId": "testId"
        , "displayName": "testDisplayName"
        , "description": "any-description"
        , "required": $isRequired
        , "isMultipleAllowed": $isMultipleAllowed
        , "attributeValueValidation": "abc"
        , "section": "a-section"
        , "sectionPosition": 123
        , "subSection": "a-subsection"
        , "subSectionPosition": 456
        , "isVariationDimension": $isVariationDimension
        , "recommended": $isRecommended
        , "values": [{"value": "123", "display": "foo"}]
        , "isRepeatableSubSection": $isRepeatableSubSection
    },
    {
        "attributeId": "testId2",
        "displayName": "testDisplayName2"
    }
]
JSON
        );

        $result = $sut->read('foo.json');

        self::assertArrayHasKey(0, $result);
        $attribute = $result[0];
        self::assertEquals('testId', $attribute->getAttributeId());
        self::assertEquals('testDisplayName', $attribute->getDisplayName());
        self::assertEquals('any-description', $attribute->getDescription());
        self::assertEquals($isRequired === 'true', $attribute->isRequired());
        self::assertEquals($isMultipleAllowed === 'true', $attribute->isMultipleAllowed());
        self::assertEquals("abc", $attribute->getAttributeValueValidation());
        self::assertEquals("a-section", $attribute->getSection());
        self::assertEquals(123, $attribute->getSectionPosition());
        self::assertEquals("a-subsection", $attribute->getSubSection());
        self::assertEquals(456, $attribute->getSubSectionPosition());
        self::assertEquals($isVariationDimension === 'true', $attribute->isVariationDimension());
        self::assertEquals($isRecommended === 'true', $attribute->isRecommended());
        self::assertNull($attribute->getValues());

        self::assertArrayHasKey(1, $result);
        $attribute = $result[1];
        self::assertEquals('testId2', $attribute->getAttributeId());
        self::assertEquals('testDisplayName2', $attribute->getDisplayName());
        self::assertNull($attribute->getDescription());
        self::assertFalse($attribute->isRequired());
        self::assertFalse($attribute->isMultipleAllowed());
        self::assertNull($attribute->getAttributeValueValidation());
        self::assertNull($attribute->getSection());
        self::assertNull($attribute->getSectionPosition());
        self::assertNull($attribute->getSubSection());
        self::assertNull($attribute->getSubSectionPosition());
        self::assertNull($attribute->isVariationDimension());
        self::assertNull($attribute->isRecommended());
    }

    #[Test]
    public function it_has_values_when_type_is_ENUM(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            /** @lang JSON */
            <<<JSON
[
    {
        "-comment": "ENUM type - with values property",
        "attributeId": "testId",
        "displayName": "testDisplayName",
        "type": "enum",
        "values": [
            {"value": "1"},
            {"value": "3", "display": "dinges"}
        ]
    },
    {
        "-comment": "Not a  ENUM type - should not have a AttributeEnumValueList",
        "attributeId": "testId2",
        "displayName": "testDisplayName2",
        "type": "boolean"
    },
    {
        "-comment": "enum values must not have a AttributeEnumValueList",
        "attributeId": "testId3",
        "displayName": "testDisplayName3",
        "type": "enum"
    }
]
JSON
        );

        $result = $sut->read('foo.json');

        self::assertArrayHasKey(0, $result);
        $attribute = $result[0];
        $values = $attribute->getValues();
        self::assertInstanceOf(AttributeEnumValueList::class, $values);
        self::assertCount(2, $values);

        self::assertArrayHasKey(1, $result);
        $attribute = $result[1];
        self::assertNull($attribute->getValues());

        self::assertArrayHasKey(2, $result);
        $attribute = $result[2];
        $values = $attribute->getValues();
        self::assertInstanceOf(AttributeEnumValueList::class, $values);
        self::assertCount(0, $values);
    }

    #[Test]
    public function it_ignores_legacy_enumValues_input_key(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            /** @lang JSON */
            <<<JSON
[
    {
        "-comment": "ENUM type - only legacy enumValues key, no values property -> must be ignored",
        "attributeId": "testId",
        "displayName": "testDisplayName",
        "type": "enum",
        "enumValues": ["1", "2"]
    }
]
JSON
        );

        $result = $sut->read('foo.json');

        self::assertArrayHasKey(0, $result);
        $attribute = $result[0];
        $values = $attribute->getValues();
        self::assertInstanceOf(AttributeEnumValueList::class, $values);
        self::assertCount(0, $values);
    }


    #[Test]
    public function it_use_smalltext_as_default_type(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            <<<JSON
[
    {
        "attributeId": "testId",
        "displayName": "testDisplayName"
    },
    {
        "attributeId": "testId2",
        "displayName": "testDisplayName2",
        "type": "boolean"
    }
]
JSON
        );

        $result = $sut->read('foo.json');

        self::assertArrayHasKey(0, $result);
        $attribute = $result[0];
        self::assertEquals(AttributeType::SMALLTEXT(), $attribute->getType());

        self::assertArrayHasKey(1, $result);
        $attribute = $result[1];
        self::assertEquals(AttributeType::BOOLEAN(), $attribute->getType());
    }

    #[Test]
    public function it_fail_when_attributeId_is_missing(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            <<<JSON
[
    {
        "this_is_missing-->attributeId": "testId",
        "displayName": "testDisplayName"
    },
    {
        "attributeId": "testId2",
        "displayName": "testDisplayName2"
    }
]
JSON
        );

        self::expectException(InvalidArgumentException::class);
        $sut->read('foo.json');
    }

    #[Test]
    public function it_fail_when_displayName_is_missing(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            <<<JSON
[
    {
        "attributeId": "testId",
        "displayName": "testDisplayName"
    },
    {
        "attributeId": "testId2",
        "this_is_missing--->displayName": "testDisplayName2"
    }
]
JSON
        );

        self::expectException(InvalidArgumentException::class);
        $sut->read('foo.json');
    }

    #[Test]
    public function it_fail_when_json_is_invalid(): void
    {
        $sut = $this->setupGlobalAttributeFileReader("INVALID");

        self::expectException(JsonException::class);
        $sut->read('foo.json');
    }


    private function setupGlobalAttributeFileReader(string $json): GlobalAttributeFileReader
    {
        $fileHandler = $this->createStub(FileHandler::class);
        $sut = new GlobalAttributeFileReader($fileHandler);

        $fileHandler->method('isFile')->willReturn(true);
        $fileHandler->method('readContent')->willReturn($json);

        return $sut;
    }

    #[Test]
    public function it_reads_the_six_limits_from_the_file(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            '[{"attributeId":"a","displayName":"A","minLength":3,"maxLength":70,"minItems":1,"maxItems":5,"minimum":0.5,"maximum":99.99}]'
        );

        $attribute = $sut->read('foo.json')[0];

        self::assertSame(3, $attribute->getMinLength());
        self::assertSame(70, $attribute->getMaxLength());
        self::assertSame(1, $attribute->getMinItems());
        self::assertSame(5, $attribute->getMaxItems());
        self::assertSame(0.5, $attribute->getMinimum());
        self::assertSame(99.99, $attribute->getMaximum());
    }

    #[Test]
    public function it_reads_only_the_limits_that_the_file_has(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            '[{"attributeId":"a","displayName":"A","maxLength":70,"maxItems":5}]'
        );

        $attribute = $sut->read('foo.json')[0];

        self::assertSame(70, $attribute->getMaxLength());
        self::assertSame(5, $attribute->getMaxItems());
        self::assertNull($attribute->getMinLength());
        self::assertNull($attribute->getMinItems());
        self::assertNull($attribute->getMinimum());
        self::assertNull($attribute->getMaximum());
    }

    #[Test]
    public function it_returns_no_limits_for_an_attribute_without_the_keys(): void
    {
        $sut = $this->setupGlobalAttributeFileReader('[{"attributeId":"a","displayName":"A"}]');

        $attribute = $sut->read('foo.json')[0];

        self::assertNull($attribute->getMinLength());
        self::assertNull($attribute->getMaxLength());
        self::assertNull($attribute->getMinItems());
        self::assertNull($attribute->getMaxItems());
        self::assertNull($attribute->getMinimum());
        self::assertNull($attribute->getMaximum());
    }

    #[Test]
    public function it_gives_each_attribute_of_the_file_its_own_limits(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            '[{"attributeId":"a","displayName":"A","maxLength":70},{"attributeId":"b","displayName":"B"},{"attributeId":"c","displayName":"C","maxLength":9}]'
        );

        $result = $sut->read('foo.json');

        self::assertSame(70, $result[0]->getMaxLength());
        self::assertNull($result[1]->getMaxLength());
        self::assertSame(9, $result[2]->getMaxLength());
    }

    #[Test]
    public function it_keeps_a_limit_of_zero_and_reads_an_explicit_null_as_null(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            '[{"attributeId":"a","displayName":"A","minLength":0,"minItems":0,"minimum":0,"maxLength":null}]'
        );

        $attribute = $sut->read('foo.json')[0];

        self::assertSame(0, $attribute->getMinLength());
        self::assertSame(0, $attribute->getMinItems());
        self::assertSame(0.0, $attribute->getMinimum());
        self::assertNull($attribute->getMaxLength());
    }

    #[Test]
    public function it_reads_a_whole_number_minimum_and_maximum_as_float(): void
    {
        $sut = $this->setupGlobalAttributeFileReader(
            '[{"attributeId":"a","displayName":"A","minimum":-5,"maximum":100}]'
        );

        $attribute = $sut->read('foo.json')[0];

        self::assertSame(-5.0, $attribute->getMinimum());
        self::assertSame(100.0, $attribute->getMaximum());
    }

    /** @return array<string, array{string}> */
    public static function limitsOfTheWrongType(): array
    {
        return [
            'maxLength as text' => ['"maxLength":"70"'],
            'maxItems as fraction' => ['"maxItems":5.5'],
            'minItems as text' => ['"minItems":"1"'],
            'minLength as boolean' => ['"minLength":true'],
            'minimum as text' => ['"minimum":"0.5"'],
            'maximum as list' => ['"maximum":[1]'],
        ];
    }

    #[DataProvider('limitsOfTheWrongType')]
    #[Test]
    public function it_fails_loudly_when_a_limit_has_the_wrong_type(string $limit): void
    {
        $sut = $this->setupGlobalAttributeFileReader('[{"attributeId":"a","displayName":"A",' . $limit . '}]');

        $this->expectException(\TypeError::class);

        $sut->read('foo.json');
    }
}
